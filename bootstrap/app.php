<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withCommands()
    ->withMiddleware(function (Middleware $middleware): void {
        // Le callback bootstrap s'exécute avant l'enregistrement du service
        // Config ; lire cette valeur directement depuis l'environnement.
        $trustedProxies = array_values(array_filter(array_map(
            'trim',
            explode(',', (string) env('TRUSTED_PROXIES', '127.0.0.1,::1')),
        )));
        $middleware->trustProxies(at: $trustedProxies ?: ['127.0.0.1', '::1']);
        $middleware->validateCsrfTokens(except: ['paiement/webhook']);
        $middleware->append(\App\Http\Middleware\SecurityHeaders::class);
        $middleware->alias(['account.active' => \App\Http\Middleware\EnsureAccountIsActive::class]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
