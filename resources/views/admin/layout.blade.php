<!doctype html>
<html lang="fr" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#174c36">
    <script src="{{ asset('js/culture-theme.js') }}"></script>
    <title>{{ $title ?? 'Administration · Danxomè' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="{{ asset('css/culture.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin-culture.css') }}">
    <link rel="stylesheet" href="{{ asset('css/author-applications.css') }}?v=20261203a">
    <link rel="stylesheet" href="{{ asset('css/itinerary-management.css') }}?v=20261203a">
    <link rel="stylesheet" href="{{ asset('css/form-design-culture.css') }}">
    <link rel="stylesheet" href="{{ asset('css/visual-system.css') }}?v=20261120">
    <link rel="stylesheet" href="{{ asset('css/platform-mobile.css') }}?v=20261120">
    <link rel="stylesheet" href="{{ asset('css/password-visibility.css') }}?v=20261203a">
    <link rel="stylesheet" href="{{ asset('css/admin-theme-overrides.css') }}?v=20261203a">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
</head>
<body class="admin-panel light">
    @php
        $admin = auth()->user();
        $avatar = $admin && $admin->photo
            ? asset('storage/' . $admin->photo)
            : asset(($admin && $admin->sexe === 'Femme') ? 'female.jpg' : 'male.jpg');
        $adminNav = [
            ['label' => 'Vue d’ensemble', 'route' => 'admin.dashboard', 'icon' => 'bi-grid-1x2'],
            ['group' => 'Collection'],
            ['label' => 'Contenus', 'route' => 'admin.contenus.index', 'active' => 'admin.contenus.*', 'icon' => 'bi-journal-richtext'],
            ['label' => 'Médias', 'route' => 'admin.medias.index', 'active' => 'admin.medias.*', 'icon' => 'bi-camera-reels'],
            ['label' => 'Commentaires', 'route' => 'admin.commentaires.index', 'active' => 'admin.commentaires.*', 'icon' => 'bi-chat-square-text'],
            ['label' => 'Avis', 'route' => 'admin.avis.index', 'active' => 'admin.avis.*', 'icon' => 'bi-star'],
            ['group' => 'Communauté'],
            ['label' => 'Utilisateurs', 'route' => 'admin.utilisateurs.index', 'active' => 'admin.utilisateurs.*', 'icon' => 'bi-people'],
            ['label' => 'Rôles et accès', 'route' => 'admin.roles.index', 'active' => 'admin.roles.*', 'icon' => 'bi-shield-check'],
            ['label' => 'Demandes d’auteur·e', 'route' => 'admin.demandes-auteur.index', 'active' => 'admin.demandes-auteur.*', 'icon' => 'bi-feather'],
            ['label' => 'Ventes et versements', 'route' => 'admin.versements.index', 'active' => 'admin.versements.*', 'icon' => 'bi-cash-coin'],
            ['group' => 'Patrimoine'],
            ['label' => 'Régions', 'route' => 'admin.regions.index', 'active' => 'admin.regions.*', 'icon' => 'bi-geo-alt'],
            ['label' => 'Parcours culturels', 'route' => 'admin.parcours.index', 'active' => 'admin.parcours.*', 'icon' => 'bi-signpost-split'],
            ['label' => 'Langues', 'route' => 'admin.langues.index', 'active' => 'admin.langues.*', 'icon' => 'bi-translate'],
            ['label' => 'Parlers', 'route' => 'admin.parlers.index', 'active' => 'admin.parlers.*', 'icon' => 'bi-chat-dots'],
            ['label' => 'Proverbes', 'route' => 'admin.proverbes.index', 'active' => 'admin.proverbes.*', 'icon' => 'bi-chat-quote'],
            ['group' => 'Référentiels'],
            ['label' => 'Types de contenus', 'route' => 'admin.type_contenus.index', 'active' => 'admin.type_contenus.*', 'icon' => 'bi-bookmarks'],
        ];
    @endphp

    <div class="admin-mobile-scrim" data-admin-scrim></div>
    <aside class="admin-sidebar" id="admin-sidebar" aria-label="Navigation d’administration">
        <a class="admin-brand" href="{{ route('admin.dashboard') }}">
            <span class="admin-brand__mark" aria-hidden="true"><i class="bi bi-sun"></i></span>
            <span class="admin-brand__name">Dan<span>xomè</span></span>
        </a>
        <div class="admin-brand__caption">Patrimoine vivant · espace de gestion</div>

        <div class="admin-identity">
            <img src="{{ $avatar }}" alt="" class="admin-identity__avatar">
            <div class="admin-identity__text">
                <strong>{{ $admin->prenom ?? '' }} {{ $admin->nom ?? 'Administrateur' }}</strong>
                <span><i></i>{{ $admin->role->nom ?? 'Administration' }}</span>
            </div>
            <a href="{{ route('admin.utilisateurs.edit', $admin->id_utilisateur) }}" class="admin-identity__edit" aria-label="Modifier le profil" title="Modifier le profil">
                <i class="bi bi-pencil-square"></i>
            </a>
        </div>

        <nav class="admin-nav">
            @foreach ($adminNav as $item)
                @if (isset($item['group']))
                    <div class="admin-nav__heading">{{ $item['group'] }}</div>
                @else
                    @php
                        $isActive = isset($item['active'])
                            ? request()->routeIs($item['active'])
                            : request()->routeIs($item['route']);
                    @endphp
                    <a href="{{ route($item['route']) }}" class="admin-nav__link {{ $isActive ? 'is-active' : '' }}" @if($isActive) aria-current="page" @endif>
                        <i class="bi {{ $item['icon'] }}" aria-hidden="true"></i>
                        <span>{{ $item['label'] }}</span>
                    </a>
                @endif
            @endforeach
        </nav>

        <div class="admin-sidebar__footer">
            <a href="{{ route('home') }}" class="admin-nav__link"><i class="bi bi-box-arrow-up-right"></i><span>Voir la plateforme</span></a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="admin-nav__link admin-nav__logout"><i class="bi bi-box-arrow-left"></i><span>Déconnexion</span></button>
            </form>
            <span class="admin-sidebar__signature">Une mémoire, mille voix.</span>
        </div>
    </aside>

    <div class="admin-main">
        <header class="admin-topbar">
            <div class="admin-topbar__left">
                <button type="button" class="admin-menu-toggle" data-admin-menu-toggle aria-label="Ouvrir le menu" aria-controls="admin-sidebar" aria-expanded="false">
                    <i class="bi bi-list"></i>
                </button>
                <div class="admin-breadcrumb"><span>Danxomè</span><i class="bi bi-chevron-right"></i><strong>Administration</strong></div>
            </div>
            <div class="admin-topbar__right">
                <span class="admin-topbar__status"><i></i> Espace sécurisé</span>
                <button type="button" data-theme-toggle class="admin-theme-toggle" aria-label="Activer le mode sombre" title="Changer de thème">
                    <i class="bi bi-moon" data-theme-icon></i>
                </button>
                <span class="admin-topbar__date"><i class="bi bi-calendar3"></i> {{ now()->locale('fr')->translatedFormat('d F Y') }}</span>
            </div>
        </header>

        <div class="admin-page-content">
            @if (session('error'))
                <div class="alert alert-danger admin-flash" role="alert"><i class="bi bi-exclamation-circle"></i>{{ session('error') }}</div>
            @endif
            @if (session('success'))
                <div class="alert alert-success admin-flash" role="status"><i class="bi bi-check-circle"></i>{{ session('success') }}</div>
            @endif
            @if (session('warning'))
                <div class="alert alert-warning admin-flash" role="alert"><i class="bi bi-exclamation-triangle"></i>{{ session('warning') }}</div>
            @endif
            @yield('Content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/culture-experience.js') }}?v=20261120-2" defer></script>
    <script src="{{ asset('js/password-visibility.js') }}?v=20261203a" defer></script>
    <script>
        const datatablesFrUrl = '//cdn.datatables.net/plug-ins/1.13.4/i18n/fr-FR.json';
        (() => {
            const sidebar = document.getElementById('admin-sidebar');
            const toggle = document.querySelector('[data-admin-menu-toggle]');
            const scrim = document.querySelector('[data-admin-scrim]');
            const closeMenu = () => {
                sidebar.classList.remove('is-open');
                document.body.classList.remove('admin-menu-open');
                toggle?.setAttribute('aria-expanded', 'false');
            };
            toggle?.addEventListener('click', () => {
                const isOpen = sidebar.classList.toggle('is-open');
                document.body.classList.toggle('admin-menu-open', isOpen);
                toggle.setAttribute('aria-expanded', String(isOpen));
            });
            scrim?.addEventListener('click', closeMenu);
            sidebar?.querySelectorAll('.admin-nav__link').forEach((link) => link.addEventListener('click', closeMenu));
        })();
    </script>
    @stack('scripts')
</body>
</html>
