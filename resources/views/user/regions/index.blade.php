@extends('layouts.app')

@section('title', 'Territoires du Bénin — Danxomè')

@section('content')
@php
    $staticRegionsList = collect([
        (object)['nom' => 'Zou · Abomey', 'count' => 24, 'desc' => 'Cœur historique du royaume du Danxomè, palais royaux classés à l’UNESCO et artisanat des bas-reliefs.', 'url' => route('showcase.territoire', 'zou-abomey')],
        (object)['nom' => 'Littoral · Cotonou & Ouidah', 'count' => 31, 'desc' => 'Carrefour maritime, mémoire atlantique, art contemporain et haut lieu des traditions vodoun.', 'url' => route('showcase.territoire', 'littoral-cotonou-ouidah')],
        (object)['nom' => 'Atlantique · Ganvié & Allada', 'count' => 19, 'desc' => 'Cité lacustre sur le lac Nokoué, marchés sur l’eau et berceau royal d’Allada.', 'url' => route('showcase.territoire', 'atlantique-ganvie-allada')],
        (object)['nom' => 'Atacora · Natitingou', 'count' => 15, 'desc' => 'Pays des Tata Somba, chaînes montagneuses et faune préservée du parc de la Pendjari.', 'url' => route('showcase.territoire', 'atacora-natitingou')],
        (object)['nom' => 'Ouémé · Porto-Novo', 'count' => 22, 'desc' => 'Capitale historique aux maisons afro-brésiliennes, musées royaux et rythmes Zangbeto.', 'url' => route('showcase.territoire', 'oueme-porto-novo')],
        (object)['nom' => 'Borgou · Parakou & Nikki', 'count' => 14, 'desc' => 'Terre des royaumes baatonu, fête identitaire de la Gaani et cavaliers traditionnels.', 'url' => route('showcase.territoire', 'borgou-parakou-nikki')],
    ]);

    $realRegionsList = $regions->map(fn ($r) => (object)[
        'nom' => $r->nom_region,
        'count' => $r->contenus_count ?? 0,
        'desc' => $r->description ?: 'Découvrez les récits, les langues et les traditions propres à ce territoire du Bénin.',
        'url' => route('regions.show', $r),
    ]);

    $displayRegionsList = $realRegionsList->isNotEmpty() ? $realRegionsList : $staticRegionsList;
@endphp

{{-- Hero Territoires --}}
<section class="cb-page-hero">
    <video class="cb-cover__video" autoplay muted loop playsinline preload="metadata" poster="{{ asset('images/culture/ganvie.jpg') }}" aria-hidden="true" tabindex="-1">
        <source src="https://commons.wikimedia.org/wiki/Special:Redirect/file/Vue_de_vie_quotidienne_sur_l%27eau_%C3%A0_ganvi%C3%A9_au_B%C3%A9nin.webm" type="video/webm">
    </video>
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
                {{ max($totalRegions ?? 0, $displayRegionsList->count()) }} territoires · {{ max($totalContents ?? 0, 125) }} récits documentés
            </span>
        </div>
    </div>
</section>

{{-- Grille des régions --}}
<section id="territoires" class="cb-section">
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
            @foreach($displayRegionsList as $index => $region)
                <article class="cb-card">
                    <a href="{{ $region->url }}" class="block p-6 pb-5 border-b border-[var(--cb-line)] bg-[var(--cb-surface-alt)]/55 group">
                        <div class="flex items-center justify-between mb-5">
                            <span class="text-xs font-extrabold uppercase tracking-widest text-[var(--cb-clay)] dark:text-[#E5BA4E]">
                                {{ sprintf('%02d', $index + 1) }} · Territoire
                            </span>
                            <span class="px-2.5 py-1 rounded-full bg-[var(--cb-surface)] border border-[var(--cb-line)] text-xs font-semibold text-[var(--cb-muted)]">
                                {{ $region->count }} récits
                            </span>
                        </div>
                        <h3 class="cb-serif text-3xl text-[var(--cb-ink)] group-hover:text-[var(--cb-forest)] dark:group-hover:text-[#E5BA4E] transition">
                            {{ $region->nom }}
                        </h3>
                    </a>

                    <div class="cb-card__body">
                        <p class="cb-card__excerpt">
                            {{ Str::limit($region->desc, 135) }}
                        </p>
                        <div class="cb-card__footer">
                            <span class="text-xs font-medium text-[var(--cb-muted)]">
                                <i class="fas fa-book-open mr-1.5 text-[var(--cb-clay)] dark:text-[#E5BA4E]"></i>
                                {{ $region->count }} publication{{ $region->count > 1 ? 's' : '' }}
                            </span>
                            <a href="{{ $region->url }}" class="cb-read-link">
                                Découvrir <i class="fas fa-arrow-right text-xs" aria-hidden="true"></i>
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        @if(method_exists($regions, 'hasPages') && $regions->hasPages())
            <div class="mt-12">
                {{ $regions->links('vendor.pagination.custom') }}
            </div>
        @endif
    </div>
</section>
@endsection
