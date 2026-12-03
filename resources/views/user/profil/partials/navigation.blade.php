<aside class="profile-navigation-card" aria-label="Navigation du profil">
    <p class="profile-navigation-card__label">MON COMPTE</p>
    <nav>
        <a href="{{ route('profil.show') }}" class="{{ request()->routeIs('profil.show') ? 'is-active' : '' }}" @if(request()->routeIs('profil.show')) aria-current="page" @endif><i class="far fa-user-circle" aria-hidden="true"></i><span>Informations personnelles</span><i class="fas fa-chevron-right" aria-hidden="true"></i></a>
        <a href="{{ route('profil.security') }}" class="{{ request()->routeIs('profil.security') ? 'is-active' : '' }}" @if(request()->routeIs('profil.security')) aria-current="page" @endif><i class="fas fa-shield-alt" aria-hidden="true"></i><span>Sécurité</span><i class="fas fa-chevron-right" aria-hidden="true"></i></a>
        <a href="{{ route('profil.notifications') }}" class="{{ request()->routeIs('profil.notifications', 'notifications.index') ? 'is-active' : '' }}" @if(request()->routeIs('profil.notifications', 'notifications.index')) aria-current="page" @endif><i class="far fa-bell" aria-hidden="true"></i><span>Notifications</span><i class="fas fa-chevron-right" aria-hidden="true"></i></a>
        @if(!in_array(auth()->user()->role->nom ?? null, ['Auteur', 'Administrateur', 'Modérateur'], true))
            <a href="{{ route('auteur.demande.create') }}" class="{{ request()->routeIs('auteur.demande.*') ? 'is-active' : '' }}" @if(request()->routeIs('auteur.demande.*')) aria-current="page" @endif><i class="fas fa-feather-alt" aria-hidden="true"></i><span>Devenir auteur·e</span><i class="fas fa-chevron-right" aria-hidden="true"></i></a>
        @endif
    </nav>
    <div class="profile-navigation-note"><i class="fas fa-lock" aria-hidden="true"></i><span>Vos informations personnelles restent privées.</span></div>
    <a href="{{ route('dashboard') }}" class="profile-navigation-dashboard"><i class="fas fa-compass" aria-hidden="true"></i><span>Retour à mon espace lecteur</span><i class="fas fa-arrow-right" aria-hidden="true"></i></a>
</aside>
