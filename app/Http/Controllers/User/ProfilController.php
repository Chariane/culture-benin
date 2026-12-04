<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Langue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules;
use Illuminate\Support\Str;
use App\Services\EmailVerificationCodeService;
use PragmaRX\Google2FAQRCode\Google2FA;

class ProfilController extends Controller
{
    /**
     * Désactive l'ancien endpoint de suppression de compte des vues Breeze.
     * La suppression de compte n'est pas proposée par le profil Danxomè.
     */
    public function denyLegacyDeletion()
    {
        abort(410, 'La suppression de compte depuis cette page n’est pas disponible.');
    }

    public function show()
    {
        $user = Auth::user();
        $user->load(['role', 'langue']);
        
        // Déterminer l'URL de la photo (par défaut ou personnelle)
        $photoUrl = $this->getUserPhotoUrl($user);
        
        // Récupérer toutes les langues pour le formulaire
        $langues = Langue::all();
        
        return view('user.profil.show', compact('user', 'photoUrl', 'langues'));
    }
    
    // Dans ProfilController.php
private function getUserPhotoUrl($user)
{
    return $user->photo_url;
}
    
    public function update(Request $request, EmailVerificationCodeService $codes)
    {
        $user = Auth::user();
        if ($request->filled('email')) {
            $request->merge(['email' => mb_strtolower(trim((string) $request->input('email')))]);
        }
        
        $validator = Validator::make($request->all(), [
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:utilisateurs,email,' . $user->id_utilisateur . ',id_utilisateur',
            'sexe' => 'nullable|in:Homme,Femme,Autre',
            'date_naissance' => 'sometimes|date|nullable',
            'id_langue' => 'sometimes|exists:langues,id_langue|nullable',
        ]);
        
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }
        
        $emailChanged = strcasecmp($user->email, (string) $request->email) !== 0;

        // Le changement d’adresse remet à zéro la vérification et la connexion.
        $user->update($request->only([
            'nom', 'prenom', 'email', 'sexe', 'date_naissance', 'id_langue'
        ]));

        if ($emailChanged) {
            $user->forceFill([
                'email_verified_at' => null,
                'remember_token' => Str::random(60),
            ])->save();
            Auth::logout();
            $request->session()->put('email_verification_user_id', $user->id_utilisateur);
            $request->session()->regenerate();

            try {
                $codes->send($user, false);
            } catch (\Throwable $exception) {
                report($exception);
                return redirect()->route('verification.code.form')
                    ->withErrors(['email' => 'La nouvelle adresse est enregistrée, mais le code n’a pas pu être envoyé. Demandez un nouvel envoi après vérification du service e-mail.']);
            }

            return redirect()->route('verification.code.form')
                ->with('status', 'Votre nouvelle adresse doit être vérifiée avant de poursuivre.');
        }
        
