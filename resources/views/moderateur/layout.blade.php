<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="{{ asset('js/culture-theme.js') }}"></script>
    <title>@yield('title', $title ?? 'Espace de modération — Danxomè')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="{{ asset('css/culture.css') }}">
    <link rel="stylesheet" href="{{ asset('css/role-workspaces.css') }}">
    <link rel="stylesheet" href="{{ asset('css/author-applications.css') }}?v=20261203a">
    <link rel="stylesheet" href="{{ asset('css/itinerary-management.css') }}?v=20261203a">
    <link rel="stylesheet" href="{{ asset('css/form-design-culture.css') }}">
    <link rel="stylesheet" href="{{ asset('css/visual-system.css') }}?v=20261120">
    <link rel="stylesheet" href="{{ asset('css/platform-mobile.css') }}?v=20261120">
    <link rel="stylesheet" href="{{ asset('css/role-theme-overrides.css') }}?v=20261203a">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
</head>
<body class="role-workspace moderator-workspace">
    @php
        $user = auth()->user();
        $moderatorName = trim(($user->prenom ?? '') . ' ' . ($user->nom ?? '')) ?: ($user->nom ?? 'Modérateur');
        $moderatorPhoto = $user->photo ? asset('storage/' . $user->photo) : (($user->genre ?? '') === 'Femme' ? asset('female.jpg') : asset('male.jpg'));
        $moderatorPage = match (true) {
            request()->routeIs('moderateur.contenus.*') => 'File de validation',
            request()->routeIs('moderateur.demandes-auteur.*') => 'Demandes d’auteur·e',
            request()->routeIs('moderateur.type_contenus.*') => 'Types de contenus',
            request()->routeIs('moderateur.parcours.*') => 'Parcours culturels',
            request()->routeIs('moderateur.versements') => 'Mes versements',
            default => 'Vue d’ensemble',
        };
    @endphp

    <aside class="role-sidebar" id="moderatorSidebar" aria-label="Navigation modérateur">
        <a class="role-brand" href="{{ route('moderateur.dashboard') }}">
            <span class="role-brand__mark"><i class="bi bi-shield-check"></i></span>
            <span><strong>Danxomè</strong><small>ESPACE MODÉRATION</small></span>
        </a>
        <div class="role-profile">
            <img src="{{ $moderatorPhoto }}" alt="Portrait de {{ $moderatorName }}" onerror="this.src='{{ asset('images/default-avatar.png') }}'">
            <div><strong>{{ $moderatorName }}</strong><span>Modérateur·rice</span></div>
            <i class="bi bi-shield-fill-check" aria-label="Équipe de modération"></i>
        </div>
        <div class="role-nav-label">MODÉRATION</div>
        <nav class="role-nav">
            <a href="{{ route('moderateur.dashboard') }}" class="{{ request()->routeIs('moderateur.dashboard') ? 'active' : '' }}"><i class="bi bi-grid-1x2"></i><span>Vue d’ensemble</span></a>
            <a href="{{ route('moderateur.contenus.en_attente') }}" class="{{ request()->routeIs('moderateur.contenus.*') ? 'active' : '' }}"><i class="bi bi-inboxes"></i><span>File de validation</span><span class="role-nav__arrow"><i class="bi bi-arrow-up-right"></i></span></a>
            <a href="{{ route('moderateur.demandes-auteur.index') }}" class="{{ request()->routeIs('moderateur.demandes-auteur.*') ? 'active' : '' }}"><i class="bi bi-feather"></i><span>Demandes d’auteur·e</span><span class="role-nav__arrow"><i class="bi bi-arrow-up-right"></i></span></a>
            <a href="{{ route('moderateur.versements') }}" class="{{ request()->routeIs('moderateur.versements') ? 'active' : '' }}"><i class="bi bi-cash-stack"></i><span>Mes versements</span><span class="role-nav__arrow"><i class="bi bi-arrow-up-right"></i></span></a>
        </nav>
        <div class="role-nav-label">RÉFÉRENTIELS</div>
        <nav class="role-nav">
            <a href="{{ route('moderateur.parcours.index') }}" class="{{ request()->routeIs('moderateur.parcours.*') ? 'active' : '' }}"><i class="bi bi-signpost-split"></i><span>Parcours culturels</span><span class="role-nav__arrow"><i class="bi bi-arrow-up-right"></i></span></a>
            <a href="{{ route('moderateur.type_contenus.index') }}" class="{{ request()->routeIs('moderateur.type_contenus.*') ? 'active' : '' }}"><i class="bi bi-bookmarks"></i><span>Types de contenus</span></a>
        </nav>
        <div class="moderator-guidance"><span class="moderator-guidance__icon"><i class="bi bi-scale"></i></span><strong>Un regard attentif</strong><p>Vérifiez l’exactitude, le respect des personnes et la valeur de transmission de chaque récit.</p></div>
        <div class="role-sidebar__bottom">
            <a href="{{ route('home') }}" class="role-public-link"><i class="bi bi-arrow-up-right"></i> Voir le site public</a>
            <form id="logoutForm" action="{{ route('logout') }}" method="POST">@csrf<button class="role-logout" type="submit"><i class="bi bi-box-arrow-left"></i> Se déconnecter</button></form>
        </div>
    </aside>
    <div class="role-scrim" data-sidebar-close></div>

    <div class="role-main">
        <header class="role-topbar">
            <div class="d-flex align-items-center gap-3">
                <button class="role-icon-button role-menu-toggle" data-sidebar-toggle aria-label="Ouvrir le menu" aria-controls="moderatorSidebar" aria-expanded="false"><i class="bi bi-list"></i></button>
                <div class="role-breadcrumb"><span>Danxomè</span><i class="bi bi-chevron-right"></i><strong>{{ $moderatorPage }}</strong></div>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="moderator-live"><i></i> Espace actif</span>
                <button data-theme-toggle class="role-icon-button theme-toggle" aria-label="Basculer le thème"><i data-theme-icon class="bi bi-moon"></i></button>
                <a class="role-topbar__avatar" href="{{ route('moderateur.dashboard') }}" aria-label="Espace de {{ $moderatorName }}"><img src="{{ $moderatorPhoto }}" alt=""></a>
            </div>
        </header>

        <main class="role-content">
            @if(session('success')) <div class="alert alert-success alert-dismissible fade show role-alert" role="status"><i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button></div> @endif
            @if(session('error')) <div class="alert alert-danger alert-dismissible fade show role-alert" role="alert"><i class="bi bi-exclamation-circle-fill me-2"></i>{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button></div> @endif
            @if(session('warning')) <div class="alert alert-warning alert-dismissible fade show role-alert" role="alert"><i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('warning') }}<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button></div> @endif
            @yield('content')
        </main>
        <footer class="role-footer"><span>© {{ now()->year }} Danxomè</span><span>Modérer avec rigueur, préserver avec respect.</span></footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/culture-experience.js') }}?v=20261120-2" defer></script>
    <script>
        (() => {
        const toggle = document.querySelector('[data-sidebar-toggle]');
        const closeSidebar = () => {
            document.body.classList.remove('role-sidebar-open');
            toggle?.setAttribute('aria-expanded', 'false');
        };
        toggle?.addEventListener('click', () => {
            const isOpen = document.body.classList.toggle('role-sidebar-open');
            toggle.setAttribute('aria-expanded', String(isOpen));
        });
        document.querySelectorAll('[data-sidebar-close], .role-nav a').forEach(el => el.addEventListener('click', closeSidebar));
        document.addEventListener('keydown', event => {
            if (event.key === 'Escape' && document.body.classList.contains('role-sidebar-open')) {
                closeSidebar();
                toggle?.focus();
            }
        });
        })();
    </script>
    @stack('scripts')
</body>
</html>
