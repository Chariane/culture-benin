@extends('layouts.app')

@section('title', 'Suivi de ma demande auteur·e — Danxomè')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/profile-page.css') }}?v=20261203c">
<link rel="stylesheet" href="{{ asset('css/author-applications.css') }}?v=20261203a">
@endsection

@section('content')
<main class="profile-page">
    <div class="profile-container">
        <header class="profile-page-heading">
            <div><p class="profile-eyebrow">CONTRIBUER À DANXOMÈ</p><h1>Ma demande auteur·e</h1><p class="profile-page-heading__intro">Retrouvez ici l’état de votre dossier et les échanges liés à son examen.</p></div>
            <a href="{{ route('profil.show') }}" class="profile-back-link"><i class="fas fa-arrow-left" aria-hidden="true"></i> Mon profil</a>
        </header>
        <div class="profile-layout">
            @include('user.profil.partials.navigation')
            <div class="profile-main-column">
                @if(session('success'))<div class="profile-alert profile-alert--success" role="status"><i class="fas fa-check-circle" aria-hidden="true"></i><span>{{ session('success') }}</span></div>@endif
                @if(session('warning'))<div class="profile-alert profile-alert--error" role="alert"><i class="fas fa-exclamation-circle" aria-hidden="true"></i><span>{{ session('warning') }}</span></div>@endif
                <section class="profile-card profile-application-result {{ $application->statut === 'approved' ? 'profile-application-result--approved' : 'profile-application-result--pending' }}">
                    <p class="profile-eyebrow">DOSSIER TRANSMIS LE {{ $application->created_at->locale('fr')->translatedFormat('d F Y') }}</p>
                    @if($application->statut === 'approved')
                        <h2>Bienvenue parmi les auteur·es de Danxomè</h2>
                        <p>Votre demande a été acceptée. Vous pouvez maintenant préparer et soumettre vos publications depuis votre espace auteur.</p>
                        @if($application->motif_decision)<blockquote>{{ $application->motif_decision }}</blockquote>@endif
                        <a href="{{ route('auteur.dashboard') }}" class="profile-save-button"><i class="fas fa-feather-alt" aria-hidden="true"></i> Ouvrir mon espace auteur</a>
                    @else
                        <h2>Votre dossier est en cours d’examen</h2>
                        <p>L’équipe éditoriale étudie votre présentation et vos propositions. Nous vous communiquerons la décision à l’adresse <strong>{{ $application->email_contact }}</strong> et dans vos notifications.</p>
                        <div class="profile-two-factor-status profile-two-factor-status--pending"><i class="fas fa-hourglass-half" aria-hidden="true"></i><div><strong>En attente de décision</strong><span>Vous n’avez pas besoin de déposer une autre demande.</span></div></div>
                    @endif
                </section>
                <section class="profile-card">
                    <p class="profile-eyebrow">VOTRE PROPOSITION</p>
                    <h2 class="profile-application-subtitle">{{ $application->profession ?: 'Contribution culturelle' }}</h2>
                    <p class="profile-application-summary">{{ $application->motivation }}</p>
                    <small class="profile-field__hint">Domaine(s) : {{ implode(', ', array_map(fn ($key) => $domains[$key] ?? $key, $application->domaines ?? [])) }}</small>
                </section>
            </div>
        </div>
    </div>
</main>
@endsection
