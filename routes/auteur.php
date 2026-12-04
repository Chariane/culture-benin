<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auteur\DashboardController;
use App\Http\Controllers\Auteur\ContenuController;
use App\Http\Controllers\Auteur\MediaController;
use App\Http\Controllers\Auteur\ProfilController;
use App\Http\Controllers\Auteur\ParcoursController;
use App\Http\Controllers\User\VersementController as UserVersementController;

Route::prefix('auteur')->name('auteur.')
->middleware([
    \Illuminate\Auth\Middleware\Authenticate::class,
    'verified',
    'account.active',
    \App\Http\Middleware\IsAuteur::class
])->group(function ()  {

        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/revenus', [UserVersementController::class, 'auteur'])->name('revenus');
        Route::post('/revenus/demander-versement', [UserVersementController::class, 'request'])->defaults('role', 'Auteur')->name('revenus.request');
        Route::get('/profil', [ProfilController::class, 'edit'])->name('profil.edit');
        Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');

        // AJAX DataTable
        Route::get('/contenus/datatable', [ContenuController::class, 'datatable'])->name('contenus.datatable');
        // CRUD
        Route::resource('contenus', ContenuController::class);
        Route::resource('medias', MediaController::class);

        // Parcours culturels proposés par l’auteur (soumis à validation éditoriale).
        Route::resource('parcours', ParcoursController::class)->except('show');
    });
