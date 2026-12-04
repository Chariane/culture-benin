@extends('layouts.app')

@section('title', $region->nom_region . ' — Danxomè')

@section('content')
{{-- Hero Région --}}
<section class="cb-page-hero">
    <img src="{{ $region->image_couverture ? $region->image_couverture_url : ($heroImage?->url ?? $region->image_couverture_url) }}" alt="" class="cb-page-hero__bg" aria-hidden="true">
    <div class="cb-page-hero__scrim" aria-hidden="true"></div>
    <div class="cb-container">
        <nav class="flex items-center gap-2 text-xs font-medium text-white/75 mb-6" aria-label="Fil d’Ariane">
            <a href="{{ route('home') }}" class="hover:text-[#E5BA4E] transition">Accueil</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('regions.index') }}" class="hover:text-[#E5BA4E] transition">Territoires</a>
            <span aria-hidden="true">/</span>
            <span class="text-white font-semibold">{{ $region->nom_region }}</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-end">
            <div class="lg:col-span-7">
                <p class="cb-eyebrow cb-eyebrow--light">Territoire du Bénin</p>
                <h1>{{ $region->nom_region }}</h1>
                @if($region->description)<p class="cb-page-hero__desc">{{ $region->description }}</p>@endif
                @if($region->chef_lieu || $region->localisation)
                    <p class="mt-4 text-sm font-semibold text-white/85">
                        @if($region->chef_lieu)<i class="fas fa-landmark mr-1.5 text-[#E5BA4E]" aria-hidden="true"></i>Chef-lieu : {{ $region->chef_lieu }}@endif
                        @if($region->chef_lieu && $region->localisation)<span class="mx-2 text-white/50">·</span>@endif
                        @if($region->localisation)<i class="fas fa-location-dot mr-1 text-[#E5BA4E]" aria-hidden="true"></i>{{ $region->localisation }}@endif
                    </p>
                @endif
            </div>

            <div class="lg:col-span-5 grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-2 gap-3">
                <div class="cb-page-hero__stat">
                    <div class="cb-serif text-3xl text-[#E5BA4E] tabular-nums">{{ $stats['total_contents'] }}</div>
                    <div class="text-[11px] uppercase tracking-wider text-white/80 mt-1">Contenus</div>
                </div>
                <div class="cb-page-hero__stat">
                    <div class="cb-serif text-3xl text-[#E5BA4E] tabular-nums">{{ $stats['languages'] }}</div>
                    <div class="text-[11px] uppercase tracking-wider text-white/80 mt-1">Langues</div>
                </div>
                <div class="cb-page-hero__stat">
                    <div class="cb-serif text-3xl text-[#E5BA4E] tabular-nums">{{ $stats['authors'] }}</div>
                    <div class="text-[11px] uppercase tracking-wider text-white/80 mt-1">Auteurs</div>
                </div>
                <div class="cb-page-hero__stat">
                    <div class="cb-serif text-3xl text-[#E5BA4E] tabular-nums">{{ $stats['premium_contents'] }}</div>
                    <div class="text-[11px] uppercase tracking-wider text-white/80 mt-1">Premium</div>
                </div>
            </div>
        </div>
        @if($region->image_credit && $region->image_source_url)
            <p class="cb-region-photo-credit"><i class="fas fa-camera" aria-hidden="true"></i> {{ $region->image_description ? $region->image_description . ' · ' : '' }}<a href="{{ $region->image_source_url }}" target="_blank" rel="noopener noreferrer">{{ $region->image_credit }} <span class="sr-only">(source et licence)</span></a></p>
        @endif
    </div>
</section>

{{-- Corps principal --}}
<section class="cb-public-section py-14">
    <div class="cb-container">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            {{-- Colonne gauche --}}
            <div class="lg:col-span-8 space-y-12">
                @if($region->presentation_culturelle || $region->repere_geographique)
                <section class="cb-region-portrait" aria-labelledby="region-portrait-title">
                    <p class="cb-eyebrow mb-2">Portrait du territoire</p>
                    <h2 id="region-portrait-title" class="cb-serif text-3xl font-semibold mb-5">Un territoire, <em>des mémoires vivantes.</em></h2>
                    @if($region->presentation_culturelle)<div class="cb-region-portrait__copy">{{ $region->presentation_culturelle }}</div>@endif
                    @if($region->repere_geographique)
                        <div class="cb-region-portrait__geography"><i class="fas fa-mountain" aria-hidden="true"></i><div><strong>Repères géographiques</strong><p>{{ $region->repere_geographique }}</p></div></div>
                    @endif
                </section>
                @endif

                {{-- Langues parlées --}}
                @if($region->langues->count() > 0)
                <div>
                    <p class="cb-eyebrow mb-2">Patrimoine linguistique</p>
                    <h2 class="cb-serif text-3xl font-semibold mb-5">Langues parlées</h2>
                    <div class="flex flex-wrap gap-2.5">
                        @foreach($region->langues as $langue)
                            <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-[var(--cb-surface)] border border-[var(--cb-line-strong)] text-sm font-semibold text-[var(--cb-ink)] shadow-sm">
                                <i class="fas fa-language text-[var(--cb-forest)] dark:text-[#D4A338]"></i>
                                {{ $langue->nom_langue }}
                            </span>
                        @endforeach
                    </div>
                </div>
                @endif

                {{-- Parcours culturels : une visite organisée, au-delà du simple catalogue régional --}}
                <section class="cb-itinerary-preview" aria-labelledby="region-itineraries-title">
                    <div class="cb-itinerary-preview__heading">
                        <div>
                            <p class="cb-eyebrow mb-1">Préparer sa découverte</p>
                            <h2 id="region-itineraries-title" class="cb-serif text-3xl font-semibold">Parcours à vivre</h2>
                            <p>Des étapes organisées pour découvrir ce territoire à votre rythme.</p>
                        </div>
                        <a href="{{ route('parcours.index', ['region' => $region->id_region]) }}" class="cb-read-link">Tous les parcours <i class="fas fa-arrow-right text-xs" aria-hidden="true"></i></a>
                    </div>

                    @if($parcoursCulturels->isNotEmpty())
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach($parcoursCulturels as $parcours)
                                <a href="{{ route('parcours.show', $parcours) }}" class="cb-itinerary-teaser group">
                                    <span class="cb-itinerary-teaser__icon"><i class="fas fa-route" aria-hidden="true"></i></span>
                                    <span class="cb-itinerary-teaser__copy">
                                        <strong>{{ $parcours->titre }}</strong>
                                        <small>{{ $parcours->etapes_count }} étapes · {{ $parcours->duree_label }}</small>
                                        @if($parcours->accroche)<span>{{ $parcours->accroche }}</span>@endif
                                    </span>
                                    <i class="fas fa-arrow-right cb-itinerary-teaser__arrow" aria-hidden="true"></i>
                                </a>
                            @endforeach
                        </div>
                    @else
                        <div class="cb-itinerary-empty">
                            <i class="fas fa-map-marked-alt" aria-hidden="true"></i>
                            <div><strong>Les parcours de {{ $region->nom_region }} se préparent.</strong><span>L’équipe éditoriale organisera bientôt les étapes et les repères utiles à la visite.</span></div>
                        </div>
                    @endif
                </section>

                {{-- Contenus populaires --}}
                <div>
                    <div class="flex items-center justify-between mb-6 pb-3 border-b border-[var(--cb-line)]">
                        <div>
                            <p class="cb-eyebrow mb-1">À découvrir</p>
                            <h2 class="cb-serif text-3xl font-semibold">Contenus populaires</h2>
                        </div>
                        <a href="{{ route('regions.contents', $region) }}" class="cb-read-link">
                            Voir tout <i class="fas fa-arrow-right text-xs"></i>
                        </a>
                    </div>

                    @if($popularContents->count() > 0)
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            @foreach($popularContents as $content)
                                @php
                                    $firstImage = $content->medias->first(fn ($m) => $m->category === 'image') ?? $content->medias->first();
                                @endphp
                                <article class="cb-card">
                                    <a href="{{ route('contenus.show', $content) }}" class="cb-card__media block">
                                        @if($firstImage)
                                            <img src="{{ $firstImage->url }}" alt="{{ $content->titre }}" loading="lazy">
                                        @else
                                            <img src="{{ asset('images/culture-beninoise.jpg') }}" alt="{{ $content->titre }}" loading="lazy">
                                        @endif
                                        <span class="cb-card__tag">{{ $content->type->nom_contenu ?? 'Format non renseigné' }}</span>
                                    </a>
                                    <div class="cb-card__body">
                                        <div class="cb-card__meta">
                                            <span>{{ $content->date_creation?->format('d/m/Y') ?? 'Date non renseignée' }}</span>
                                            <span><i class="far fa-eye mr-1"></i>{{ $content->views_count ?? 0 }}</span>
                                        </div>
                                        <h3 class="cb-card__title">
                                            <a href="{{ route('contenus.show', $content) }}">{{ Str::limit($content->titre, 65) }}</a>
                                        </h3>
                                        <div class="cb-card__footer mt-auto">
                                            <span class="text-xs text-[var(--cb-muted)]">{{ $content->auteur->prenom ?? '' }}</span>
                                            <a href="{{ route('contenus.show', $content) }}" class="cb-read-link">
                                                Lire <i class="fas fa-arrow-right text-[11px]"></i>
                                            </a>
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    @else
                        <p class="text-sm text-[var(--cb-muted)] py-6">Aucun contenu populaire pour cette région pour le moment.</p>
                    @endif
                </div>

                {{-- Contenus récents --}}
                @if($recentContents->count() > 0)
                <div>
                    <h2 class="cb-serif text-3xl font-semibold mb-6 pb-3 border-b border-[var(--cb-line)]">Publications récentes</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        @foreach($recentContents as $content)
                            <article class="rounded-2xl bg-[var(--cb-surface)] border border-[var(--cb-line)] p-5 shadow-[var(--cb-shadow-sm)] hover:border-[var(--cb-line-strong)] transition">
                                <div class="flex items-center justify-between mb-3">
                                    <span class="px-3 py-1 rounded-full bg-[var(--cb-surface-alt)] text-xs font-bold text-[var(--cb-forest)] dark:text-[#D4A338]">
                                        {{ $content->type->nom_contenu ?? 'Format non renseigné' }}
                                    </span>
                                    <span class="text-xs text-[var(--cb-muted)]">{{ $content->date_creation?->diffForHumans() ?? 'Date non renseignée' }}</span>
                                </div>
                                <h3 class="cb-serif text-xl font-semibold mb-3">
                                    <a href="{{ route('contenus.show', $content) }}" class="hover:text-[var(--cb-forest)] dark:hover:text-[#D4A338]">
                                        {{ $content->titre }}
                                    </a>
                                </h3>
                                <div class="flex items-center justify-between pt-3 border-t border-[var(--cb-line)] text-xs text-[var(--cb-muted)]">
                                    <span>{{ $content->auteur->prenom ?? '' }} {{ $content->auteur->nom ?? '' }}</span>
                                    <a href="{{ route('contenus.show', $content) }}" class="cb-read-link">Lire <i class="fas fa-arrow-right text-[10px]"></i></a>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

            {{-- Colonne droite (Sidebar) --}}
            <aside class="lg:col-span-4 space-y-6">
                <div class="rounded-2xl bg-[var(--cb-surface)] border border-[var(--cb-line)] p-6 shadow-[var(--cb-shadow-sm)] space-y-5">
                    <h3 class="cb-serif text-2xl font-semibold">Repères</h3>

                    @if($region->population)
                        <div class="flex items-center gap-3.5">
                            <div class="w-10 h-10 rounded-full bg-[var(--cb-surface-alt)] text-[var(--cb-forest)] dark:text-[#D4A338] flex items-center justify-center shrink-0">
                                <i class="fas fa-users text-sm"></i>
                            </div>
                            <div>
                                <div class="text-xs uppercase tracking-wider text-[var(--cb-muted)]">Population{{ $region->annee_population ? ' · ' . $region->annee_population : '' }}</div>
                                <div class="font-bold text-sm">{{ number_format($region->population, 0, ',', ' ') }} habitants</div>
                            </div>
                        </div>
                    @endif

                    @if($region->superficie)
                        <div class="flex items-center gap-3.5">
                            <div class="w-10 h-10 rounded-full bg-[var(--cb-surface-alt)] text-[var(--cb-forest)] dark:text-[#D4A338] flex items-center justify-center shrink-0">
                                <i class="fas fa-map text-sm"></i>
                            </div>
                            <div>
                                <div class="text-xs uppercase tracking-wider text-[var(--cb-muted)]">Superficie</div>
                                <div class="font-bold text-sm">{{ number_format((float) $region->superficie, fmod((float) $region->superficie, 1.0) === 0.0 ? 0 : 2, ',', ' ') }} km²</div>
                            </div>
                        </div>
                    @endif

                    @if($region->source_donnees)
                        <p class="text-xs text-[var(--cb-muted)] border-t border-[var(--cb-line)] pt-3"><i class="fas fa-circle-info mr-1" aria-hidden="true"></i>Source : {{ $region->source_donnees }}</p>
                    @endif

                    @if(!is_null($region->latitude) && !is_null($region->longitude))
                        <div class="cb-embedded-map">
                            <div class="cb-embedded-map__heading"><i class="fas fa-map-location-dot" aria-hidden="true"></i><span>Repère sur la carte</span></div>
                            <iframe
                                src="https://maps.google.com/maps?q={{ urlencode($region->latitude . ',' . $region->longitude) }}&amp;output=embed"
                                title="Carte du territoire {{ $region->nom_region }}"
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"
                                allowfullscreen></iframe>
                        </div>
                    @endif

                    <div class="pt-3 space-y-2.5 border-t border-[var(--cb-line)]">
                        <a href="{{ route('regions.contents', $region) }}" class="cb-btn cb-btn--primary w-full">
                            Tous les contenus de la région
                        </a>
                        <a href="{{ route('contenus.index', ['region' => $region->id_region]) }}" class="cb-btn cb-btn--ghost w-full">
                            Filtrer dans le journal
                        </a>
                    </div>
                </div>

                @if($similarRegions->count() > 0)
                <div class="rounded-2xl bg-[var(--cb-surface)] border border-[var(--cb-line)] p-6 shadow-[var(--cb-shadow-sm)]">
                    <h3 class="cb-serif text-2xl font-semibold mb-4">Territoires partageant des langues</h3>
                    <div class="space-y-3">
                        @foreach($similarRegions as $similar)
                            <a href="{{ route('regions.show', $similar) }}" class="flex items-center gap-3.5 p-2.5 rounded-xl hover:bg-[var(--cb-surface-alt)] transition group">
                                <div class="w-11 h-11 rounded-xl bg-[var(--cb-forest)] text-[#F3E5BD] flex items-center justify-center cb-serif text-xl font-bold shrink-0">
                                    {{ substr($similar->nom_region, 0, 1) }}
                                </div>
                                <div class="min-w-0">
                                    <div class="font-bold text-sm group-hover:text-[var(--cb-forest)] dark:group-hover:text-[#D4A338] truncate">{{ $similar->nom_region }}</div>
                                    <div class="text-xs text-[var(--cb-muted)]">{{ $similar->contenus_count }} contenus</div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
                @endif
            </aside>
        </div>
    </div>
</section>
@endsection
