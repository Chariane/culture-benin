<?php

use App\Http\Controllers\Manager\DashboardController;
use Illuminate\Support\Facades\Route;

Route::prefix('manager')->name('manager.')
    ->middleware([
        \Illuminate\Auth\Middleware\Authenticate::class,
        'verified',
        'account.active',
        \App\Http\Middleware\IsManager::class,
    ])
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    });
