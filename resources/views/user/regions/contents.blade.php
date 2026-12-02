@extends('layouts.app')

@section('title', 'Récits de ' . $region->nom_region . ' — Danxomè')

@section('content')
<section class="cb-page-hero">
    <img src="{{ $contents->first()?->medias->first()?->url ?? asset('images/culture-beninoise.jpg') }}" alt="" class="cb-page-hero__bg" aria-hidden="true">
    <div class="cb-page-hero__scrim" aria-hidden="true"></div>
    <div class="cb-container">
        <nav class="flex items-center gap-2 text-xs font-medium text-white/75 mb-6" aria-label="Fil d’Ariane">
            <a href="{{ route('home') }}" class="hover:text-[#E5BA4E] transition">Accueil</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('regions.index') }}" class="hover:text-[#E5BA4E] transition">Territoires</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('regions.show', $region) }}" class="hover:text-[#E5BA4E] transition">{{ $region->nom_region }}</a>
            <span aria-hidden="true">/</span>
            <span class="text-white font-semibold">Publications</span>
        </nav>

        <p class="cb-eyebrow cb-eyebrow--light">Archives régionales</p>
        <h1>{{ $region->nom_region }} : <em>les récits.</em></h1>
        <p class="cb-page-hero__desc">
            {{ $contents->total() }} publication{{ $contents->total() > 1 ? 's' : '' }} culturelle{{ $contents->total() > 1 ? 's' : '' }} trouvée{{ $contents->total() > 1 ? 's' : '' }} pour ce territoire.
        </p>
    </div>
</section>

<section class="cb-section">
    <div class="cb-container">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
            @forelse($contents as $content)
                @php
                    $firstImage = $content->medias->first(fn ($m) => strtolower($m->typeMedia->nom_media ?? '') === 'image') ?? $content->medias->first();
                @endphp
                <article class="cb-card">
                    <a href="{{ route('contenus.show', $content) }}" class="cb-card__media block">
                        @if($firstImage)
                            <img src="{{ $firstImage->url }}" alt="{{ $content->titre }}" loading="lazy">
                        @else
                            <img src="{{ asset('images/connexion-culture-beninoise.jpg') }}" alt="{{ $content->titre }}" loading="lazy">
                        @endif
                        <span class="cb-card__tag">{{ $content->type->nom_contenu ?? 'Format non renseigné' }}</span>
                        @if($content->premium)
                            <span class="cb-card__premium"><i class="fas fa-crown mr-1"></i>Premium</span>
                        @endif
                    </a>
                    <div class="cb-card__body">
                        <div class="cb-card__meta">
                            <span>{{ $content->date_creation?->format('d/m/Y') ?? 'Date non renseignée' }}</span>
                            <span><i class="far fa-eye mr-1"></i>{{ $content->views_count ?? $content->nombre_vues ?? 0 }}</span>
                        </div>
                        <h3 class="cb-card__title">
                            <a href="{{ route('contenus.show', $content) }}">{{ $content->titre }}</a>
                        </h3>
                        <p class="cb-card__excerpt">{{ Str::limit(strip_tags($content->texte), 115) }}</p>
                        <div class="cb-card__footer">
                            <span class="text-xs font-medium text-[var(--cb-muted)]">
                                {{ $content->auteur->prenom ?? '' }} {{ $content->auteur->nom ?? '' }}
                            </span>
                            <a href="{{ route('contenus.show', $content) }}" class="cb-read-link">
                                Lire <i class="fas fa-arrow-right text-[11px]"></i>
                            </a>
                        </div>
                    </div>
                </article>
            @empty
                <div class="col-span-full rounded-3xl bg-[var(--cb-surface)] border border-[var(--cb-line)] p-12 text-center max-w-xl mx-auto">
                    <i class="fas fa-compass text-3xl text-[var(--cb-muted)] mb-4"></i>
                    <h3 class="cb-serif text-2xl font-semibold mb-2">Aucun contenu trouvé</h3>
                    <p class="text-sm text-[var(--cb-muted)] mb-6">Aucun contenu n’est encore disponible pour cette région.</p>
                    <a href="{{ route('regions.index') }}" class="cb-btn cb-btn--primary">Retour aux territoires</a>
                </div>
            @endforelse
        </div>

        @if($contents->hasPages())
            <div class="mt-12">
                {{ $contents->links() }}
            </div>
        @endif
    </div>
</section>
@endsection
