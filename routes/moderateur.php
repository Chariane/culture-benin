<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Moderateur\DashboardController;
use App\Http\Controllers\Moderateur\ContenuController;
use App\Http\Controllers\Moderateur\TypeContenuController;
use App\Http\Controllers\Staff\AuthorApplicationController as StaffAuthorApplicationController;
use App\Http\Controllers\User\VersementController as UserVersementController;
use App\Http\Controllers\Staff\ParcoursCulturelController;

Route::prefix('moderateur')->name('moderateur.')
->middleware([
    \Illuminate\Auth\Middleware\Authenticate::class,
    'verified',
    'account.active',
    \App\Http\Middleware\IsModerateur::class
])->group(function ()  {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');
    Route::get('/versements', [UserVersementController::class, 'moderateur'])->name('versements');
    Route::post('/versements/demander', [UserVersementController::class, 'request'])->defaults('role', 'Modérateur')->name('versements.request');

    Route::get('/type_contenus/data', [TypeContenuController::class, 'data'])->name('type_contenus.data');
    Route::resource('type_contenus', TypeContenuController::class);
    Route::resource('parcours', ParcoursCulturelController::class)->except(['show']);

    Route::get('/demandes-auteur', [StaffAuthorApplicationController::class, 'index'])->name('demandes-auteur.index');
    Route::get('/demandes-auteur/{application}', [StaffAuthorApplicationController::class, 'show'])->name('demandes-auteur.show');
    Route::patch('/demandes-auteur/{application}', [StaffAuthorApplicationController::class, 'decide'])->name('demandes-auteur.decide');
    Route::post('/demandes-auteur/{application}/renvoyer-courriel', [StaffAuthorApplicationController::class, 'resendEmail'])->name('demandes-auteur.email.resend');

    // Data pour DataTables
    Route::get('/contenus/en-attente/data', [ContenuController::class, 'enAttenteData'])
        ->name('contenus.en_attente.data');

    Route::get('/contenus/valides/data', [ContenuController::class, 'validesData'])
        ->name('contenus.valides.data');

    Route::get('/contenus/mediocres/data', [ContenuController::class, 'mediocresData'])
        ->name('contenus.mediocres.data');

    Route::get('/contenus/en-attente', [ContenuController::class, 'indexEnAttente'])
        ->name('contenus.en_attente');

    // Voir contenu et changer statut
    Route::get('/contenus/{contenu}', [ContenuController::class, 'show'])
        ->name('contenus.show');

    Route::post('/contenus/{contenu}/change-statut', [ContenuController::class, 'changeStatut'])
        ->name('contenus.change_statut');

});

