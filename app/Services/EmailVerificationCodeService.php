<?php

namespace App\Services;

use App\Mail\EmailVerificationCodeMail;
use App\Models\Utilisateur;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Symfony\Component\HttpKernel\Exception\TooManyRequestsHttpException;

class EmailVerificationCodeService
{
    public function send(Utilisateur $user, bool $activatesAccount = false): void
    {
        // v2 écarte les compteurs v1 laissés par les échecs SMTP de la première
        // configuration locale (Mailpit), sans désactiver les limites d'envoi.
        $key = 'email-verification-send:v2:' . $user->getKey();
        $cooldownKey = $key . ':cooldown';

        if (RateLimiter::tooManyAttempts($key, 5)) {
            throw new TooManyRequestsHttpException(RateLimiter::availableIn($key));
        }
        if (RateLimiter::tooManyAttempts($cooldownKey, 1)) {
            throw new TooManyRequestsHttpException(RateLimiter::availableIn($cooldownKey));
        }

        // Réserve le délai court contre les requêtes concurrentes. Le quota
        // horaire ne sera consommé qu'après acceptation du message par SMTP.
        RateLimiter::hit($cooldownKey, 60);

        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $now = now();

        try {
            DB::table('email_verification_codes')->updateOrInsert(
                ['id_utilisateur' => $user->id_utilisateur],
                [
                    'code_hash' => Hash::make($code),
                    'expires_at' => $now->copy()->addMinutes(10),
                    'sent_at' => $now,
                    'attempts' => 0,
                    'activates_account' => $activatesAccount,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
            );

            Mail::to($user->email)->send(new EmailVerificationCodeMail($user->prenom, $code));
            RateLimiter::hit($key, 3600);
        } catch (\Throwable $exception) {
            RateLimiter::clear($cooldownKey);

            // Un code dont l'e-mail n'a pas été envoyé ne doit pas rester valide.
            try {
                DB::table('email_verification_codes')
                    ->where('id_utilisateur', $user->id_utilisateur)
                    ->update(['expires_at' => now()->subSecond(), 'updated_at' => now()]);
            } catch (\Throwable) {
                // Conserver l'exception SMTP/BD d'origine pour le contrôleur.
            }

            throw $exception;
        }
    }
}
