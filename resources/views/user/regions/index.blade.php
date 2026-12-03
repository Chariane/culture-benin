@extends('layouts.app')

@section('title', 'Territoires du Bénin — Danxomè')

@section('content')
{{-- Hero Territoires --}}
<section class="cb-page-hero">
    <img src="{{ asset('images/culture-beninoise.jpg') }}" alt="" class="cb-page-hero__bg" aria-hidden="true">
    <div class="cb-page-hero__scrim" aria-hidden="true"></div>
    <div class="cb-container">
        <nav class="flex items-center gap-2 text-xs font-medium text-white/75 mb-6" aria-label="Fil d’Ariane">
            <a href="{{ route('home') }}" class="hover:text-[#E5BA4E] transition">Accueil</a>
            <span aria-hidden="true">/</span>
            <span class="text-white font-semibold">Territoires</span>
        </nav>

        <p class="cb-eyebrow cb-eyebrow--light">Du nord au littoral</p>
        <h1>Le Bénin, territoire<br><em>de rencontres.</em></h1>
        <p class="cb-page-hero__desc">
            Chaque lieu porte ses langues, ses gestes, ses paysages et ses mémoires. Entrez dans la diversité des territoires béninois.
        </p>

        <div class="mt-7 flex flex-wrap items-center gap-4">
            <a href="#territoires" class="cb-btn cb-btn--gold">
                Parcourir les régions <i class="fas fa-arrow-down text-xs" aria-hidden="true"></i>
            </a>
            <span class="text-xs font-semibold text-white/80">
                {{ $totalRegions ?? 0 }} territoires · {{ $totalContents ?? 0 }} récits publiés
            </span>
        </div>
    </div>
</section>

{{-- Grille des régions --}}
<section id="territoires" class="cb-section cb-public-section">
    <div class="cb-container">
        <div class="cb-section-head">
            <div>
                <p class="cb-eyebrow">À travers le pays</p>
                <h2>Des territoires, <em>des identités.</em></h2>
            </div>
            <p class="text-sm text-[var(--cb-muted)] max-w-sm">
                Choisissez une région pour en découvrir les récits, les langues parlées et les patrimoines vivants.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
            @foreach($regions as $index => $region)
                <article class="cb-card">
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
                        <p class="cb-card__excerpt">
                            {{ Str::limit(($region->description ?? ''), 135) }}
                        </p>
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
    </div>
</section>
@endsection
