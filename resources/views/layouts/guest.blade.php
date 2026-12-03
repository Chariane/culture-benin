<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <script src="{{ asset('js/culture-theme.js') }}"></script>

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

        <!-- Styles & Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <link rel="stylesheet" href="{{ asset('css/culture.css') }}">
        <link rel="stylesheet" href="{{ asset('css/visual-system.css') }}?v=20261120">
        <link rel="stylesheet" href="{{ asset('css/platform-mobile.css') }}?v=20261120">
        <link rel="stylesheet" href="{{ asset('css/password-visibility.css') }}?v=20261203a">
        <link rel="stylesheet" href="{{ asset('css/auth-theme.css') }}?v=20261203a">
        <script src="{{ asset('js/password-visibility.js') }}?v=20261203a" defer></script>
    </head>

    <body class="auth-page font-sans text-gray-900 antialiased">
        <header class="auth-topbar">
            <a href="{{ route('home') }}" class="auth-home-link"><i class="fas fa-arrow-left" aria-hidden="true"></i><span>Retour à l’accueil</span></a>
            <button type="button" data-theme-toggle class="theme-toggle auth-theme-toggle" aria-label="Activer le mode sombre" title="Mode sombre"><i data-theme-icon class="fas fa-moon" aria-hidden="true"></i></button>
        </header>
        <div class="auth-guest-shell min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0">
            <div class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white dark:bg-gray-800 shadow-md overflow-hidden sm:rounded-lg">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