        return redirect()->route('profil.show')
            ->with('success', 'Profil mis à jour avec succès');
    }
    
    public function security()
    {
        $user = Auth::user();
        $photoUrl = $this->getUserPhotoUrl($user);
        $pendingSecret = (int) session('profile:2fa:pending_user_id') === (int) $user->id_utilisateur
            ? session('profile:2fa:pending_secret')
            : null;
        $twoFactorQrCode = null;
        if ($pendingSecret) {
            $qrCode = (new Google2FA())->getQRCodeInline('Danxomè', $user->email, $pendingSecret);
            // Sans Imagick, le package renvoie le SVG brut ; le navigateur attend
            // une URL de données quand ce contenu est utilisé dans l'attribut src.
            $twoFactorQrCode = str_starts_with($qrCode, 'data:image/')
                ? $qrCode
                : 'data:image/svg+xml;base64,' . base64_encode($qrCode);
        }

        return view('user.profil.security', compact('user', 'photoUrl', 'pendingSecret', 'twoFactorQrCode'));
    }

    public function beginTwoFactorSetup(Request $request)
    {
        $request->validate(['current_password' => ['required', 'string']]);
        $user = Auth::user();

        if (! Hash::check($request->current_password, $user->mot_de_passe)) {
            return redirect()->route('profil.security')->with('error', 'Le mot de passe actuel est incorrect.');
        }

        if ($user->google2fa_secret) {
            return redirect()->route('profil.security')->with('error', 'La double authentification est déjà activée.');
        }

        $secret = (new Google2FA())->generateSecretKey();
        session([
            'profile:2fa:pending_user_id' => $user->id_utilisateur,
            'profile:2fa:pending_secret' => $secret,
        ]);

        return redirect()->route('profil.security')->with('success', 'Scannez le QR code puis saisissez le code de confirmation.');
    }

    public function confirmTwoFactorSetup(Request $request)
    {
        $request->validate(['code' => ['required', 'digits:6']]);
        $user = Auth::user();
        $secret = session('profile:2fa:pending_secret');

        if ((int) session('profile:2fa:pending_user_id') !== (int) $user->id_utilisateur || ! $secret) {
            return redirect()->route('profil.security')->with('error', 'La demande de configuration a expiré. Recommencez.');
        }

        if (! (new Google2FA())->verifyKey($secret, $request->code)) {
            return back()->withErrors(['code' => 'Code invalide. Vérifiez votre application d’authentification.']);
        }

        $user->forceFill(['google2fa_secret' => $secret])->save();
        session()->forget(['profile:2fa:pending_user_id', 'profile:2fa:pending_secret']);

        return redirect()->route('profil.security')->with('success', 'La double authentification est activée.');
    }

    public function disableTwoFactor(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'string'],
            'code' => ['required', 'digits:6'],
        ]);

        $user = Auth::user();

        if (! $user->google2fa_secret) {
            return redirect()->route('profil.security')->with('error', 'La double authentification est déjà désactivée.');
        }

        if (! Hash::check($request->current_password, $user->mot_de_passe)) {
            return back()->withErrors(['current_password' => 'Le mot de passe actuel est incorrect.']);
        }

        if (! (new Google2FA())->verifyKey($user->google2fa_secret, $request->code)) {
            return back()->withErrors(['code' => 'Code invalide. La double authentification n’a pas été désactivée.']);
        }

        $user->forceFill(['google2fa_secret' => null])->save();

        return redirect()->route('profil.security')->with('success', 'La double authentification est désactivée.');
    }
    
    public function updatePassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'current_password' => 'required',
            'new_password' => ['required', 'confirmed', Rules\Password::min(10)->letters()->numbers()],
        ]);
        
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }
        
        $user = Auth::user();
        
        // Vérifier le mot de passe actuel
        if (!Hash::check($request->current_password, $user->mot_de_passe)) {
            return redirect()->back()
                ->with('error', 'Le mot de passe actuel est incorrect')
                ->withInput();
        }
        
        // Mettre à jour le mot de passe
        $user->forceFill([
            'mot_de_passe' => Hash::make($request->new_password),
            'remember_token' => Str::random(60),
        ])->save();
        
        return redirect()->route('profil.security')
            ->with('success', 'Mot de passe mis à jour avec succès');
    }
    
    public function uploadPhoto(Request $request)
    {
        $request->validate([
            'photo' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);
        
        $user = Auth::user();
        
        // Supprimer l'ancienne photo si elle existe
        if ($user->photo && Storage::exists('public/' . $user->photo)) {
            Storage::delete('public/' . $user->photo);
        }
        
        // Enregistrer la nouvelle photo
        $path = $request->file('photo')->store('photos', 'public');
        
        $user->update(['photo' => $path]);
        
        return redirect()->route('profil.show')
            ->with('success', 'Photo de profil mise à jour avec succès');
    }
    
    public function activity()
    {
        $user = Auth::user();
        $photoUrl = $this->getUserPhotoUrl($user);
        
        // Vues récentes
        $views = \App\Models\View::where('id_utilisateur', $user->id_utilisateur)
            ->with('contenu')
            ->with('contenu')
            ->orderBy('created_at', 'desc')
            ->paginate(10, ['*'], 'views_page');
            
        // Commentaires récents
        $comments = \App\Models\Commentaire::where('id_utilisateur', $user->id_utilisateur)
            ->with('contenu')
            ->with('contenu')
            ->orderBy('created_at', 'desc')
            ->paginate(10, ['*'], 'comments_page');
            
        // Likes récents
        $likes = \App\Models\Like::where('id_utilisateur', $user->id_utilisateur)
            ->with('contenu')
            ->with('contenu')
            ->orderBy('created_at', 'desc')
            ->paginate(10, ['*'], 'likes_page');
            
        // Achats récents
        $purchases = \App\Models\Paiement::where('id_lecteur', $user->id_utilisateur)
            ->with('contenu')
            ->orderBy('date_paiement', 'desc')
            ->paginate(10, ['*'], 'purchases_page');
        
        return view('user.profil.activity', compact('user', 'photoUrl', 'views', 'comments', 'likes', 'purchases'));
    }
    
    public function notifications()
    {
        return redirect()->route('notifications.index');
    }
}
