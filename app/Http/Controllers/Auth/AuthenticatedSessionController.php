<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Utilisateur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;
use App\Services\EmailVerificationCodeService;

class AuthenticatedSessionController extends Controller
{
    /**
     * Affichage du formulaire de connexion
     */
    public function create()
    {
        return view('auth.login');
    }

    /**
     * Traitement de la connexion (email / mot de passe)
     */
    public function store(Request $request, EmailVerificationCodeService $codes)
    {
        $request->validate([
            'email'    => ['required','email'],
            'password' => ['required'],
        ]);

        $email = mb_strtolower(trim((string) $request->input('email')));
        $request->merge(['email' => $email]);
        $key = 'login:' . hash('sha256', $email . '|' . $request->ip());

        if (RateLimiter::tooManyAttempts($key, 5)) {
            throw ValidationException::withMessages(['email' => 'Trop de tentatives. Réessayez dans quelques minutes.']);
        }

        if (! Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            RateLimiter::hit($key, 900);
            throw ValidationException::withMessages([
                'email' => __('Identifiants incorrects.'),
            ]);
        }

        RateLimiter::clear($key);

        $request->session()->regenerate();

        /** @var Utilisateur $user */
        $user = Auth::user();

        $verificationSchemaReady = Schema::hasTable('email_verification_codes')
            && Schema::hasColumn('utilisateurs', 'email_verified_at');

        if ($user->statut !== 'actif') {
            if (! $verificationSchemaReady) {
                Auth::logout();
                throw ValidationException::withMessages([
                    'email' => 'La mise à jour de vérification e-mail doit être appliquée par l’administration avant la connexion.',
                ]);
            }

            $challenge = DB::table('email_verification_codes')
                ->where('id_utilisateur', $user->id_utilisateur)
                ->where('activates_account', true)
                ->exists();

            Auth::logout();
            if (! $challenge || $user->hasVerifiedEmail()) {
                throw ValidationException::withMessages(['email' => 'Ce compte est désactivé. Contactez l’administration.']);
            }

            $request->session()->put('email_verification_user_id', $user->id_utilisateur);
            $request->session()->put('email_verification_remember', $request->boolean('remember'));
            try {
                $codes->send($user, true);
            } catch (\Throwable $exception) {
                report($exception);
            }

            return redirect()->route('verification.code.form')
                ->with('status', 'Votre compte attend la vérification de votre adresse e-mail.');
        }

        if (! $user->hasVerifiedEmail()) {
            Auth::logout();
            $request->session()->put('email_verification_user_id', $user->id_utilisateur);
            $request->session()->put('email_verification_remember', $request->boolean('remember'));
            try {
                $codes->send($user, false);
            } catch (\Throwable $exception) {
                report($exception);
            }

            return redirect()->route('verification.code.form')
                ->with('status', 'Vérifiez votre adresse e-mail pour continuer.');
        }

        // La 2FA est facultative ; si elle est activée, l'accès reste suspendu
        // jusqu'à la vérification du code TOTP.
        if ($user->google2fa_secret) {
            session(['2fa:user:id' => $user->id_utilisateur]);
            session(['2fa:remember' => $request->boolean('remember')]);
            Auth::logout();

            return redirect()->route('2fa.verify.form');
        }

        return redirect()->intended(route($this->dashboardRouteFor($user)));
    }

    /**
     * Gestion après authentification 2FA réussie
     */
    public function handle2FASuccess(Request $request)
    {
        // Vérifier s'il y a un contenu à rediriger
        if ($request->session()->has('redirect_content_id')) {
            $contentId = $request->session()->get('redirect_content_id');
            $request->session()->forget('redirect_content_id');
            return redirect()->route('contenus.show', $contentId);
        }
        
        // Vérifier s'il y a une URL de redirection stockée
        if ($request->session()->has('redirect_after_login')) {
            $url = $request->session()->get('redirect_after_login');
            $request->session()->forget('redirect_after_login');
            return redirect($url);
        }
        
        return redirect()->intended(route('home'));
    }

    /**
     * Déconnexion
     */
    public function destroy(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    private function dashboardRouteFor(Utilisateur $user): string
    {
        return match ($user->role->nom ?? null) {
            'Administrateur' => 'admin.dashboard',
            'Manager' => 'manager.dashboard',
            'Modérateur' => 'moderateur.dashboard',
            'Auteur' => 'auteur.dashboard',
            default => 'dashboard',
        };
    }
}
