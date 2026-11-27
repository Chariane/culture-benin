@php
    $authMinimalLayout = request()->routeIs(
        'login', 'register', 'password.request', 'password.reset',
        'password.confirm', 'verification.notice', '2fa.verify.form'
    );
@endphp
<!DOCTYPE html>
<html lang="fr" class="h-full scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="{{ asset('js/culture-theme.js') }}"></script>
    <meta name="description" content="CultureBénin — découvrez les patrimoines, les récits et les voix qui font vivre les cultures du Bénin.">
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('title', 'CultureBénin — Patrimoine vivant')">
    <meta property="og:description" content="Découvrez et célébrez les patrimoines vivants du Bénin, à travers des récits authentiques et des regards pluriels.">
    <meta property="og:image" content="{{ asset('images/culture-beninoise.jpg') }}">
    
    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="{{ url()->current() }}">
    <meta property="twitter:title" content="@yield('title', 'CultureBénin — Patrimoine vivant')">
    <meta property="twitter:description" content="Découvrez et célébrez la culture béninoise sous toutes ses formes.">
    <meta property="twitter:image" content="{{ asset('images/culture-beninoise.jpg') }}">
    
    <title>@yield('title', 'CultureBénin — Patrimoine vivant')</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/culture-benin-favicon.svg') }}">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,600;0,9..144,700;1,9..144,500;1,9..144,600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        benin: {
                            50: '#f0fdf4',
                            100: '#dcfce7',
                            200: '#bbf7d0',
                            300: '#86efac',
                            400: '#4ade80',
                            500: '#22c55e',
                            600: '#16a34a',
                            700: '#15803d',
                            800: '#166534',
                            900: '#14532d',
                        },
                        beninYellow: {
                            50: '#fefce8',
                            100: '#fef9c3',
                            200: '#fef08a',
                            300: '#fde047',
                            400: '#facc15',
                            500: '#eab308',
                            600: '#ca8a04',
                            700: '#a16207',
                            800: '#854d0e',
                            900: '#713f12',
                        },
                        beninRed: {
                            50: '#fef2f2',
                            100: '#fee2e2',
                            200: '#fecaca',
                            300: '#fca5a5',
                            400: '#f87171',
                            500: '#ef4444',
                            600: '#dc2626',
                            700: '#b91c1c',
                            800: '#991b1b',
                            900: '#7f1d1d',
                        }
                    },
                    fontFamily: {
                        'display': ['Fraunces', 'Georgia', 'serif'],
                        'body': ['Plus Jakarta Sans', 'system-ui', 'sans-serif'],
                        'cinzel': ['Fraunces', 'Georgia', 'serif'],
                    }
                }
            }
        }
    </script>
    @if($authMinimalLayout)
    <link rel="stylesheet" href="{{ asset('css/culture.css') }}">
    <link rel="stylesheet" href="{{ asset('css/visual-system.css') }}?v=20261120">
    @else
    <link rel="stylesheet" href="{{ asset('css/public-experience.css') }}?v=20261127">
    @endif

    <!-- Alpine.js -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    @yield('styles')
    <link rel="stylesheet" href="{{ asset('css/platform-mobile.css') }}?v=20261120">
    @stack('head-scripts')
