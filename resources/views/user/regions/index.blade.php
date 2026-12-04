@extends('layouts.app')

@section('title', 'Explorer le Bénin — Danxomè')

@section('content')
{{-- Point d’entrée commun des territoires et des parcours --}}
<section class="cb-page-hero cb-explore-intro">
    <div class="cb-container">
        <div class="cb-explore-intro__grid">
            <div class="cb-explore-intro__copy">
                <nav class="cb-explore-intro__breadcrumb" aria-label="Fil d’Ariane">
                    <a href="{{ route('home') }}">Accueil</a><span aria-hidden="true">/</span><span>Explorer</span>
                </nav>
                <p class="cb-eyebrow">Explorer · Territoires & parcours</p>
                <h1>Choisir un territoire,<br><em>suivre ses récits.</em></h1>
                <p class="cb-page-hero__desc">
                    Parcourez les publications par région ou préparez une visite grâce aux itinéraires culturels.
                </p>

                <div class="cb-explore-intro__actions">
                    <a href="#territoires" class="cb-btn cb-btn--gold">Parcourir les territoires <i class="fas fa-arrow-down text-xs" aria-hidden="true"></i></a>
                    <a href="#parcours" class="cb-btn cb-btn--outline-light">Voir les parcours <i class="fas fa-route text-xs" aria-hidden="true"></i></a>
                </div>
            </div>

            @php($heroRegions = $regions->getCollection()->take(3))
            <aside class="cb-explore-index" aria-label="Repères de la collection">
                <div class="cb-explore-index__top">
                    <span class="cb-explore-index__icon"><i class="fas fa-map-location-dot" aria-hidden="true"></i></span>
                    <span><small>La collection</small><strong>{{ $totalRegions ?? 0 }} territoires <i aria-hidden="true">·</i> {{ $totalContents ?? 0 }} récits</strong></span>
                </div>
                <div class="cb-explore-index__list">
                    <span class="cb-explore-index__label">Commencer par</span>
                    @forelse($heroRegions as $heroRegion)
                        <a href="{{ route('regions.show', $heroRegion) }}" class="cb-explore-index__item">
                            <img src="{{ $heroRegion->image_couverture_url }}" alt="" loading="lazy">
                            <span><strong>{{ $heroRegion->nom_region }}</strong><small>{{ $heroRegion->chef_lieu ?: 'Découvrir le territoire' }}</small></span>
                            <i class="fas fa-arrow-up-right-from-square" aria-hidden="true"></i>
                        </a>
                    @empty
                        <p class="cb-explore-index__empty">Les territoires seront présentés ici dès leur publication.</p>
                    @endforelse
                </div>
            </aside>
        </div>
    </div>
</section>

