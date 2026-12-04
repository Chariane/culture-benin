@extends('layouts.app')

@section('title', 'Parcours culturels — Danxomè')

@section('content')
@php
    $journeysOnPage = $schemaReady ? $parcours->getCollection() : collect();
    $featuredJourney = $journeysOnPage->first();
    $moreJourneys = $journeysOnPage->skip(1);
@endphp

<main class="cb-journey-index cb-container">
    <nav class="cb-journey-breadcrumb" aria-label="Fil d’Ariane">
        <a href="{{ route('home') }}">Accueil</a><i class="fas fa-chevron-right" aria-hidden="true"></i><span>Parcours culturels</span>
    </nav>

    <section class="cb-journey-intro" aria-labelledby="journey-page-title">
        <div class="cb-journey-intro__copy">
            <p class="cb-eyebrow"><span aria-hidden="true"></span> Explorer le Bénin · Parcours éditoriaux</p>
            <h1 id="journey-page-title">Une journée,<br><em>des histoires à vivre.</em></h1>
            <p class="cb-journey-intro__lead">Des itinéraires pour relier les lieux, les récits et les voix d’un territoire — et préparer une découverte à votre rythme.</p>
            <a href="{{ route('regions.index') }}" class="cb-read-link">Explorer les territoires <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
        </div>

        <div class="cb-journey-intro__aside" aria-label="La promesse des parcours Danxomè">
            <span class="cb-journey-intro__seal"><i class="fas fa-compass" aria-hidden="true"></i></span>
            <p>Un lieu se découvre mieux quand on prend le temps de l’écouter.</p>
            <span class="cb-journey-intro__caption">Lieux · mémoires · rencontres</span>
        </div>
    </section>

    <section class="cb-journey-tools" aria-label="Rechercher un parcours">
        <div class="cb-journey-tools__summary">
            <span class="cb-journey-tools__icon"><i class="fas fa-route" aria-hidden="true"></i></span>
            <span><strong>{{ $schemaReady ? $parcours->total() : 0 }} parcours</strong><small>{{ $regions->count() }} territoire{{ $regions->count() === 1 ? '' : 's' }} à explorer</small></span>
        </div>
        <form action="{{ route('parcours.index') }}" method="GET" class="cb-journey-filter" aria-label="Filtrer les parcours par territoire">
            <label class="sr-only" for="journey-region-filter">Choisir un territoire</label>
            <select id="journey-region-filter" name="region">
                <option value="">Tous les territoires</option>
                @foreach($regions as $region)
                    <option value="{{ $region->id_region }}" @selected((string) request('region') === (string) $region->id_region)>{{ $region->nom_region }}</option>
                @endforeach
            </select>
            <button type="submit" class="cb-btn cb-btn--primary"><i class="fas fa-filter" aria-hidden="true"></i> Filtrer</button>
            @if(request()->filled('region'))<a class="cb-journey-filter__reset" href="{{ route('parcours.index') }}">Effacer</a>@endif
        </form>
    </section>

    @if(!$schemaReady)
        <section class="cb-journey-empty cb-journey-empty--ready" aria-live="polite">
            <span class="cb-journey-empty__icon"><i class="fas fa-route" aria-hidden="true"></i></span>
            <div><p class="cb-eyebrow">Bibliothèque de parcours</p><h2>La collection arrive bientôt.</h2><p>Les itinéraires seront visibles ici dès que leur espace de données sera installé.</p></div>
            <a href="{{ route('regions.index') }}" class="cb-btn cb-btn--primary">Explorer les territoires <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
        </section>
    @elseif($parcours->isNotEmpty())
        <section class="cb-journey-results" aria-labelledby="journey-results-title">
            <div class="cb-journey-results__head">
                <div><p class="cb-eyebrow">Choisir son itinéraire</p><h2 id="journey-results-title">Des parcours <em>à vivre.</em></h2></div>
                <span>{{ $parcours->total() }} résultat{{ $parcours->total() === 1 ? '' : 's' }}</span>
            </div>

            @if($featuredJourney)
                <a href="{{ route('parcours.show', $featuredJourney) }}" class="cb-journey-featured">
                    <div class="cb-journey-featured__image">
                        <img src="{{ $featuredJourney->region->image_couverture_url }}" alt="Paysage du territoire {{ $featuredJourney->region->nom_region }}" loading="lazy">
                        <span><i class="fas fa-star" aria-hidden="true"></i> À découvrir</span>
                    </div>
                    <div class="cb-journey-featured__body">
                        <div class="cb-journey-card__top"><span>{{ $featuredJourney->region->nom_region }}</span><span><i class="fas fa-map-signs" aria-hidden="true"></i> {{ $featuredJourney->etapes_count }} étapes</span></div>
                        <h3>{{ $featuredJourney->titre }}</h3>
                        <p>{{ $featuredJourney->accroche ?: Str::limit(strip_tags($featuredJourney->description), 190) }}</p>
                        <div class="cb-journey-card__footer"><span><i class="far fa-clock" aria-hidden="true"></i> {{ $featuredJourney->duree_label }}</span><strong>Ouvrir le parcours <i class="fas fa-arrow-right" aria-hidden="true"></i></strong></div>
                    </div>
                </a>
            @endif

            @if($moreJourneys->isNotEmpty())
                <div class="cb-journey-grid">
                    @foreach($moreJourneys as $item)
                        <a href="{{ route('parcours.show', $item) }}" class="cb-journey-card">
                            <div class="cb-journey-card__image"><img src="{{ $item->region->image_couverture_url }}" alt="Paysage du territoire {{ $item->region->nom_region }}" loading="lazy"><span>{{ $item->region->nom_region }}</span></div>
                            <div class="cb-journey-card__body">
                                <div class="cb-journey-card__meta"><span><i class="fas fa-map-signs" aria-hidden="true"></i> {{ $item->etapes_count }} étapes</span><span><i class="far fa-clock" aria-hidden="true"></i> {{ $item->duree_label }}</span></div>
                                <h3>{{ $item->titre }}</h3>
                                <p>{{ $item->accroche ?: Str::limit(strip_tags($item->description), 135) }}</p>
                                <strong class="cb-journey-card__link">Préparer la visite <i class="fas fa-arrow-right" aria-hidden="true"></i></strong>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif

            @if($parcours->hasPages())<div class="cb-journey-pagination">{{ $parcours->links() }}</div>@endif
        </section>
    @else
        <section class="cb-journey-empty" aria-live="polite">
            <span class="cb-journey-empty__icon"><i class="fas fa-map-marked-alt" aria-hidden="true"></i></span>
            <div><p class="cb-eyebrow">Aucun résultat pour ce filtre</p><h2>Essayez un autre territoire.</h2><p>Les parcours publiés apparaîtront ici. Vous pouvez aussi parcourir les récits et les repères de chaque territoire.</p></div>
            <a href="{{ route('regions.index') }}" class="cb-btn cb-btn--primary">Voir tous les territoires <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
        </section>
    @endif

    <aside class="cb-journey-guidance">
        <span class="cb-journey-guidance__icon"><i class="fas fa-circle-info" aria-hidden="true"></i></span>
        <p><strong>Avant de partir</strong> Les horaires, tarifs et accès peuvent changer. Vérifiez les informations auprès des sites et des guides locaux avant votre visite.</p>
        <a href="{{ route('regions.index') }}">Choisir un territoire <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
    </aside>
</main>
@endsection
