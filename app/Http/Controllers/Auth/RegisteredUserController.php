<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Utilisateur;
use App\Models\Role;
use App\Models\Langue;
use App\Services\EmailVerificationCodeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;

class RegisteredUserController extends Controller
{
    /**
     * Affiche le formulaire d'inscription
     */
    public function create()
    {
        // On récupère la liste des langues pour le <select>
        $langues = Langue::orderBy('nom_langue')->get();

        return view('auth.register', compact('langues'));
    }

    /**
     * Traite l'inscription
     */
    public function store(Request $request, EmailVerificationCodeService $codes)
    {
        if (! Schema::hasTable('email_verification_codes')
            || ! Schema::hasColumn('utilisateurs', 'email_verified_at')) {
            return back()->withInput($request->except('password', 'password_confirmation'))->withErrors([
                'email' => 'L’inscription est momentanément indisponible pendant la mise à jour de la vérification e-mail. Réessayez un peu plus tard.',
            ]);
        }

        $request->merge(['email' => mb_strtolower(trim((string) $request->input('email')))]);

        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:utilisateurs,email',
            'password' => ['required', 'confirmed', Rules\Password::min(10)->letters()->numbers()],

            // Champs optionnels
            'sexe' => 'nullable|in:Homme,Femme',

            // La langue peut être laissée vide à l'inscription.
            'id_langue' => 'nullable|integer|exists:langues,id_langue',
        ]);

        // Récupération du rôle Lecteur (par défaut)
        $roleLecteur = Role::where('nom', 'Lecteur')->firstOrFail();

        // La base historique exige une langue : le français est la valeur par défaut
        // si la personne ne fait pas de choix lors de son inscription.
        $langueId = $request->input('id_langue')
            ?? Langue::where('code_langue', 'FR')->value('id_langue')
            ?? Langue::orderBy('nom_langue')->value('id_langue');

        $ipKey = 'registration-ip:' . $request->ip();
        if (RateLimiter::tooManyAttempts($ipKey, 5)) {
            throw ValidationException::withMessages(['email' => 'Trop de créations de comptes depuis cette adresse. Réessayez plus tard.']);
        }
        RateLimiter::hit($ipKey, 3600);

        // Le compte reste désactivé jusqu'à la saisie du code reçu par e-mail.
        $utilisateur = Utilisateur::create([
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'slug' => Utilisateur::slugForName(trim($request->prenom . ' ' . $request->nom)),
            'email' => $request->email,
            'mot_de_passe' => Hash::make($request->password),

            'sexe' => $request->sexe,
            'id_langue' => $langueId,

            // Valeurs par défaut
            'id_role' => $roleLecteur->id,
            'statut' => 'inactif',
            'date_inscription' => now(),
        ]);

        $request->session()->put('email_verification_user_id', $utilisateur->id_utilisateur);
        $request->session()->regenerate();

        try {
            $codes->send($utilisateur, true);
        } catch (\Throwable $exception) {
            report($exception);
            return redirect()->route('verification.code.form')
                ->withErrors(['email' => 'Le compte est créé mais le code n’a pas pu être envoyé. Vérifiez la configuration e-mail puis demandez un nouvel envoi.']);
        }

        return redirect()->route('verification.code.form')
            ->with('status', 'Un code de vérification vient d’être envoyé à votre adresse e-mail.');
    }
}
