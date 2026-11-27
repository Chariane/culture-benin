@extends('layouts.app')

@section('title', $region->nom_region . ' — CultureBénin')

@section('content')
{{-- Hero Région --}}
<section class="cb-page-hero">
    <img src="{{ asset('images/culture/ganvie.jpg') }}" alt="" class="cb-page-hero__bg" aria-hidden="true">
    <div class="cb-page-hero__scrim" aria-hidden="true"></div>
    <div class="cb-container">
        <nav class="flex items-center gap-2 text-xs font-medium text-white/70 mb-6" aria-label="Fil d’Ariane">
            <a href="{{ route('home') }}" class="hover:text-[#D4A338] transition">Accueil</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('regions.index') }}" class="hover:text-[#D4A338] transition">Territoires</a>
            <span aria-hidden="true">/</span>
            <span class="text-white">{{ $region->nom_region }}</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-end">
            <div class="lg:col-span-7">
                <p class="cb-eyebrow cb-eyebrow--light">Territoire du Bénin</p>
                <h1>{{ $region->nom_region }}</h1>
                <p class="cb-page-hero__desc">
                    {{ $region->description ?: 'Découvrez l’histoire, les langues et les récits vivants de ce territoire.' }}
                </p>
            </div>

            <div class="lg:col-span-5 grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-2 gap-3">
                <div class="rounded-2xl bg-white/10 backdrop-blur-md border border-white/15 p-4 text-center">
                    <div class="cb-serif text-3xl font-semibold text-[#D4A338]">{{ $stats['total_contents'] }}</div>
                    <div class="text-[11px] uppercase tracking-wider text-white/75 mt-1">Contenus</div>
                </div>
                <div class="rounded-2xl bg-white/10 backdrop-blur-md border border-white/15 p-4 text-center">
                    <div class="cb-serif text-3xl font-semibold text-[#D4A338]">{{ $stats['languages'] }}</div>
                    <div class="text-[11px] uppercase tracking-wider text-white/75 mt-1">Langues</div>
                </div>
                <div class="rounded-2xl bg-white/10 backdrop-blur-md border border-white/15 p-4 text-center">
                    <div class="cb-serif text-3xl font-semibold text-[#D4A338]">{{ $stats['authors'] }}</div>
                    <div class="text-[11px] uppercase tracking-wider text-white/75 mt-1">Auteurs</div>
                </div>
                <div class="rounded-2xl bg-white/10 backdrop-blur-md border border-white/15 p-4 text-center">
                    <div class="cb-serif text-3xl font-semibold text-[#D4A338]">{{ $stats['premium_contents'] }}</div>
                    <div class="text-[11px] uppercase tracking-wider text-white/75 mt-1">Premium</div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Corps principal --}}
<section class="py-14">
    <div class="cb-container">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            {{-- Colonne gauche --}}
            <div class="lg:col-span-8 space-y-12">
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
                                    $firstImage = $content->medias->first(fn ($m) => strtolower($m->typeMedia->nom_media ?? '') === 'image') ?? $content->medias->first();
                                @endphp
                                <article class="cb-card">
                                    <a href="{{ route('contenus.show', $content) }}" class="cb-card__media block">
                                        @if($firstImage)
                                            <img src="{{ Storage::url($firstImage->chemin) }}" alt="{{ $content->titre }}" loading="lazy">
                                        @else
                                            <img src="{{ asset('images/culture-beninoise.jpg') }}" alt="{{ $content->titre }}" loading="lazy">
                                        @endif
                                        <span class="cb-card__tag">{{ $content->type->nom_contenu ?? 'Article' }}</span>
                                    </a>
                                    <div class="cb-card__body">
                                        <div class="cb-card__meta">
                                            <span>{{ $content->date_creation->format('d/m/Y') }}</span>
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
                                        {{ $content->type->nom_contenu ?? 'Article' }}
                                    </span>
                                    <span class="text-xs text-[var(--cb-muted)]">{{ $content->date_creation->diffForHumans() }}</span>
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
                                <div class="text-xs uppercase tracking-wider text-[var(--cb-muted)]">Population</div>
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
                                <div class="font-bold text-sm">{{ number_format($region->superficie, 0, ',', ' ') }} km²</div>
                            </div>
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
                    <h3 class="cb-serif text-2xl font-semibold mb-4">Territoires voisins</h3>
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
