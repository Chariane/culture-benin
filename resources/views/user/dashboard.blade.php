@extends('layouts.app')

@section('title', 'Mon espace — Danxomè')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/reader-dashboard.css') }}?v=20261203a">
<link rel="stylesheet" href="{{ asset('css/form-design-culture.css') }}">
@endsection

@section('content')
@php
    $latestReading = collect($recentActivity)->firstWhere('type', 'lecture');
@endphp
<div class="reader-dashboard">
    <div class="reader-container">
        <section class="reader-welcome">
            <div class="reader-welcome__copy">
                <span class="reader-eyebrow"><i class="fas fa-sun"></i> VOTRE CARNET CULTUREL</span>
                <h1>Bonjour {{ $user->prenom }}<span>.</span></h1>
                <p>Reprenez le fil de vos découvertes et explorez les histoires qui font la richesse du Bénin.</p>
                <a href="{{ $latestReading ? route('contenus.show', $latestReading['id_contenu']) : route('contenus.index') }}" class="reader-primary-link">
                    <i class="fas {{ $latestReading ? 'fa-book-open' : 'fa-compass' }}"></i>
                    {{ $latestReading ? 'Continuer ma découverte' : 'Explorer les récits' }}
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            <div class="reader-welcome__caption"><i class="fas fa-map-marker-alt"></i> Des histoires ancrées dans les territoires</div>
        </section>
        @include('components.cultural-carousel', ['variant' => 'reader', 'start' => 0])

        <div class="reader-section-heading"><div><span class="reader-eyebrow">VOTRE COLLECTION</span><h2>Mes achats premium</h2></div><a href="{{ route('paiement.history') }}">Tous mes achats <i class="fas fa-arrow-right"></i></a></div>
        <section class="reader-purchases-panel">
            @if($purchases->isNotEmpty())
                <div class="reader-purchases-grid">
                    @foreach($purchases as $purchase)
                        @php $purchaseMedia = $purchase->contenu?->medias?->first(fn($media) => $media->category === 'image'); @endphp
                        <article class="reader-purchase-card">
                            <a href="{{ route('contenus.show', $purchase->contenu) }}" class="reader-purchase-card__image">
                                @if($purchaseMedia)<img src="{{ $purchaseMedia->url }}" alt="" loading="lazy">@else<span><i class="fas fa-book-open"></i></span>@endif
                            </a>
                            <div><span class="reader-purchase-card__date">Acheté le {{ $purchase->date_paiement?->format('d/m/Y') }}</span><strong>{{ $purchase->contenu->titre ?? 'Contenu premium' }}</strong><small>Par {{ $purchase->contenu->auteur->prenom ?? '' }} {{ $purchase->contenu->auteur->nom ?? '' }}</small><a href="{{ route('contenus.show', $purchase->contenu) }}">Continuer la lecture <i class="fas fa-arrow-right"></i></a><a href="{{ route('paiement.receipt', $purchase->id_paiement) }}">Afficher mon reçu <i class="fas fa-receipt"></i></a></div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="reader-empty-state"><span><i class="fas fa-book-open"></i></span><div><strong>Vos achats apparaîtront ici</strong><p>Chaque contenu premium acheté sera conservé dans votre espace lecteur.</p></div><a href="{{ route('contenus.index') }}" class="reader-secondary-link">Découvrir les contenus premium <i class="fas fa-arrow-right"></i></a></div>
            @endif
        </section>

        <section class="reader-stats" aria-label="Mon activité">
            <a href="{{ route('favoris.index') }}" class="reader-stat reader-stat--green"><span><i class="fas fa-bookmark"></i></span><div><strong>{{ $stats['favoris'] }}</strong><small>Récits sauvegardés</small></div><i class="fas fa-external-link-alt reader-stat__arrow"></i></a>
            <a href="{{ route('historique.index') }}" class="reader-stat reader-stat--gold"><span><i class="fas fa-book-open"></i></span><div><strong>{{ $stats['lectures'] }}</strong><small>Récits consultés</small></div><i class="fas fa-external-link-alt reader-stat__arrow"></i></a>
            <a href="{{ route('profil.activity') }}" class="reader-stat reader-stat--clay"><span><i class="fas fa-comments"></i></span><div><strong>{{ $stats['commentaires'] }}</strong><small>Échanges partagés</small></div><i class="fas fa-external-link-alt reader-stat__arrow"></i></a>
        </section>

        <div class="reader-section-heading"><div><span class="reader-eyebrow">VOTRE PARCOURS</span><h2>Les dernières traces</h2></div><a href="{{ route('profil.activity') }}">Toute mon activité <i class="fas fa-arrow-right"></i></a></div>

        <section class="reader-activity-panel">
            @if(count($recentActivity))
                <div class="reader-activity-list">
                    @foreach($recentActivity as $activity)
                        @php
                            $activityIcon = match($activity['type']) { 'lecture' => 'fa-book-open', 'commentaire' => 'fa-comment-dots', default => 'fa-heart' };
                            $activityLabel = match($activity['type']) { 'lecture' => 'Vous avez découvert', 'commentaire' => 'Vous avez commenté', default => 'Vous avez apprécié' };
                        @endphp
                        <article class="reader-activity-item">
                            <span class="reader-activity-icon reader-activity-icon--{{ $activity['type'] }}"><i class="fas {{ $activityIcon }}"></i></span>
                            <div class="reader-activity-copy"><span>{{ $activityLabel }}</span><strong>{{ $activity['titre'] }}</strong></div>
                            <time datetime="{{ optional($activity['date'])->toIso8601String() }}">{{ optional($activity['date'])->diffForHumans() ?? 'Récemment' }}</time>
                            <a href="{{ route('contenus.show', $activity['id_contenu']) }}" aria-label="Voir {{ $activity['titre'] }}"><i class="fas fa-external-link-alt"></i></a>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="reader-empty-state"><span><i class="fas fa-book-open"></i></span><div><strong>Votre carnet est encore vierge</strong><p>Explorez une première histoire : vos lectures et échanges s’afficheront ici.</p></div><a href="{{ route('contenus.index') }}" class="reader-secondary-link">Parcourir les récits <i class="fas fa-arrow-right"></i></a></div>
            @endif
        </section>

        <section class="reader-shortcuts">
            <a href="{{ route('bibliotheque.index') }}"><span><i class="fas fa-bookmark"></i></span><div><strong>Ma bibliothèque</strong><small>Organiser ma collection de lecture</small></div><i class="fas fa-arrow-right"></i></a>
            <a href="{{ route('profil.show') }}"><span><i class="fas fa-user-edit"></i></span><div><strong>Mon profil</strong><small>Gérer mes informations personnelles</small></div><i class="fas fa-arrow-right"></i></a>
            <a href="{{ route('recherche.index') }}"><span><i class="fas fa-search"></i></span><div><strong>Une nouvelle découverte</strong><small>Chercher par récit, auteur ou région</small></div><i class="fas fa-arrow-right"></i></a>
        </section>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/culture-experience.js') }}?v=20261120-2" defer></script>
@endpush