<section class="cb-section cb-public-section">
    <div class="cb-container">
        <section id="parcours" class="mb-16" aria-labelledby="exploration-parcours-title">
                <div class="cb-section-head">
                    <div>
                        <p class="cb-eyebrow">Des itinéraires pour prendre le temps</p>
                        <h2 id="exploration-parcours-title">Une journée, <em>des histoires à vivre.</em></h2>
                    </div>
                    <a href="{{ route('parcours.index') }}" class="cb-read-link">Tous les parcours <i class="fas fa-arrow-right text-xs" aria-hidden="true"></i></a>
                </div>
                @if($parcoursCulturels->isNotEmpty())
                    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
                        @foreach($parcoursCulturels as $parcours)
                            <a href="{{ route('parcours.show', $parcours) }}" class="cb-journey-card">
                                <div class="cb-journey-card__top"><span>{{ $parcours->region->nom_region }}</span><span><i class="fas fa-route" aria-hidden="true"></i> {{ $parcours->etapes_count }} étapes</span></div>
                                <span class="cb-journey-card__symbol"><i class="fas fa-map-signs" aria-hidden="true"></i></span>
                                <h2>{{ $parcours->titre }}</h2>
                                <p class="cb-journey-card__copy">{{ $parcours->accroche ?: Str::limit(strip_tags($parcours->description), 150) }}</p>
                                <div class="cb-journey-card__footer"><span><i class="far fa-clock mr-1" aria-hidden="true"></i>{{ $parcours->duree_label }}</span><span>Préparer la visite <i class="fas fa-arrow-right ml-1" aria-hidden="true"></i></span></div>
                            </a>
                        @endforeach
                    </div>
                @else
                    <div class="cb-itinerary-empty">
                        <i class="fas fa-route" aria-hidden="true"></i>
                        <div><strong>Les parcours prennent forme.</strong><span>En attendant les premiers itinéraires, commencez par choisir un territoire et explorez ses récits, ses langues et ses patrimoines.</span></div>
                    </div>
                @endif
        </section>

        {{-- Grille des régions --}}
        <section id="territoires" aria-labelledby="exploration-territoires-title">
        <div class="cb-section-head">
            <div>
                <p class="cb-eyebrow">À travers le pays</p>
                <h2 id="exploration-territoires-title">Choisir un territoire, <em>ouvrir ses récits.</em></h2>
            </div>
            <p class="text-sm text-[var(--cb-muted)] max-w-sm">
                Chaque territoire rassemble ses publications, ses langues et, lorsqu’ils sont disponibles, des parcours pour le découvrir sur place.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
            @foreach($regions as $index => $region)
                <article class="cb-card">
                    <a href="{{ route('regions.show', $region) }}" class="cb-card__media block" aria-label="Découvrir {{ $region->nom_region }}">
                        <img src="{{ $region->image_couverture_url }}" alt="{{ $region->image_description ?: 'Photographie du territoire ' . $region->nom_region }}" loading="lazy">
                        <span class="cb-card__tag">{{ $region->chef_lieu ?: 'Territoire du Bénin' }}</span>
                        @if($region->image_credit)<span class="cb-card__photo-credit" title="{{ $region->image_credit }}">© {{ Str::limit($region->image_credit, 25) }}</span>@endif
                    </a>
                    <a href="{{ route('regions.show', $region) }}" class="block p-6 pb-5 border-b border-[var(--cb-line)] bg-[var(--cb-surface-alt)]/55 group">
                        <div class="flex items-center justify-between mb-5">
                            <span class="text-xs font-extrabold uppercase tracking-widest text-[var(--cb-clay)] dark:text-[#E5BA4E]">
                                {{ sprintf('%02d', $index + 1) }} · Territoire
                            </span>
                            <span class="px-2.5 py-1 rounded-full bg-[var(--cb-surface)] border border-[var(--cb-line)] text-xs font-semibold text-[var(--cb-muted)]">
                                {{ $region->contenus_count }} récits
                            </span>
                        </div>
                        <h3 class="cb-serif text-3xl text-[var(--cb-ink)] group-hover:text-[var(--cb-forest)] dark:group-hover:text-[#E5BA4E] transition">
                            {{ $region->nom_region }}
                        </h3>
                    </a>

                    <div class="cb-card__body">
                        <p class="cb-card__excerpt">{{ Str::limit(($region->description ?? ''), 135) }}</p>
                        @if($region->localisation)<p class="text-xs text-[var(--cb-muted)] mb-3"><i class="fas fa-location-dot mr-1 text-[var(--cb-clay)] dark:text-[#E5BA4E]" aria-hidden="true"></i>{{ $region->localisation }}</p>@endif
                        <div class="cb-card__footer">
                            <span class="text-xs font-medium text-[var(--cb-muted)]">
                                <i class="fas fa-book-open mr-1.5 text-[var(--cb-clay)] dark:text-[#E5BA4E]"></i>
                                {{ $region->contenus_count }} publication{{ $region->contenus_count > 1 ? 's' : '' }}
                            </span>
                            <a href="{{ route('regions.show', $region) }}" class="cb-read-link">
                                Découvrir <i class="fas fa-arrow-right text-xs" aria-hidden="true"></i>
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        @if(method_exists($regions, 'hasPages') && $regions->hasPages())
            <div class="mt-12">
                {{ $regions->links() }}
            </div>
        @endif
        </section>
    </div>
</section>
@endsection
