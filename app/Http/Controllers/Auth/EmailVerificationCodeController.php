<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Utilisateur;
use App\Services\EmailVerificationCodeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpKernel\Exception\TooManyRequestsHttpException;

class EmailVerificationCodeController extends Controller
{
    public function create(Request $request): View|RedirectResponse
    {
        if (! $this->verificationSchemaReady()) {
            return redirect()->route('login')->withErrors([
                'email' => 'La vérification e-mail est en cours d’installation. Les comptes existants peuvent se connecter; les inscriptions reprendront après la migration.',
            ]);
        }

        if (Auth::check() && ! Auth::user()->hasVerifiedEmail()) {
            $user = Auth::user();
            Auth::logout();
            $request->session()->put('email_verification_user_id', $user->id_utilisateur);
            $request->session()->regenerate();
        }

        $user = Utilisateur::find($request->session()->get('email_verification_user_id'));
        if (! $user || $user->hasVerifiedEmail()) {
            return redirect()->route('login');
        }

        return view('auth.verify-email-code', ['email' => $user->email]);
    }

    public function store(Request $request): RedirectResponse
    {
        if (! $this->verificationSchemaReady()) {
            return redirect()->route('login')->withErrors([
                'email' => 'La vérification e-mail est en cours d’installation. Réessayez après la migration.',
            ]);
        }

        $request->validate(['code' => ['required', 'digits:6']]);
        $userId = (int) $request->session()->get('email_verification_user_id');
        $key = 'email-verification-attempt:' . $userId . ':' . $request->ip();

        if (! $userId || RateLimiter::tooManyAttempts($key, 5)) {
            throw ValidationException::withMessages(['code' => 'Trop de tentatives. Demandez un nouveau code et réessayez plus tard.']);
        }

        $result = DB::transaction(function () use ($userId, $request) {
            $challenge = DB::table('email_verification_codes')
                ->where('id_utilisateur', $userId)->lockForUpdate()->first();
            $user = Utilisateur::whereKey($userId)->lockForUpdate()->first();

            if (! $user || ! $challenge || now()->greaterThan($challenge->expires_at)) {
                return 'expired';
            }
            if ((int) $challenge->attempts >= 5) {
                return 'locked';
            }
            if (! Hash::check($request->string('code')->toString(), $challenge->code_hash)) {
                DB::table('email_verification_codes')->where('id_utilisateur', $userId)->increment('attempts');
                return 'invalid';
            }

            $user->email_verified_at = now();
            if ($challenge->activates_account) {
                $user->statut = 'actif';
            }
            $user->save();
            DB::table('email_verification_codes')->where('id_utilisateur', $userId)->delete();

            return 'verified';
        });

        if ($result !== 'verified') {
            if (in_array($result, ['invalid', 'locked'], true)) {
                RateLimiter::hit($key, 600);
            }
            return back()->withErrors(['code' => $result === 'expired'
                ? 'Ce code a expiré. Demandez-en un nouveau.'
                : 'Code incorrect ou nombre maximal de tentatives atteint. Demandez un nouveau code.']);
        }

        $user = Utilisateur::findOrFail($userId);

        RateLimiter::clear($key);
        $remember = (bool) $request->session()->pull('email_verification_remember', false);
        $request->session()->forget('email_verification_user_id');
        $request->session()->regenerate();

        if ($user->statut !== 'actif') {
            return redirect()->route('login')->withErrors(['email' => 'Ce compte est désactivé. Contactez l’administration.']);
        }

        if ($user->google2fa_secret) {
            $request->session()->put('2fa:user:id', $user->id_utilisateur);
            $request->session()->put('2fa:remember', $remember);
            return redirect()->route('2fa.verify.form');
        }

        Auth::login($user, $remember);
        $request->session()->regenerate();

        return redirect()->intended(route($this->dashboardRouteFor($user)))
            ->with('success', 'Adresse e-mail vérifiée. Votre compte est activé.');
    }

    public function resend(Request $request, EmailVerificationCodeService $codes): RedirectResponse
    {
        if (! $this->verificationSchemaReady()) {
            return redirect()->route('login')->withErrors([
                'email' => 'La vérification e-mail est en cours d’installation. Réessayez après la migration.',
            ]);
        }

        $user = Utilisateur::find($request->session()->get('email_verification_user_id'));
        if (! $user || $user->hasVerifiedEmail()) {
            return redirect()->route('login');
        }

        $challenge = DB::table('email_verification_codes')->where('id_utilisateur', $user->id_utilisateur)->first();
        try {
            $codes->send($user, (bool) ($challenge?->activates_account));
        } catch (TooManyRequestsHttpException $exception) {
            $seconds = max(1, (int) ($exception->getHeaders()['Retry-After'] ?? 60));
            $wait = $seconds >= 3600
                ? ceil($seconds / 3600) . ' h'
                : ceil($seconds / 60) . ' min';

            return back()->withErrors(['code' => "Un code vient d’être demandé. Réessayez dans environ {$wait}."]);
        } catch (\Throwable $exception) {
            report($exception);

            return back()->withErrors(['code' => 'Le courriel n’a pas pu être envoyé. Vérifiez la configuration du relais e-mail Google puis réessayez.']);
        }

        return back()->with('status', 'Un nouveau code vient d’être envoyé.');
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

    private function verificationSchemaReady(): bool
    {
        return Schema::hasTable('email_verification_codes')
            && Schema::hasColumn('utilisateurs', 'email_verified_at');
    }
}
