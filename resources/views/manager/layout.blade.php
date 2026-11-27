<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="{{ asset('js/culture-theme.js') }}"></script>
    <title>@yield('title', 'Pilotage — Culture Bénin')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/culture.css') }}"><link rel="stylesheet" href="{{ asset('css/role-workspaces.css') }}"><link rel="stylesheet" href="{{ asset('css/form-design-culture.css') }}">
    <link rel="stylesheet" href="{{ asset('css/visual-system.css') }}?v=20261120">
    <link rel="stylesheet" href="{{ asset('css/platform-mobile.css') }}?v=20261120">
</head>
<body class="role-workspace manager-workspace">
    @php($user = auth()->user())
    @php($managerName = trim(($user->prenom ?? '') . ' ' . ($user->nom ?? '')) ?: 'Manager')
    @php($managerPhoto = $user->photo ? asset('storage/' . $user->photo) : asset('images/default-avatar.png'))
    <aside class="role-sidebar" id="managerSidebar" aria-label="Navigation de pilotage">
        <a class="role-brand" href="{{ route('manager.dashboard') }}"><span class="role-brand__mark"><i class="bi bi-compass"></i></span><span><strong>Culture Bénin</strong><small>PILOTAGE ÉDITORIAL</small></span></a>
        <div class="role-profile"><img src="{{ $managerPhoto }}" alt="Portrait de {{ $managerName }}"><div><strong>{{ $managerName }}</strong><span>Manager</span></div><i class="bi bi-graph-up-arrow" aria-label="Pilotage"></i></div>
        <div class="role-nav-label">PILOTAGE</div>
        <nav class="role-nav"><a href="{{ route('manager.dashboard') }}" class="active"><i class="bi bi-grid-1x2"></i><span>Vue d’ensemble</span></a></nav>
        <div class="manager-sidebar-note"><i class="bi bi-map"></i><strong>Une culture plurielle</strong><p>Suivez la diversité des voix, des langues et des territoires représentés.</p></div>
        <div class="role-sidebar__bottom">
            <a href="{{ route('home') }}" class="role-public-link"><i class="bi bi-arrow-up-right"></i> Voir le site public</a>
            <form action="{{ route('logout') }}" method="POST">@csrf<button class="role-logout" type="submit"><i class="bi bi-box-arrow-left"></i> Se déconnecter</button></form>
        </div>
    </aside>
    <div class="role-scrim" data-sidebar-close></div>
    <div class="role-main">
        <header class="role-topbar"><div class="d-flex align-items-center gap-3"><button class="role-icon-button role-menu-toggle" data-sidebar-toggle aria-label="Ouvrir le menu" aria-controls="managerSidebar" aria-expanded="false"><i class="bi bi-list"></i></button><div class="role-breadcrumb"><span>Culture Bénin</span><i class="bi bi-chevron-right"></i><strong>Vue d’ensemble</strong></div></div><div class="d-flex align-items-center gap-2"><span class="role-topbar__date d-none d-md-inline">{{ now()->locale('fr')->translatedFormat('l j F Y') }}</span><button data-theme-toggle class="role-icon-button theme-toggle" aria-label="Basculer le thème"><i data-theme-icon class="bi bi-moon"></i></button><span class="role-topbar__avatar"><img src="{{ $managerPhoto }}" alt=""></span></div></header>
        <main class="role-content">
            @if(session('success'))<div class="alert alert-success role-alert" role="status">{{ session('success') }}</div>@endif
            @yield('content')
        </main>
        <footer class="role-footer"><span>© {{ now()->year }} Culture Bénin</span><span>Observer la dynamique, soutenir la transmission.</span></footer>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/culture-experience.js') }}?v=20261120-2" defer></script>
    <script>
        (() => {
        const toggle = document.querySelector('[data-sidebar-toggle]');
        const closeSidebar = () => { document.body.classList.remove('role-sidebar-open'); toggle?.setAttribute('aria-expanded', 'false'); };
        toggle?.addEventListener('click', () => { const isOpen = document.body.classList.toggle('role-sidebar-open'); toggle.setAttribute('aria-expanded', String(isOpen)); });
        document.querySelectorAll('[data-sidebar-close], .role-nav a').forEach(el => el.addEventListener('click', closeSidebar));
        document.addEventListener('keydown', event => { if (event.key === 'Escape' && document.body.classList.contains('role-sidebar-open')) { closeSidebar(); toggle?.focus(); } });
        })();
    </script>
    @stack('scripts')
</body>
</html>
