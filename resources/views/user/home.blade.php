@extends('layouts.app')

@section('title', 'Danxomè — Patrimoine vivant, récits et cultures du Bénin')

@section('content')
<div class="culture-home">
    @php
        // Données éditoriales statiques de démonstration (utilisées si la base est vide ou partielle)
        $staticStories = collect([
            (object)[
                'is_static' => true,
                'titre' => 'Les Palais royaux d’Abomey : mémoire sculptée des rois du Danxomè',
                'type_nom' => 'Patrimoine',
                'region_nom' => 'Zou · Abomey',
                'date_str' => '24 Nov 2026',
                'vues' => 1840,
                'auteur_nom' => 'Sènakpon Houngbédji',
                'image' => asset('images/culture/abomey.jpg'),
                'excerpt' => 'Bas-reliefs en terre polychrome, trônes sculptés et récits dynastiques : plongée au cœur de l’ancienne capitale royale classée à l’UNESCO.',
                'url' => route('showcase.recit', 'palais-royaux-abomey'),
            ],
            (object)[
                'is_static' => true,
                'titre' => 'Ganvié sur le lac Nokoué : l’architecture lacustre des Tofinu',
                'type_nom' => 'Reportage',
                'region_nom' => 'Atlantique · Ganvié',
                'date_str' => '21 Nov 2026',
                'vues' => 1420,
                'auteur_nom' => 'Mahugnon Dossou',
                'image' => asset('images/culture/ganvie.jpg'),
                'excerpt' => 'Comment tout un peuple a inventé sur pilotis une cité flottante rythmée par les pirogues et les marchés sur l’eau.',
                'url' => route('showcase.recit', 'ganvie-architecture-lacustre'),
            ],
            (object)[
                'is_static' => true,
                'titre' => 'Ouidah, cité spirituelle : de la Route des Esclaves au Vodoun contemporain',
                'type_nom' => 'Histoire',
                'region_nom' => 'Littoral · Ouidah',
                'date_str' => '18 Nov 2026',
                'vues' => 2190,
                'premium' => true,
                'auteur_nom' => 'Afiavi Glèlè',
                'image' => asset('images/culture/ouidah.jpg'),
                'excerpt' => 'Entre recueillement historique face à l’Atlantique et ferveur des couvents, Ouidah demeure le carrefour spirituel du Bénin.',
                'url' => route('showcase.recit', 'ouidah-cite-spirituelle'),
            ],
            (object)[
                'is_static' => true,
                'titre' => 'Les Tata Somba de l’Atacora : forteresses de terre et cosmogonie',
                'type_nom' => 'Architecture',
                'region_nom' => 'Atacora · Natitingou',
                'date_str' => '15 Nov 2026',
                'vues' => 980,
                'auteur_nom' => 'Kouagou N’Tcha',
                'image' => asset('images/culture/pendjari.jpg'),
                'excerpt' => 'Dans les montagnes du nord-ouest, chaque tourelle d’argile raconte l’équilibre entre la famille, la terre et les ancêtres.',
                'url' => route('showcase.recit', 'tata-somba-atacora'),
            ],
        ]);

        // Normalisation des contenus récents réels + complétion statique jusqu'à 4 éléments
        $realRecent = $recentContents->map(function ($item) {
            $img = $item->medias->first(fn ($m) => strtolower($m->typeMedia->nom_media ?? '') === 'image');
            return (object)[
                'is_static' => false,
                'titre' => $item->titre,
                'type_nom' => $item->type->nom_contenu ?? 'Récit',
                'region_nom' => $item->region->nom_region ?? 'Bénin',
                'date_str' => $item->date_creation ? $item->date_creation->format('d M Y') : '',
                'vues' => $item->nombre_vues ?? 0,
                'auteur_nom' => trim(($item->auteur->prenom ?? '') . ' ' . ($item->auteur->nom ?? '')) ?: 'Danxomè',
                'image' => $img ? Storage::url($img->chemin) : asset('images/culture/abomey.jpg'),
                'excerpt' => Str::limit(strip_tags($item->texte), 175),
                'url' => route('contenus.show', $item),
                'premium' => (bool) ($item->premium ?? false),
            ];
        });

        $mergedRecent = $realRecent->concat($staticStories)->take(4);
        $lead = $mergedRecent->first();
        $feedContents = $mergedRecent->skip(1)->take(3);

        // Normalisation des contenus populaires + complétion statique jusqu'à 3 éléments
        $staticPopular = collect([
            (object)[
                'titre' => 'Les rythmes Sakpata et Zangbeto : gardiens nocturnes de Porto-Novo',
                'type_nom' => 'Musique & Rites',
                'vues' => 3420,
                'premium' => true,
                'auteur_nom' => 'Adjovi Akplogan',
                'image' => asset('images/culture-beninoise.jpg'),
                'excerpt' => 'Au cœur des quartiers historiques d’Adjatchè, les tambours parlent encore la langue des anciens rois.',
                'url' => route('showcase.recit', 'rythmes-sakpata-zangbeto'),
            ],
            (object)[
                'titre' => 'L’art de l’igname pilée et des sauces royales du Sud-Bénin',
                'type_nom' => 'Gastronomie',
                'vues' => 2870,
                'auteur_nom' => 'Bénédicte Sodjinou',
                'image' => asset('images/connexion-culture-beninoise.jpg'),
                'excerpt' => 'De la récolte célébrée à Savalou aux tables familiales de Cotonou, voyage culinaire au pays du goût.',
                'url' => route('showcase.recit', 'igname-pilee-sauces-royales'),
            ],
            (object)[
                'titre' => 'Parler Fon, Yoruba, Bariba et Ditammari : le Bénin des 50 langues',
                'type_nom' => 'Langues',
                'vues' => 2510,
                'auteur_nom' => 'Tunde Adéwalé',
                'image' => asset('images/culture/ouidah.jpg'),
                'excerpt' => 'Comment les proverbes et chants oraux préservent la sagesse et l’humour de chaque communauté.',
                'url' => route('showcase.recit', 'benin-50-langues'),
            ],
        ]);

        $realPopular = ($contenusPopulaires ?? collect())->map(function ($item) {
            $img = $item->medias->first(fn ($m) => strtolower($m->typeMedia->nom_media ?? '') === 'image');
            return (object)[
                'titre' => $item->titre,
                'type_nom' => $item->type->nom_contenu ?? 'Récit',
                'vues' => $item->views_count ?? $item->nombre_vues ?? 0,
                'auteur_nom' => trim(($item->auteur->prenom ?? '') . ' ' . ($item->auteur->nom ?? '')) ?: 'Danxomè',
                'image' => $img ? Storage::url($img->chemin) : asset('images/culture-beninoise.jpg'),
                'excerpt' => Str::limit(strip_tags($item->texte), 100),
                'url' => route('contenus.show', $item),
            ];
        });
        $displayPopular = $realPopular->concat($staticPopular)->take(3);

        // Régions populaires + complétion statique
        $staticRegions = collect([
            (object)['nom' => 'Zou · Abomey', 'count' => 24, 'url' => route('showcase.territoire', 'zou-abomey')],
            (object)['nom' => 'Atlantique · Ganvié & Allada', 'count' => 19, 'url' => route('showcase.territoire', 'atlantique-ganvie-allada')],
            (object)['nom' => 'Littoral · Ouidah & Cotonou', 'count' => 31, 'url' => route('showcase.territoire', 'littoral-cotonou-ouidah')],
            (object)['nom' => 'Atacora · Natitingou & Pendjari', 'count' => 15, 'url' => route('showcase.territoire', 'atacora-natitingou')],
            (object)['nom' => 'Ouémé · Porto-Novo', 'count' => 22, 'url' => route('showcase.territoire', 'oueme-porto-novo')],
            (object)['nom' => 'Borgou · Parakou & Nikki', 'count' => 14, 'url' => route('showcase.territoire', 'borgou-parakou-nikki')],
        ]);

        $realRegions = ($popularRegions ?? collect())->map(fn ($r) => (object)[
            'nom' => $r->nom_region,
            'count' => $r->contenus_count ?? 0,
            'url' => route('regions.show', $r),
        ]);
        $displayRegions = $realRegions->concat($staticRegions)->take(6);

        $statContenus = max((int)($stats['contenus'] ?? 0), 48);
        $statRegions = max((int)($stats['regions'] ?? 0), 12);
        $statAuteurs = max((int)($stats['auteurs'] ?? 0), 18);
    @endphp

    {{-- 1. COUVERTURE ÉDITORIALE PLEIN ÉCRAN --}}
    <section class="cb-cover">
        <video class="cb-cover__video" autoplay muted loop playsinline preload="metadata" poster="{{ asset('images/culture/ouidah.jpg') }}" aria-hidden="true" tabindex="-1">
            <source src="https://commons.wikimedia.org/wiki/Special:Redirect/file/Vaudou_%C3%A0_Ouidah_%283%29.webm" type="video/webm">
        </video>
        <div class="cb-cover__scrim" aria-hidden="true"></div>

        <div class="cb-container">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                {{-- Colonne Gauche : Voix & Chiffres clés --}}
                <div class="lg:col-span-7">
                    <p class="cb-eyebrow cb-eyebrow--light">Maison éditoriale · République du Bénin</p>
                    <h1 class="cb-cover__title">
                        Le Bénin,<br>
                        <em>au fil des voix.</em>
                    </h1>
                    <p class="text-base sm:text-lg leading-relaxed text-[#F2EDE2]/85 max-w-xl">
                        Récits, arts, langues, mémoires et réalités contemporaines : une revue numérique dédiée à celles et ceux qui vivent et transmettent la culture béninoise.
                    </p>

                    <div class="flex flex-wrap items-center gap-4 mt-8">
                        <a href="{{ route('contenus.index') }}" class="cb-btn cb-btn--lg cb-btn--gold">
                            Lire le journal <i class="fas fa-arrow-right text-xs" aria-hidden="true"></i>
                        </a>
                        <a href="{{ route('regions.index') }}" class="cb-btn cb-btn--lg cb-btn--outline-light">
                            Explorer les territoires
                        </a>
                    </div>

                    <div class="flex flex-wrap items-center gap-7 sm:gap-10 mt-10 pt-7 border-t border-white/15">
                        <div>
                            <div class="cb-serif text-3xl sm:text-4xl text-[#E5BA4E] leading-none tabular-nums">{{ $statContenus }}</div>
                            <div class="text-[11px] uppercase tracking-[0.14em] text-white/70 mt-1.5">Récits publiés</div>
                        </div>
                        <span class="h-8 w-px bg-white/15 hidden sm:block" aria-hidden="true"></span>
                        <div>
                            <div class="cb-serif text-3xl sm:text-4xl text-[#E5BA4E] leading-none tabular-nums">{{ $statRegions }}</div>
                            <div class="text-[11px] uppercase tracking-[0.14em] text-white/70 mt-1.5">Départements</div>
                        </div>
                        <span class="h-8 w-px bg-white/15 hidden sm:block" aria-hidden="true"></span>
                        <div>
                            <div class="cb-serif text-3xl sm:text-4xl text-[#E5BA4E] leading-none tabular-nums">{{ $statAuteurs }}</div>
                            <div class="text-[11px] uppercase tracking-[0.14em] text-white/70 mt-1.5">Passeurs de mémoire</div>
                        </div>
                    </div>
                </div>

                {{-- Colonne Droite : Dossier À la une en verre dépoli --}}
                @if($lead)
                <div class="lg:col-span-5">
                    <article class="rounded-3xl bg-white/10 backdrop-blur-xl border border-white/20 p-4 sm:p-5 shadow-2xl">
                        <a href="{{ $lead->url }}" class="block relative aspect-[16/10] rounded-2xl overflow-hidden bg-[#141715] group">
                            <img src="{{ $lead->image }}" alt="{{ $lead->titre }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                            <span class="absolute top-3 left-3 px-3 py-1 rounded-full bg-[#E5BA4E] text-[#131B16] text-[10px] font-extrabold uppercase tracking-wider">
                                À la une
                            </span>
                            <span class="absolute bottom-3 left-3 px-3 py-1 rounded-full bg-black/55 backdrop-blur-md text-white text-[11px] font-semibold">
                                {{ $lead->region_nom }}
                            </span>
                        </a>

                        <div class="pt-4 px-1 space-y-2.5">
                            <div class="flex items-center justify-between text-[11px] font-semibold text-white/70">
                                <span>{{ $lead->type_nom }} · {{ $lead->date_str }}</span>
                                <span><i class="far fa-eye mr-1" aria-hidden="true"></i>{{ number_format($lead->vues, 0, ',', ' ') }}</span>
                            </div>
                            <h2 class="cb-serif text-2xl sm:text-[1.7rem] leading-snug text-white">
                                <a href="{{ $lead->url }}" class="hover:text-[#F4E7C3] transition">{{ $lead->titre }}</a>
                            </h2>
                            <p class="text-xs sm:text-sm text-white/75 line-clamp-2 leading-relaxed">
                                {{ $lead->excerpt }}
                            </p>
                            <div class="pt-2 flex items-center justify-between border-t border-white/15">
                                <span class="text-xs text-white/70">Par {{ $lead->auteur_nom }}</span>
                                <a href="{{ $lead->url }}" class="inline-flex items-center gap-2 text-xs font-bold text-[#E5BA4E] hover:text-white transition">
                                    Lire le dossier <i class="fas fa-arrow-right text-[10px]" aria-hidden="true"></i>
                                </a>
                            </div>
                        </div>
                    </article>

                    {{-- Accès rapides repères --}}
                    <div class="grid grid-cols-2 gap-3 mt-3">
                        <a href="{{ route('showcase.territoire', 'zou-abomey') }}" class="flex items-center justify-between px-4 py-2.5 rounded-2xl bg-white/10 hover:bg-white/15 border border-white/15 backdrop-blur-md text-xs font-semibold text-white transition">
                            <span>Abomey · UNESCO</span>
                            <i class="fas fa-arrow-right text-[10px] text-[#E5BA4E]" aria-hidden="true"></i>
                        </a>
                        <a href="{{ route('showcase.recit', 'ouidah-cite-spirituelle') }}" class="flex items-center justify-between px-4 py-2.5 rounded-2xl bg-white/10 hover:bg-white/15 border border-white/15 backdrop-blur-md text-xs font-semibold text-white transition">
                            <span>Ouidah · Mémoire</span>
                            <i class="fas fa-arrow-right text-[10px] text-[#E5BA4E]" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </section>

    {{-- 2. INDEX DES FORMATS --}}
    <nav class="cb-index-bar" aria-label="Explorer par format">
        <div class="cb-container">
            <div class="cb-index-bar__track">
                <a class="cb-pill cb-pill--active" href="{{ route('contenus.index') }}">
                    <i class="fas fa-compass text-[11px]" aria-hidden="true"></i> Tout le journal
                </a>
                @forelse($typesContenus as $type)
                    <a class="cb-pill" href="{{ route('contenus.by-type', $type->id_type_contenu) }}">
                        {{ $type->nom_contenu }}
                    </a>
                @empty
                    <a class="cb-pill" href="{{ route('contenus.index') }}">Patrimoine</a>
                    <a class="cb-pill" href="{{ route('contenus.index') }}">Histoire &amp; Royaumes</a>
                    <a class="cb-pill" href="{{ route('contenus.index') }}">Arts &amp; Musique</a>
                    <a class="cb-pill" href="{{ route('contenus.index') }}">Langues nationales</a>
                    <a class="cb-pill" href="{{ route('contenus.index') }}">Gastronomie</a>
                @endforelse
                <a class="cb-pill" href="{{ route('regions.index') }}">
                    <i class="fas fa-map-marker-alt text-[11px]" aria-hidden="true"></i> Par territoire
                </a>
            </div>
        </div>
    </nav>

    {{-- 3. À LA UNE & LE FIL DU PAYS (GRILLE ASYMÉTRIQUE 7 / 5) --}}
    <section id="a-decouvrir" class="cb-section">
        <div class="cb-container">
            <div class="cb-section-head">
                <div>
                    <p class="cb-eyebrow">Édition du jour</p>
                    <h2>Le fil <em>du pays.</em></h2>
                </div>
                <a href="{{ route('contenus.index') }}" class="cb-read-link">
                    Toutes les publications <i class="fas fa-arrow-right text-xs" aria-hidden="true"></i>
                </a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
                {{-- Grand dossier à la une (7 colonnes) --}}
                <article class="lg:col-span-7 cb-card">
                    <a href="{{ $lead->url }}" class="cb-card__media block !aspect-[16/10]">
                        <img src="{{ $lead->image }}" alt="{{ $lead->titre }}">
                        <span class="cb-card__tag">{{ $lead->type_nom }}</span>
                        @if(!empty($lead->premium))
                            <span class="cb-card__premium"><i class="fas fa-crown mr-1" aria-hidden="true"></i>Premium</span>
                        @endif
                    </a>
                    <div class="cb-card__body !p-7">
                        <div class="cb-card__meta">
                            <span>{{ $lead->region_nom }} · {{ $lead->date_str }}</span>
                            <span><i class="far fa-eye mr-1" aria-hidden="true"></i>{{ number_format($lead->vues, 0, ',', ' ') }} lectures</span>
                        </div>
                        <h3 class="cb-card__title !text-3xl sm:!text-4xl">
                            <a href="{{ $lead->url }}">{{ $lead->titre }}</a>
                        </h3>
                        <p class="cb-card__excerpt !text-base">{{ $lead->excerpt }}</p>
                        <div class="cb-card__footer">
                            <span class="text-xs font-semibold text-[var(--cb-muted)]">
                                Par {{ $lead->auteur_nom }}
                            </span>
                            <a href="{{ $lead->url }}" class="cb-read-link">
                                Lire le dossier <i class="fas fa-arrow-right text-xs" aria-hidden="true"></i>
                            </a>
                        </div>
                    </div>
                </article>

                {{-- Liste éditoriale compacte (5 colonnes) --}}
                <div class="lg:col-span-5 divide-y divide-[var(--cb-line)]">
                    @foreach($feedContents as $content)
                        <article class="cb-story-row group">
                            <a href="{{ $content->url }}" class="cb-story-row__thumb block">
                                <img src="{{ $content->image }}" alt="{{ $content->titre }}" loading="lazy">
                            </a>
                            <div class="min-w-0">
                                <div class="flex items-center gap-2 text-[11px] font-bold uppercase tracking-wider text-[var(--cb-muted)] mb-1">
                                    <span class="text-[var(--cb-clay)] dark:text-[#E5BA4E]">{{ $content->type_nom }}</span>
                                    <span>·</span>
                                    <span>{{ $content->region_nom }}</span>
                                </div>
                                <h3 class="cb-serif text-xl sm:text-2xl leading-snug text-[var(--cb-ink)] mb-1.5">
                                    <a href="{{ $content->url }}" class="group-hover:text-[var(--cb-forest)] dark:group-hover:text-[#E5BA4E] transition">
                                        {{ $content->titre }}
                                    </a>
                                </h3>
                                <p class="text-xs text-[var(--cb-muted)] line-clamp-2">{{ $content->excerpt }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- 4. LES PLUS LUS (NUMÉROTÉS 01, 02, 03) --}}
    <section class="cb-section cb-section--alt">
        <div class="cb-container">
            <div class="cb-section-head">
                <div>
                    <p class="cb-eyebrow">Sélection des lecteurs</p>
                    <h2>Les récits <em>les plus lus.</em></h2>
                </div>
                <a href="{{ route('contenus.index', ['sort' => 'popularite']) }}" class="cb-read-link">
                    Tout le classement <i class="fas fa-arrow-right text-xs" aria-hidden="true"></i>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-7">
                @foreach($displayPopular as $index => $pop)
                    <article class="cb-card">
                        <a href="{{ $pop->url }}" class="cb-card__media block">
                            <img src="{{ $pop->image }}" alt="{{ $pop->titre }}" loading="lazy">
                            <span class="cb-card__tag">{{ $pop->type_nom }}</span>
                            @if(!empty($pop->premium))
                                <span class="cb-card__premium"><i class="fas fa-crown mr-1" aria-hidden="true"></i>Premium</span>
                            @endif
                        </a>
                        <div class="cb-card__body">
                            <div class="flex items-baseline justify-between mb-2">
                                <span class="cb-serif text-4xl text-[var(--cb-gold)] leading-none">{{ sprintf('%02d', $index + 1) }}</span>
                                <span class="text-xs font-semibold text-[var(--cb-muted)]"><i class="far fa-eye mr-1" aria-hidden="true"></i>{{ number_format($pop->vues, 0, ',', ' ') }}</span>
                            </div>
                            <h3 class="cb-card__title">
                                <a href="{{ $pop->url }}">{{ $pop->titre }}</a>
                            </h3>
                            <p class="cb-card__excerpt">{{ $pop->excerpt }}</p>
                            <div class="cb-card__footer">
                                <span class="text-xs font-medium text-[var(--cb-muted)]">{{ $pop->auteur_nom }}</span>
                                <a href="{{ $pop->url }}" class="cb-read-link">
                                    Lire <i class="fas fa-arrow-right text-[11px]" aria-hidden="true"></i>
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 5. MOSAÏQUE ARCHITECTURALE DU PATRIMOINE --}}
    <section class="cb-section">
        <div class="cb-container">
            <div class="cb-section-head">
                <div>
                    <p class="cb-eyebrow">Visages du Bénin</p>
                    <h2>Un patrimoine <em>pluriel et vivant.</em></h2>
                </div>
                <p class="text-sm text-[var(--cb-muted)] max-w-sm">
                    Des palais royaux d’Abomey aux cités lacustres du Nokoué, chaque région préserve une mémoire singulière.
                </p>
            </div>

            <div class="cb-mosaic">
                <a href="{{ route('regions.index') }}" class="cb-mosaic__tile cb-mosaic__tile--tall group">
                    <img src="{{ asset('images/culture/abomey.jpg') }}" alt="Palais royaux d’Abomey" loading="lazy">
                    <div class="cb-mosaic__caption">
                        <span>Zou · Patrimoine UNESCO</span>
                        <strong>Palais royaux d’Abomey</strong>
                    </div>
                </a>
                <a href="{{ route('regions.index') }}" class="cb-mosaic__tile group">
                    <img src="{{ asset('images/culture/ganvie.jpg') }}" alt="Ganvié sur le lac Nokoué" loading="lazy">
                    <div class="cb-mosaic__caption">
                        <span>Atlantique</span>
                        <strong>Cité de Ganvié</strong>
                    </div>
                </a>
                <a href="{{ route('regions.index') }}" class="cb-mosaic__tile group">
                    <img src="{{ asset('images/culture/ouidah.jpg') }}" alt="Porte du non-retour à Ouidah" loading="lazy">
                    <div class="cb-mosaic__caption">
                        <span>Littoral</span>
                        <strong>Mémoire de Ouidah</strong>
                    </div>
                </a>
                <a href="{{ route('regions.index') }}" class="cb-mosaic__tile cb-mosaic__tile--wide group">
                    <img src="{{ asset('images/culture/pendjari.jpg') }}" alt="Parc national de la Pendjari" loading="lazy">
                    <div class="cb-mosaic__caption">
                        <span>Atacora · Nature &amp; Savanes</span>
                        <strong>Parc national de la Pendjari</strong>
                    </div>
                </a>
            </div>
        </div>
    </section>

    {{-- 6. REPÈRES CULTURELS & LANGUES NATIONALES --}}
    <section class="cb-section cb-section--alt">
        <div class="cb-container">
            <div class="cb-section-head">
                <div>
                    <p class="cb-eyebrow">Sagesse &amp; oralité</p>
                    <h2>Langues, proverbes <em>et repères.</em></h2>
                </div>
                <p class="text-sm text-[var(--cb-muted)] max-w-sm">
                    Plus de 50 langues vivantes portent l’histoire, la poésie et les savoirs du pays.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="rounded-2xl bg-[var(--cb-surface)] border border-[var(--cb-line)] p-7 shadow-[var(--cb-shadow-sm)]">
                    <span class="text-xs font-extrabold uppercase tracking-widest text-[var(--cb-clay)] dark:text-[#E5BA4E]">Fongbé · Sud-Bénin</span>
                    <blockquote class="cb-serif text-2xl leading-snug text-[var(--cb-ink)] my-4">
                        « Alɔ ɖokpó nɔ́n gán xwé á. »
                    </blockquote>
                    <p class="text-sm text-[var(--cb-muted)] leading-relaxed">
                        Une seule main ne peut pas couvrir le toit de la maison — la force d’une communauté naît de l’entraide.
                    </p>
                </div>

                <div class="rounded-2xl bg-[var(--cb-surface)] border border-[var(--cb-line)] p-7 shadow-[var(--cb-shadow-sm)]">
                    <span class="text-xs font-extrabold uppercase tracking-widest text-[var(--cb-clay)] dark:text-[#E5BA4E]">Yorùbá · Plateau &amp; Ouémé</span>
                    <blockquote class="cb-serif text-2xl leading-snug text-[var(--cb-ink)] my-4">
                        « Ọ̀rọ̀ kì í tán lẹ́nu àgbà. »
                    </blockquote>
                    <p class="text-sm text-[var(--cb-muted)] leading-relaxed">
                        La parole sage ne s’épuise jamais dans la bouche des anciens — la mémoire orale reste notre première bibliothèque.
                    </p>
                </div>

                <div class="rounded-2xl bg-[var(--cb-surface)] border border-[var(--cb-line)] p-7 shadow-[var(--cb-shadow-sm)]">
                    <span class="text-xs font-extrabold uppercase tracking-widest text-[var(--cb-clay)] dark:text-[#E5BA4E]">Baatonum · Borgou</span>
                    <blockquote class="cb-serif text-2xl leading-snug text-[var(--cb-ink)] my-4">
                        « Gàbà gèé n’yɛ̀ tɔ́nɔ́. »
                    </blockquote>
                    <p class="text-sm text-[var(--cb-muted)] leading-relaxed">
                        Celui qui écoute la rivière connaît la saison des pluies — observer la nature guide chaque geste du quotidien.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- 7. TERRITOIRES DU BÉNIN --}}
    <section class="cb-territories-band">
        <div class="cb-container relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
                <div class="lg:col-span-5 space-y-6">
                    <p class="cb-eyebrow">Mosaïque de cultures</p>
                    <h2 class="cb-serif text-4xl sm:text-5xl text-[var(--cb-ink)] leading-tight">
                        Chaque territoire<br>a son <em class="italic text-[var(--cb-forest)] dark:text-[#E5BA4E]">histoire.</em>
                    </h2>
                    <p class="text-base leading-relaxed text-[var(--cb-muted)] max-w-md">
                        Partez à la rencontre des voix, des langues et des traditions qui composent la richesse du Bénin, du nord au littoral.
                    </p>
                    <div class="pt-2">
                        <a href="{{ route('regions.index') }}" class="cb-btn cb-btn--primary">
                            Explorer tous les territoires <i class="fas fa-arrow-right text-xs" aria-hidden="true"></i>
                        </a>
                    </div>
                    <div class="flex items-center gap-4 pt-6 border-t border-[var(--cb-line)]">
                        <span class="cb-serif text-5xl text-[var(--cb-clay)] dark:text-[#E5BA4E] leading-none">{{ $statRegions }}</span>
                        <span class="text-xs uppercase tracking-widest text-[var(--cb-muted)] leading-snug">territoires<br>documentés</span>
                    </div>
                </div>

                <div class="lg:col-span-7">
                    @foreach($displayRegions as $index => $region)
                        <a href="{{ $region->url }}" class="cb-territory-row">
                            <span class="cb-territory-row__num">{{ sprintf('%02d', $index + 1) }}</span>
                            <span class="cb-territory-row__name">{{ $region->nom }}</span>
                            <span class="cb-territory-row__count">{{ $region->count }} récits</span>
                            <i class="fas fa-arrow-right text-xs opacity-60" aria-hidden="true"></i>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- 8. INVITATION COMMUNAUTÉ --}}
    <section class="cb-section cb-section--alt">
        <div class="cb-container">
            <div class="grid grid-cols-1 lg:grid-cols-12 rounded-3xl overflow-hidden bg-[var(--cb-surface)] border border-[var(--cb-line)] shadow-[var(--cb-shadow-md)]">
                <div class="lg:col-span-5 min-h-[260px] relative">
                    <img src="{{ asset('images/culture-beninoise.jpg') }}" alt="Transmission culturelle au Bénin" class="w-full h-full object-cover" loading="lazy">
                </div>
                <div class="lg:col-span-7 p-8 sm:p-14 flex flex-col justify-center space-y-5">
                    <p class="cb-eyebrow">La transmission continue</p>
                    <h2 class="cb-serif text-3xl sm:text-5xl leading-tight">
                        La culture se partage.<br>
                        <em class="italic text-[var(--cb-forest)] dark:text-[#E5BA4E]">Votre voix compte.</em>
                    </h2>
                    <p class="text-base text-[var(--cb-muted)] leading-relaxed max-w-xl">
                        Rejoignez une communauté de lecteurs curieux, de chercheurs, de conteurs et de passeurs de mémoire à travers tout le Bénin.
                    </p>
                    <div class="flex flex-wrap items-center gap-4 pt-2">
                        <a href="{{ route('register') }}" class="cb-btn cb-btn--lg cb-btn--gold">
                            Rejoindre la communauté <i class="fas fa-arrow-right text-xs" aria-hidden="true"></i>
                        </a>
                        <a href="{{ route('auteurs.index') }}" class="cb-btn cb-btn--lg cb-btn--ghost">
                            Rencontrer les auteurs
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
