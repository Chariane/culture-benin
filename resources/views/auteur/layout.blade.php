<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="{{ asset('js/culture-theme.js') }}"></script>
    <title>@yield('title', $title ?? 'Espace Auteur — Danxomè')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="{{ asset('css/culture.css') }}">
    <link rel="stylesheet" href="{{ asset('css/role-workspaces.css') }}">
    <link rel="stylesheet" href="{{ asset('css/form-design-culture.css') }}">
    <link rel="stylesheet" href="{{ asset('css/visual-system.css') }}?v=20261120">
    <link rel="stylesheet" href="{{ asset('css/platform-mobile.css') }}?v=20261120">
    <link rel="stylesheet" href="{{ asset('css/author-interface.css') }}?v=20261203-finances">
    <link rel="stylesheet" href="{{ asset('css/itinerary-management.css') }}?v=20261204-author">
    <link rel="stylesheet" href="{{ asset('css/role-theme-overrides.css') }}?v=20261203a">

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
</head>
<body class="role-workspace author-workspace">
    @php
        $user = auth()->user();
        $authorName = trim(($user->prenom ?? '') . ' ' . ($user->nom ?? '')) ?: ($user->nom ?? 'Auteur');
        $authorPhoto = $user->photo
            ? asset('storage/' . $user->photo)
            : (str_starts_with(mb_strtolower($user->sexe ?? ''), 'f') ? asset('female.jpg') : asset('male.jpg'));
        $authorPage = match (true) {
            request()->routeIs('auteur.dashboard') => 'Votre atelier éditorial',
            request()->routeIs('auteur.revenus') => 'Ventes et revenus',
            request()->routeIs('auteur.profil.*') => 'Mon profil auteur',
            request()->routeIs('auteur.contenus.*') => 'Mes récits',
            request()->routeIs('auteur.parcours.*') => 'Mes parcours',
            request()->routeIs('auteur.medias.*') => 'Médiathèque',
            default => 'Espace auteur',
        };
    @endphp

    <aside class="role-sidebar" id="authorSidebar" aria-label="Navigation auteur">
        <a class="role-brand" href="{{ route('auteur.dashboard') }}">
            <span class="role-brand__mark"><i class="bi bi-flower1"></i></span>
            <span><strong>Danxomè</strong><small>ATELIER D’AUTEUR</small></span>
        </a>

        <div class="role-profile">
            <img src="{{ $authorPhoto }}" alt="Portrait de {{ $authorName }}" onerror="this.src='{{ asset('images/default-avatar.png') }}'">
            <div><strong>{{ $authorName }}</strong><span>Auteur·e</span></div>
            <i class="bi bi-patch-check-fill" aria-label="Compte auteur"></i>
        </div>

        <div class="role-nav-label">MON ESPACE</div>
        <nav class="role-nav">
            <a href="{{ route('auteur.dashboard') }}" class="{{ request()->routeIs('auteur.dashboard') ? 'active' : '' }}"><i class="bi bi-grid-1x2"></i><span>Vue d’ensemble</span></a>
            <a href="{{ route('auteur.profil.edit') }}" class="{{ request()->routeIs('auteur.profil.*') ? 'active' : '' }}"><i class="bi bi-person-badge"></i><span>Mon profil auteur</span></a>
            <a href="{{ route('auteur.contenus.index') }}" class="{{ request()->routeIs('auteur.contenus.*') ? 'active' : '' }}"><i class="bi bi-journal-richtext"></i><span>Mes récits</span></a>
            <a href="{{ route('auteur.parcours.index') }}" class="{{ request()->routeIs('auteur.parcours.*') ? 'active' : '' }}"><i class="bi bi-signpost-split"></i><span>Mes parcours</span></a>
            <a href="{{ route('auteur.revenus') }}" class="{{ request()->routeIs('auteur.revenus') ? 'active' : '' }}"><i class="bi bi-cash-stack"></i><span>Ventes et revenus</span></a>
            <a href="{{ route('auteur.medias.index') }}" class="{{ request()->routeIs('auteur.medias.*') ? 'active' : '' }}"><i class="bi bi-images"></i><span>Médiathèque</span></a>
        </nav>

        <div class="role-sidebar__bottom">
            <div class="role-sidebar__note"><i class="bi bi-lightbulb"></i><p>Chaque récit transmis aujourd’hui devient une mémoire partagée demain.</p></div>
            <a href="{{ route('home') }}" class="role-public-link"><i class="bi bi-arrow-up-right"></i> Voir le site public</a>
            <form action="{{ route('logout') }}" method="POST">@csrf<button class="role-logout" type="submit"><i class="bi bi-box-arrow-left"></i> Se déconnecter</button></form>
        </div>
    </aside>
    <div class="role-scrim" data-sidebar-close></div>

    <div class="role-main">
        <header class="role-topbar">
            <div class="d-flex align-items-center gap-3">
                <button class="role-icon-button role-menu-toggle" data-sidebar-toggle aria-label="Ouvrir le menu" aria-controls="authorSidebar" aria-expanded="false"><i class="bi bi-list"></i></button>
                <div class="role-breadcrumb"><span>Danxomè</span><i class="bi bi-chevron-right"></i><strong>{{ $authorPage }}</strong></div>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="role-topbar__date d-none d-md-inline">{{ now()->locale('fr')->translatedFormat('l j F Y') }}</span>
                <button data-theme-toggle class="role-icon-button theme-toggle" aria-label="Basculer le thème"><i data-theme-icon class="bi bi-moon"></i></button>
                <a class="role-topbar__avatar" href="{{ route('auteur.dashboard') }}" aria-label="Espace de {{ $authorName }}"><img src="{{ $authorPhoto }}" alt=""></a>
            </div>
        </header>

        <main class="role-content">
            @if(session('success')) <div class="alert alert-success alert-dismissible fade show role-alert" role="status"><i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button></div> @endif
            @if(session('error')) <div class="alert alert-danger alert-dismissible fade show role-alert" role="alert"><i class="bi bi-exclamation-circle-fill me-2"></i>{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button></div> @endif
            @if($errors->any())
                <div class="alert alert-danger role-alert" role="alert" aria-labelledby="form-errors-title">
                    <div id="form-errors-title"><i class="bi bi-exclamation-circle-fill me-2"></i>Certains champs sont à corriger :</div>
                    <ul class="mb-0 mt-2">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif
            @yield('Content')
        </main>
        <footer class="role-footer"><span>© {{ now()->year }} Danxomè</span><span>Préserver les voix, transmettre les savoirs.</span></footer>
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