</head>
<body class="font-body bg-white text-gray-900 min-h-screen flex flex-col transition-colors duration-200 dark:bg-gray-900 dark:text-gray-100 {{ $authMinimalLayout ? 'auth-page' : '' }}">
    @if(!$authMinimalLayout)
    <!-- Navigation -->
    <div class="cb-tricolor-bar" aria-hidden="true"></div>
    <div id="cb-scroll-progress" class="cb-scroll-progress" aria-hidden="true"></div>
    <nav class="site-nav sticky top-0 z-50">
        <div class="cb-container">
            <div class="site-nav__inner">
                <!-- Zone Gauche : Marque -->
                <div class="flex items-center justify-start">
                    <a href="{{ route('home') }}" class="site-brand" aria-label="Culture Bénin, accueil">
                        <img src="{{ asset('images/culture-benin-mark.svg') }}" alt="" width="40" height="40">
                        <span><strong>Culture<span>Bénin</span></strong><small>Patrimoine &amp; Récits</small></span>
                    </a>
                </div>

                <!-- Zone Centre : Navigation principale centrée -->
                <div class="hidden lg:flex items-center justify-center">
                    <div class="site-nav__pill-group" role="navigation" aria-label="Navigation principale">
                        <a href="{{ route('home') }}"
                           @if(request()->routeIs('home')) aria-current="page" @endif
                           class="site-nav__link">
                            Accueil
                        </a>

                        <a href="{{ route('contenus.index') }}"
                           @if(request()->routeIs('contenus.*') && request('premium') !== '1') aria-current="page" @endif
                           class="site-nav__link">
                            Actualités &amp; récits
                        </a>

                        <a href="{{ route('regions.index') }}"
                           @if(request()->routeIs('regions.*')) aria-current="page" @endif
                           class="site-nav__link">
                            Territoires
                        </a>

                        <a href="{{ route('auteurs.index') }}"
                           @if(request()->routeIs('auteurs.*')) aria-current="page" @endif
                           class="site-nav__link">
                            Auteurs
                        </a>

                        <a href="{{ route('contenus.index', ['premium' => 1]) }}"
                           @if(request()->routeIs('contenus.index') && request('premium') === '1') aria-current="page" @endif
                           class="site-nav__link site-nav__link--premium">
                            <i class="fas fa-crown text-[10px]" aria-hidden="true"></i>Premium
                        </a>
                    </div>
                </div>

                <!-- Zone Droite : Outils & Compte -->
                <div class="hidden lg:flex items-center justify-end gap-2.5">
                    <a href="{{ route('contenus.index') }}#search" class="cb-icon-btn" aria-label="Rechercher un récit" title="Rechercher">
                        <i class="fas fa-search text-xs" aria-hidden="true"></i>
                    </a>

                    <button type="button" data-theme-toggle class="cb-icon-btn theme-toggle" aria-label="Activer le mode sombre" title="Changer de thème">
                        <i data-theme-icon class="fas fa-moon text-xs"></i>
                    </button>

                    <span class="h-5 w-px bg-[var(--cb-line-strong)] mx-1" aria-hidden="true"></span>

                    @auth
                    <!-- Menu utilisateur -->
                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open" class="flex items-center gap-2.5 pl-1.5 pr-3 py-1 rounded-full border border-[var(--cb-line-strong)] bg-[var(--cb-surface)] hover:border-[var(--cb-forest)] transition">
                            @php
                                $user = auth()->user();
                                $photoUrl = null;
                                if ($user->photo && file_exists(public_path('storage/photos/' . basename($user->photo)))) {
                                    $photoUrl = asset('storage/photos/' . basename($user->photo));
                                } else {
                                    if ($user->sexe === 'Homme') {
                                        $photoUrl = asset('male.jpg');
                                    } elseif ($user->sexe === 'Femme') {
                                        $photoUrl = asset('female.jpg');
                                    } else {
                                        $photoUrl = asset('images/default-avatar.png');
                                    }
                                }
                            @endphp
                            @if($photoUrl)
                            <img src="{{ $photoUrl }}" alt="{{ $user->nom }}" class="w-7 h-7 rounded-full object-cover">
                            @else
                            <div class="w-7 h-7 rounded-full bg-[var(--cb-forest)] text-white flex items-center justify-center text-xs font-bold">
                                {{ strtoupper(substr($user->nom, 0, 1)) }}
                            </div>
                            @endif
                            <span class="text-xs font-bold max-w-[100px] truncate">{{ $user->prenom ?? $user->nom }}</span>
                            <i class="fas fa-chevron-down text-[10px] opacity-60"></i>
                        </button>

                        <div x-show="open"
                             @click.away="open = false"
                             x-transition
                             class="absolute right-0 mt-2 w-56 bg-[var(--cb-surface)] rounded-2xl shadow-xl border border-[var(--cb-line-strong)] py-2 z-50">
                            <div class="px-4 py-2 border-b border-[var(--cb-line)] mb-1">
                                <p class="text-xs font-bold truncate">{{ $user->prenom }} {{ $user->nom }}</p>
                                <p class="text-[11px] text-[var(--cb-muted)]">{{ $user->role->nom ?? 'Lecteur' }}</p>
                            </div>
                            <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 px-4 py-2 text-sm hover:bg-[var(--cb-surface-alt)]">
                                <i class="fas fa-th-large w-4 opacity-70"></i>Mon espace lecteur
                            </a>
                            <a href="{{ route('profil.show') }}" class="flex items-center gap-2.5 px-4 py-2 text-sm hover:bg-[var(--cb-surface-alt)]">
                                <i class="fas fa-user-circle w-4 opacity-70"></i>Mon profil
                            </a>
                            <a href="{{ route('favoris.index') }}" class="flex items-center gap-2.5 px-4 py-2 text-sm hover:bg-[var(--cb-surface-alt)]">
                                <i class="fas fa-heart w-4 opacity-70"></i>Favoris
                            </a>

                            @if(in_array($user->role->nom ?? '', ['Administrateur', 'Manager', 'Modérateur', 'Auteur']))
                            <div class="border-t border-[var(--cb-line)] my-1"></div>
                            @if($user->role->nom === 'Administrateur')
                            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 px-4 py-2 text-sm hover:bg-[var(--cb-surface-alt)]">
                                <i class="fas fa-shield-alt w-4 opacity-70"></i>Administration
                            </a>
                            @endif
                            @if($user->role->nom === 'Auteur')
                            <a href="{{ route('auteur.dashboard') }}" class="flex items-center gap-2.5 px-4 py-2 text-sm hover:bg-[var(--cb-surface-alt)]">
                                <i class="fas fa-pen-fancy w-4 opacity-70"></i>Espace Auteur
                            </a>
                            @endif
                            @if($user->role->nom === 'Modérateur')
                            <a href="{{ route('moderateur.dashboard') }}" class="flex items-center gap-2.5 px-4 py-2 text-sm hover:bg-[var(--cb-surface-alt)]">
                                <i class="fas fa-pen-fancy w-4 opacity-70"></i>Espace Modérateur
                            </a>
                            @endif
                            @if($user->role->nom === 'Manager')
                            <a href="{{ route('manager.dashboard') }}" class="flex items-center gap-2.5 px-4 py-2 text-sm hover:bg-[var(--cb-surface-alt)]">
                                <i class="fas fa-chart-line w-4 opacity-70"></i>Pilotage éditorial
                            </a>
                            @endif
                            @endif

                            <div class="border-t border-[var(--cb-line)] my-1"></div>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="flex items-center gap-2.5 w-full text-left px-4 py-2 text-sm text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20">
                                    <i class="fas fa-sign-out-alt w-4"></i>Déconnexion
                                </button>
                            </form>
                        </div>
                    </div>
                    @else
                    <a href="{{ route('login') }}" class="cb-btn cb-btn--sm cb-btn--ghost">Connexion</a>
                    <a href="{{ route('register') }}" class="cb-btn cb-btn--sm cb-btn--primary">Rejoindre</a>
                    @endauth
                </div>

                <!-- Menu mobile -->
                <div class="lg:hidden flex items-center justify-end gap-2">
                    <button type="button" data-theme-toggle class="cb-icon-btn theme-toggle" aria-label="Changer de thème">
                        <i data-theme-icon class="fas fa-moon text-xs"></i>
                    </button>
                    <button id="mobile-menu-button" type="button" class="site-nav__toggle" aria-label="Ouvrir le menu" aria-controls="mobile-menu" aria-expanded="false">
                        <i class="fas fa-bars" aria-hidden="true"></i>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Menu Mobile -->
    <div id="mobile-menu" class="site-nav__mobile lg:hidden bg-white dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700" inert>
        <div class="px-4 py-3 space-y-1">
            <button type="button" data-theme-toggle class="theme-toggle w-full flex items-center gap-3 px-3 py-2 rounded-lg text-left text-gray-600 dark:text-gray-300">
                <i data-theme-icon class="fas fa-moon"></i><span>Changer le thème</span>
            </button>
            <a href="{{ route('contenus.index') }}" class="block px-3 py-2 rounded-lg text-base font-medium text-gray-600 hover:bg-gray-50 dark:text-gray-300 dark:hover:bg-gray-700">
                <i class="fas fa-book-open mr-3"></i>Actualités & récits
            </a>
            
            <a href="{{ route('regions.index') }}" class="block px-3 py-2 rounded-lg text-base font-medium text-gray-600 hover:bg-gray-50 dark:text-gray-300 dark:hover:bg-gray-700">
                <i class="fas fa-map-marked-alt mr-3"></i>Territoires
            </a>
            
            <a href="{{ route('auteurs.index') }}" class="block px-3 py-2 rounded-lg text-base font-medium text-gray-600 hover:bg-gray-50 dark:text-gray-300 dark:hover:bg-gray-700">
                <i class="fas fa-users mr-3"></i>Auteurs
            </a>
            
            <!-- Types de contenu mobile -->
            @if(isset($typesContenus) && count($typesContenus) > 0)
            <div class="site-nav__categories-mobile border-t border-gray-200 dark:border-gray-700 pt-2 mt-2">
                <h3 class="px-3 py-2 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                    Types de contenus
                </h3>
                @foreach($typesContenus as $type)
                <a href="{{ route('contenus.by-type', $type->id_type_contenu) }}" 
                   class="block px-3 py-2 rounded-lg text-base font-medium text-gray-600 hover:bg-gray-50 dark:text-gray-300 dark:hover:bg-gray-700">
                    {{ $type->nom_contenu }}s
                </a>
                @endforeach
            </div>
            @endif
            
            <!-- Authentification mobile -->
            <div class="border-t border-gray-200 dark:border-gray-700 pt-2 mt-2">
                @auth
                @php
                    $user = auth()->user();
                    $photoUrl = null;
                    
                    if ($user->photo && file_exists(public_path('storage/photos/' . basename($user->photo)))) {
                                        $photoUrl = asset('storage/photos/' . basename($user->photo));
                                    } else {
                                        if ($user->sexe === 'M') {
                                            $photoUrl = asset('male.jpg');
                                        } elseif ($user->sexe === 'F') {
                                            $photoUrl = asset('female.jpg');
                                        } else {
                                            $photoUrl = asset('images/default-avatar.png');
                                        }
                                    }
                                @endphp
                                
                                <div class="flex items-center px-3 py-3 mb-2 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                    @if($photoUrl)
                                    <img src="{{ $photoUrl }}" 
                                         alt="{{ $user->nom }}"
                                         class="w-10 h-10 rounded-full border border-gray-300 dark:border-gray-600">
                                    @else
                                    <div class="w-10 h-10 rounded-full bg-gray-200 dark:bg-gray-600 flex items-center justify-center text-gray-600 dark:text-gray-300 font-semibold">
                                        {{ strtoupper(substr($user->nom, 0, 1)) }}
                                    </div>
                                    @endif
                                    <div class="ml-3">
                                        <div class="text-sm font-medium text-gray-900 dark:text-white">{{ $user->nom }}</div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400">{{ $user->role->nom ?? 'Membre' }}</div>
                                    </div>
                                </div>
                                
                                <a href="{{ route('dashboard') }}" class="block px-3 py-2 rounded-lg text-base font-medium text-gray-600 hover:bg-gray-50 dark:text-gray-300 dark:hover:bg-gray-700">
                                    <i class="fas fa-th-large mr-3"></i>Mon espace lecteur
                                </a>
                                <a href="{{ route('profil.show') }}" class="block px-3 py-2 rounded-lg text-base font-medium text-gray-600 hover:bg-gray-50 dark:text-gray-300 dark:hover:bg-gray-700">
                                    <i class="fas fa-user-circle mr-3"></i>Mon profil
                                </a>
                                
                                <a href="{{ route('favoris.index') }}" class="block px-3 py-2 rounded-lg text-base font-medium text-gray-600 hover:bg-gray-50 dark:text-gray-300 dark:hover:bg-gray-700">
                                    <i class="fas fa-heart mr-3"></i>Favoris
                                </a>
                                
                                @if(in_array($user->role->nom ?? '', ['Administrateur', 'Manager', 'Modérateur', 'Auteur']))
                                @if($user->role->nom === 'Administrateur')
                                <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded-lg text-base font-medium text-gray-600 hover:bg-gray-50 dark:text-gray-300 dark:hover:bg-gray-700">
                                    <i class="fas fa-shield-alt mr-3"></i>Administration
                                </a>
                                @endif
                                
                                @if($user->role->nom === 'Auteur')
                                <a href="{{ route('auteur.dashboard') }}" class="block px-3 py-2 rounded-lg text-base font-medium text-gray-600 hover:bg-gray-50 dark:text-gray-300 dark:hover:bg-gray-700">
                                    <i class="fas fa-pen-fancy mr-3"></i>Espace Auteur
                                </a>
                                @endif
                                
                                @if($user->role->nom === 'Modérateur')
                                <a href="{{ route('moderateur.dashboard') }}" class="block px-3 py-2 rounded-lg text-base font-medium text-gray-600 hover:bg-gray-50 dark:text-gray-300 dark:hover:bg-gray-700">
                                    <i class="fas fa-pen-fancy mr-3"></i>Espace Modérateur
                                </a>
                                @endif

                                @if($user->role->nom === 'Manager')
                                <a href="{{ route('manager.dashboard') }}" class="block px-3 py-2 rounded-lg text-base font-medium text-gray-600 hover:bg-gray-50 dark:text-gray-300 dark:hover:bg-gray-700">
                                    <i class="fas fa-chart-line mr-3"></i>Pilotage éditorial
                                </a>
                                @endif
                                @endif
                                
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="block w-full text-left px-3 py-2 rounded-lg text-base font-medium text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20">
                                        <i class="fas fa-sign-out-alt mr-3"></i>Déconnexion
                                    </button>
                                </form>
                                @else
                                <a href="{{ route('login') }}" class="block px-3 py-2 rounded-lg text-base font-medium text-gray-600 hover:bg-gray-50 dark:text-gray-300 dark:hover:bg-gray-700">
                                    <i class="fas fa-sign-in-alt mr-3"></i>Connexion
                                </a>
                                <a href="{{ route('register') }}" class="block px-3 py-2 rounded-lg text-base font-medium bg-benin-500 text-white hover:bg-benin-600">
                                    <i class="fas fa-user-plus mr-3"></i>Inscription
                                </a>
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>
    @else
    <header class="auth-topbar">
        <a href="{{ route('home') }}" class="auth-home-link"><img src="{{ asset('images/culture-benin-mark.svg') }}" alt="" width="36" height="36"><i class="fas fa-arrow-left" aria-hidden="true"></i><span>Retour à l’accueil</span></a>
        <button type="button" data-theme-toggle class="theme-toggle auth-theme-toggle" aria-label="Activer le mode sombre" title="Mode sombre"><i data-theme-icon class="fas fa-moon" aria-hidden="true"></i></button>
    </header>
    @endif

                <!-- Messages flash -->
                @if(session('success'))
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
                    <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded-r-lg">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-check-circle text-green-500"></i>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
                            </div>
                            <button onclick="this.parentElement.parentElement.remove()" class="ml-auto text-green-500 hover:text-green-600">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                </div>
                @endif

                @if(session('error'))
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
                    <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-r-lg">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-exclamation-circle text-red-500"></i>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-red-800">{{ session('error') }}</p>
                            </div>
                            <button onclick="this.parentElement.parentElement.remove()" class="ml-auto text-red-500 hover:text-red-600">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Contenu principal -->
                <main class="site-main flex-grow {{ $authMinimalLayout ? 'auth-main' : '' }}">
                    @yield('content')
                </main>

                <!-- Footer -->
                @if(!$authMinimalLayout)
                <footer class="site-footer">
                    <div class="cb-container py-14">
                        <div class="grid grid-cols-1 md:grid-cols-12 gap-10">
                            <!-- Colonne 1: Présentation -->
                            <div class="md:col-span-4 space-y-4">
                                <div class="site-brand site-brand--footer">
                                    <img src="{{ asset('images/culture-benin-mark.svg') }}" alt="" width="44" height="44">
                                    <span><strong style="color:#fff">Culture<span>Bénin</span></strong><small style="color:rgba(242,239,231,0.68)">Patrimoine vivant</small></span>
                                </div>
                                <p class="text-sm leading-relaxed" style="color:rgba(242,239,231,0.75); max-width: 300px;">
                                    Une maison numérique dédiée à la découverte, la documentation et la transmission des cultures, langues et mémoires du Bénin.
                                </p>
                                <p class="flex items-center gap-2 text-xs font-medium" style="color:#F3E5BD">
                                    <i class="fas fa-sun text-[#D4A338]" aria-hidden="true"></i> Des mémoires plurielles, un patrimoine vivant.
                                </p>
                            </div>

                            <!-- Colonne 2: Explorer -->
                            <div class="md:col-span-3">
                                <h3>Explorer</h3>
                                <ul class="space-y-2.5 text-sm">
                                    <li><a href="{{ route('contenus.index') }}">Actualités &amp; récits</a></li>
                                    <li><a href="{{ route('regions.index') }}">Territoires du Bénin</a></li>
                                    <li><a href="{{ route('auteurs.index') }}">Nos auteurs</a></li>
                                </ul>
                            </div>

                            <!-- Colonne 3: Catégories -->
                            <div class="md:col-span-2">
                                <h3>Formats</h3>
                                <ul class="space-y-2.5 text-sm">
                                    @if(isset($typesContenus) && count($typesContenus) > 0)
                                        @foreach($typesContenus as $type)
                                        <li><a href="{{ route('contenus.by-type', $type->id_type_contenu) }}">{{ $type->nom_contenu }}</a></li>
                                        @endforeach
                                    @endif
                                </ul>
                            </div>

                            <!-- Colonne 4: Transmettre -->
                            <div class="md:col-span-3 space-y-3">
                                <h3>Transmettre</h3>
                                <p class="text-sm leading-relaxed" style="color:rgba(242,239,231,0.75)">
                                    Partagez vos récits, explorez les archives régionales et soutenez les créateurs culturels.
                                </p>
                                <a href="{{ route('register') }}" class="cb-btn cb-btn--sm cb-btn--gold">
                                    Rejoindre la communauté <i class="fas fa-arrow-right text-xs" aria-hidden="true"></i>
                                </a>
                            </div>
                        </div>

                        <div class="border-t border-white/10 mt-12 pt-7 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs" style="color:rgba(242,239,231,0.58)">
                            <p>© {{ date('Y') }} CultureBénin · Découvrir, comprendre, transmettre.</p>
                            <a href="{{ asset('images/culture/credits.md') }}" class="underline underline-offset-4">Crédits iconographiques</a>
                        </div>
                    </div>
                </footer>
                @endif

                <!-- Public navigation, media and reveal interactions -->
                @yield('scripts')
                @stack('scripts')
                @unless($authMinimalLayout)
                <script src="{{ asset('js/public-experience.js') }}?v=20261120" defer></script>
                @endunless
            </body>
            </html>
