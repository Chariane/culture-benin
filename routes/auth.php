<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\EmailVerificationCodeController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\TwoFactorController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Routes invité (guest)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {

    // --- Inscription ---
    Route::get('register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('register', [RegisteredUserController::class, 'store'])->middleware('throttle:5,1');

    // --- Connexion ---
    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store'])->middleware('throttle:10,1');

    // --- Reset Password ---
    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])->middleware('throttle:5,1')->name('password.email');

    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('reset-password', [NewPasswordController::class, 'store'])->middleware('throttle:5,1')->name('password.store');

    /*
    |--------------------------------------------------------------------------
    | Vérification du code 2FA (TOTP) après login réussi
    |--------------------------------------------------------------------------
    */
    Route::get('/2fa/verify', [TwoFactorController::class, 'verifyForm'])->name('2fa.verify.form');
    Route::post('/2fa/verify', [TwoFactorController::class, 'verify'])->middleware('throttle:5,1')->name('2fa.verify.post');
});

// Le défi e-mail est en session, sans connexion applicative avant validation.
Route::get('verify-email', [EmailVerificationCodeController::class, 'create'])
    ->middleware('throttle:20,1')->name('verification.notice');
Route::get('verify-email/code', [EmailVerificationCodeController::class, 'create'])
    ->middleware('throttle:20,1')->name('verification.code.form');
Route::post('verify-email/code', [EmailVerificationCodeController::class, 'store'])
    ->middleware('throttle:10,1')->name('verification.code.verify');
Route::post('verify-email/resend', [EmailVerificationCodeController::class, 'resend'])
    ->name('verification.code.resend');

/*
|--------------------------------------------------------------------------
| Routes après authentification
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified', 'account.active'])->group(function () {

    // --- Confirmation de mot de passe ---
    Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])
        ->name('password.confirm');

    Route::post('confirm-password', [ConfirmablePasswordController::class, 'store']);

    // --- Déconnexion ---
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');

    
    // routes/auth.php

// ... autres routes d'authentification ...

// Routes pour le profil utilisateur

    // Compatibilité avec les vues Breeze encore présentes dans quelques layouts.
    // Le profil actif de l’application est servi par ProfilController.
    Route::get('/profile', [\App\Http\Controllers\User\ProfilController::class, 'show'])->name('profile.edit');
    Route::patch('/profile', [\App\Http\Controllers\User\ProfilController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [\App\Http\Controllers\User\ProfilController::class, 'denyLegacyDeletion'])->name('profile.destroy');
   /*
    |--------------------------------------------------------------------------
    | Activation du 2FA (QR Code + confirmation)
    |--------------------------------------------------------------------------
    */
    Route::get('/2fa/setup', [TwoFactorController::class, 'setup'])
        ->name('2fa.setup');

    Route::post('/2fa/confirm', [TwoFactorController::class, 'confirm'])->middleware('throttle:5,1')
        ->name('2fa.confirm');
});
