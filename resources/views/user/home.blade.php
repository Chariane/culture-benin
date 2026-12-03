@extends('layouts.app')

@section('title', 'Danxomè — Patrimoine vivant, récits et cultures du Bénin')

@section('content')
<div class="culture-home">
    @php
        // Les cartes, régions et statistiques sont alimentées par les enregistrements publiés.
        $realRecent = $recentContents->map(function ($item) {
            $img = $item->medias->first(fn ($m) => $m->category === 'image');

            return (object) [
                'titre' => $item->titre,
                'id' => $item->id_contenu,
                'type_nom' => $item->type->nom_contenu ?? 'Format non renseigné',
                'region_nom' => $item->region->nom_region ?? 'Territoire non renseigné',
                'date_str' => $item->date_creation ? $item->date_creation->format('d M Y') : '',
                'vues' => $item->views_count ?? 0,
                'auteur_nom' => trim(($item->auteur->prenom ?? '') . ' ' . ($item->auteur->nom ?? '')) ?: 'Auteur non renseigné',
                'image' => $img?->url ?? asset('images/culture-beninoise.jpg'),
                'excerpt' => Str::limit(strip_tags($item->texte), 175),
                'url' => route('contenus.show', $item),
                'premium' => (bool) ($item->premium ?? false),
            ];
        });

        $lead = $featuredContent ? (object) [
            'id' => $featuredContent->id_contenu,
            'titre' => $featuredContent->titre,
            'type_nom' => $featuredContent->type->nom_contenu ?? 'Format non renseigné',
            'region_nom' => $featuredContent->region->nom_region ?? 'Territoire non renseigné',
            'date_str' => $featuredContent->date_creation ? $featuredContent->date_creation->format('d M Y') : '',
            'vues' => $featuredContent->views_count ?? 0,
            'auteur_nom' => trim(($featuredContent->auteur->prenom ?? '') . ' ' . ($featuredContent->auteur->nom ?? '')) ?: 'Auteur non renseigné',
            'image' => $featuredContent->medias->first(fn ($media) => $media->category === 'image')?->url ?? asset('images/culture-beninoise.jpg'),
            'excerpt' => Str::limit(strip_tags($featuredContent->texte), 175),
            'url' => route('contenus.show', $featuredContent),
            'premium' => (bool) ($featuredContent->premium ?? false),
        ] : null;
        $feedContents = $realRecent
            ->reject(fn ($item) => $item->id === ($lead->id ?? null))
            ->take(3);

        $displayPopular = ($contenusPopulaires ?? collect())->map(function ($item) {
            $img = $item->medias->first(fn ($m) => $m->category === 'image');

            return (object) [
                'titre' => $item->titre,
                'type_nom' => $item->type->nom_contenu ?? 'Format non renseigné',
                'vues' => $item->views_count ?? 0,
                'auteur_nom' => trim(($item->auteur->prenom ?? '') . ' ' . ($item->auteur->nom ?? '')) ?: 'Auteur non renseigné',
                'image' => $img?->url ?? asset('images/culture-beninoise.jpg'),
                'excerpt' => Str::limit(strip_tags($item->texte), 100),
                'url' => route('contenus.show', $item),
                'premium' => (bool) ($item->premium ?? false),
            ];
        });

        $displayRegions = ($popularRegions ?? collect())->map(fn ($region) => (object) [
            'nom' => $region->nom_region,
            'count' => $region->contenus_count ?? 0,
            'url' => route('regions.show', $region),
        ]);
        $homeVisuals = $realRecent->take(4);

        $statContenus = (int) ($stats['contenus'] ?? 0);
        $statRegions = (int) ($stats['regions'] ?? 0);
        $statAuteurs = (int) ($stats['auteurs'] ?? 0);
    @endphp

    {{-- 1. COUVERTURE ÉDITORIALE PLEIN ÉCRAN --}}
    <section class="cb-cover">
        @php $posterUrl = $lead?->image ?? asset('images/culture-beninoise.jpg'); @endphp
        @if($heroVideo)
            @php
                $posterMedia = $heroVideo->contenu->medias->first(fn ($media) => $media->category === 'image');
                $posterUrl = $posterMedia?->url ?? $lead?->image ?? asset('images/culture-beninoise.jpg');
            @endphp
            @if($heroVideo->youtube_embed_url)
                @php
                    $youtubePlayerParams = http_build_query([
                        'autoplay' => 1,
                        'mute' => 1,
                        'controls' => 0,
                        'disablekb' => 1,
                        'fs' => 0,
                        'iv_load_policy' => 3,
                        'playsinline' => 1,
                        'rel' => 0,
                        'enablejsapi' => 1,
                        'origin' => request()->getSchemeAndHttpHost(),
                        'autohide' => 1,
                        'showinfo' => 0,
                    ]);
                @endphp
                <iframe id="home-cover-youtube" class="cb-cover__video" src="{{ $heroVideo->youtube_embed_url }}?{{ $youtubePlayerParams }}" title="{{ $heroVideo->description ?? 'Vidéo du patrimoine béninois' }}" loading="eager" referrerpolicy="strict-origin-when-cross-origin" allow="autoplay; encrypted-media" aria-hidden="true" tabindex="-1"></iframe>
            @else
                <video class="cb-cover__video" autoplay muted loop playsinline preload="metadata" poster="{{ $posterUrl }}" aria-hidden="true" tabindex="-1">
                    <source src="{{ $heroVideo->url }}">
                </video>
            @endif
        @endif
        <div class="cb-cover__poster" style="background-image: url('{{ $posterUrl }}')" aria-hidden="true"></div>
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

                    <div class="cb-cover__actions flex flex-wrap items-center gap-4 mt-8">
                        <a href="{{ route('contenus.index') }}" class="cb-btn cb-btn--lg cb-btn--gold">
                            Lire le journal <i class="fas fa-arrow-right text-xs" aria-hidden="true"></i>
                        </a>
                        <a href="{{ route('regions.index') }}" class="cb-btn cb-btn--lg cb-btn--outline-light">
                            Explorer les territoires
                        </a>
                    </div>

                    <div class="cb-cover__stats flex flex-wrap items-center gap-7 sm:gap-10 mt-10 pt-7 border-t border-white/15">
                        <div>
                            <div class="cb-serif text-3xl sm:text-4xl text-[#E5BA4E] leading-none tabular-nums">{{ $statContenus }}</div>
                            <div class="text-[11px] uppercase tracking-[0.14em] text-white/70 mt-1.5">Publications</div>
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

                    {{-- Accès rapides vers les territoires renseignés en base --}}
                    <div class="grid grid-cols-2 gap-3 mt-3">
                        @foreach($displayRegions->take(2) as $region)
                            <a href="{{ $region->url }}" class="flex items-center justify-between px-4 py-2.5 rounded-2xl bg-white/10 hover:bg-white/15 border border-white/15 backdrop-blur-md text-xs font-semibold text-white transition">
                                <span>{{ $region->nom }}</span>
                                <i class="fas fa-arrow-right text-[10px] text-[#E5BA4E]" aria-hidden="true"></i>
                            </a>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </div>
    </section>

    {{-- 3. INDEX DES FORMATS --}}
    <section class="cb-index-bar" aria-label="Formats disponibles">
        <div class="cb-container">
            <div class="cb-index-bar__viewport">
                <div class="cb-index-bar__track">
                    <div class="cb-index-bar__group" role="list">
                        <span class="cb-pill cb-pill--active" role="listitem">
                            <i class="fas fa-compass text-[11px]" aria-hidden="true"></i> Tout le journal
                        </span>
                        @forelse($typesContenus as $type)
                            <span class="cb-pill" role="listitem">{{ $type->nom_contenu }}</span>
                        @empty
                            <span class="cb-pill" role="listitem">Aucun format renseigné</span>
                        @endforelse
                        <span class="cb-pill" role="listitem">
                            <i class="fas fa-map-marker-alt text-[11px]" aria-hidden="true"></i> Par territoire
                        </span>
                    </div>
                    <div class="cb-index-bar__group" role="list" aria-hidden="true">
                        <span class="cb-pill cb-pill--active" role="listitem">
                            <i class="fas fa-compass text-[11px]" aria-hidden="true"></i> Tout le journal
                        </span>
                        @forelse($typesContenus as $type)
                            <span class="cb-pill" role="listitem">{{ $type->nom_contenu }}</span>
                        @empty
                            <span class="cb-pill" role="listitem">Aucun format renseigné</span>
                        @endforelse
                        <span class="cb-pill" role="listitem">
                            <i class="fas fa-map-marker-alt text-[11px]" aria-hidden="true"></i> Par territoire
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 5. À LA UNE & LE FIL DU PAYS (GRILLE ASYMÉTRIQUE 7 / 5) --}}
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
                @if($lead)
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
                @else
                    <p class="lg:col-span-7 text-sm text-[var(--cb-muted)]">Aucun récit n’est encore publié.</p>
                @endif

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

    {{-- 6. LES PLUS LUS (NUMÉROTÉS 01, 02, 03) --}}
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

            @if($displayPopular->isNotEmpty())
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
            @else
                <p class="text-sm text-[var(--cb-muted)]">Les récits les plus lus apparaîtront après les premières lectures.</p>
            @endif
        </div>
    </section>

    {{-- 7. MOSAÏQUE ARCHITECTURALE DU PATRIMOINE --}}
    <section class="cb-section">
        <div class="cb-container">
            <div class="cb-section-head">
                <div>
                    <p class="cb-eyebrow">Visages du Bénin</p>
                    <h2>Un patrimoine <em>pluriel et vivant.</em></h2>
                </div>
                <p class="text-sm text-[var(--cb-muted)] max-w-sm">
                    Parcourez les publications et les territoires renseignés par leurs contributeurs.
                </p>
            </div>

            <div class="cb-mosaic">
                @foreach($homeVisuals as $index => $visual)
                    <a href="{{ $visual->url }}" class="cb-mosaic__tile {{ $index === 0 ? 'cb-mosaic__tile--tall' : ($index === 3 ? 'cb-mosaic__tile--wide' : '') }} group">
                        <img src="{{ $visual->image }}" alt="{{ $visual->titre }}" loading="lazy">
                        <div class="cb-mosaic__caption">
                            <span>{{ $visual->region_nom }} · {{ $visual->type_nom }}</span>
                            <strong>{{ $visual->titre }}</strong>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 8. REPÈRES CULTURELS & LANGUES NATIONALES --}}
    <section class="cb-section cb-section--alt">
        <div class="cb-container">
            <div class="cb-section-head">
                <div>
                    <p class="cb-eyebrow">Sagesse &amp; oralité</p>
                    <h2>Langues, proverbes <em>et repères.</em></h2>
                </div>
                <p class="text-sm text-[var(--cb-muted)] max-w-sm">
                    Les langues vivantes portent l’histoire, la poésie et les savoirs du pays.
                </p>
            </div>

            @if($proverbes->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach($proverbes as $proverbe)
                        <article class="rounded-2xl bg-[var(--cb-surface)] border border-[var(--cb-line)] p-7 shadow-[var(--cb-shadow-sm)]">
                            <span class="text-xs font-extrabold uppercase tracking-widest text-[var(--cb-clay)] dark:text-[#E5BA4E]">
                                {{ $proverbe->langue->nom_langue }}
                                @if($proverbe->region)
                                    · {{ $proverbe->region->nom_region }}
                                @endif
                            </span>
                            <blockquote class="cb-serif text-2xl leading-snug text-[var(--cb-ink)] my-4">
                                « {{ $proverbe->texte }} »
                            </blockquote>
                            <p class="text-sm text-[var(--cb-muted)] leading-relaxed">
                                {{ $proverbe->traduction }}
                                @if($proverbe->explication)
                                    — {{ $proverbe->explication }}
                                @endif
                            </p>
                        </article>
                    @endforeach
                </div>
            @else
                <p class="text-sm text-[var(--cb-muted)]">Les proverbes publiés apparaîtront ici.</p>
            @endif
        </div>
    </section>

    {{-- 9. TERRITOIRES DU BÉNIN --}}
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
                        <span class="text-xs uppercase tracking-widest text-[var(--cb-muted)] leading-snug">territoires<br>répertoriés</span>
                    </div>
                </div>

            <div class="lg:col-span-7">
                @if($displayRegions->isNotEmpty())
                    @foreach($displayRegions as $index => $region)
                        <a href="{{ $region->url }}" class="cb-territory-row">
                            <span class="cb-territory-row__num">{{ sprintf('%02d', $index + 1) }}</span>
                            <span class="cb-territory-row__name">{{ $region->nom }}</span>
                            <span class="cb-territory-row__count">{{ $region->count }} récits</span>
                            <i class="fas fa-arrow-right text-xs opacity-60" aria-hidden="true"></i>
                        </a>
                    @endforeach
                @else
                    <p class="text-sm text-[var(--cb-muted)]">Les territoires apparaîtront ici dès qu’ils seront renseignés.</p>
                @endif
                </div>
            </div>
        </div>
    </section>

    {{-- 10. LE NOM ET LA RAISON D’ÊTRE DE LA MAISON ÉDITORIALE --}}
    <section class="cb-origin-section" aria-labelledby="cb-origin-title">
        <div class="cb-container">
            <div class="cb-origin-card">
                <div class="cb-origin-story motion-reveal">
                    <p class="cb-eyebrow">Le nom · La mémoire · La transmission</p>
                    <h2 id="cb-origin-title" class="cb-serif">Un nom qui<br><em>porte une mémoire.</em></h2>
                    <p class="cb-origin-lead">
                        <strong>Danxomè</strong> est le nom d’un ancien royaume du sud du Bénin, dont Abomey garde une mémoire vivante.
                        Selon une tradition orale souvent rapportée, il viendrait de l’expression fon « Dan xomè », traduite par « dans le ventre de Dan »,
                        et ferait référence à l’histoire de Dan et à la construction d’un palais. Les récits et leurs interprétations varient : cette origine est présentée comme une mémoire transmise, non comme une explication unique.
                    </p>
                    <p class="cb-origin-copy">
                        Nous avons choisi ce nom comme un repère et une invitation : écouter les voix du pays, recueillir les récits avec soin,
                        et transmettre un patrimoine pluriel qui continue de se vivre et de se transformer.
                    </p>
                    <a href="{{ route('regions.index') }}" class="cb-origin-link">
                        Explorer les territoires <i class="fas fa-arrow-right" aria-hidden="true"></i>
                    </a>
                </div>

                <aside class="cb-origin-aside motion-reveal" aria-label="La mission de Danxomè">
                    <span class="cb-origin-aside__mark" aria-hidden="true"><i class="fas fa-landmark"></i></span>
                    <p class="cb-origin-aside__eyebrow">Notre raison d’être</p>
                    <h3 class="cb-serif">Faire place aux cultures vivantes du Bénin.</h3>
                    <p>Une maison numérique pour documenter, découvrir et partager les patrimoines, les langues, les arts et les voix d’aujourd’hui.</p>
                    <ul class="cb-origin-values">
                        <li class="motion-reveal"><span>01</span><div><strong>Écouter</strong><small>Les personnes et les communautés qui portent les savoirs.</small></div></li>
                        <li class="motion-reveal"><span>02</span><div><strong>Situer</strong><small>Les récits dans leurs territoires, leurs langues et leurs contextes.</small></div></li>
                        <li class="motion-reveal"><span>03</span><div><strong>Transmettre</strong><small>Des mémoires plurielles aux générations présentes et futures.</small></div></li>
                    </ul>
                </aside>
            </div>
        </div>
    </section>

    {{-- 11. INVITATION COMMUNAUTÉ --}}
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

@if($heroVideo && $heroVideo->youtube_embed_url)
@push('scripts')
<script>
(() => {
    const iframe = document.getElementById('home-cover-youtube');
    const cover = document.querySelector('.cb-cover');

    const fitBackgroundPlayer = () => {
        if (!iframe || !cover) return;

        const { width, height } = cover.getBoundingClientRect();
        const scale = Math.max(width / 16, height / 9);
        iframe.style.width = `${16 * scale}px`;
        iframe.style.height = `${9 * scale}px`;
    };

    if (iframe && cover) {
        fitBackgroundPlayer();
        new ResizeObserver(fitBackgroundPlayer).observe(cover);
        window.addEventListener('resize', fitBackgroundPlayer, { passive: true });
    }

    const startBackgroundPlayer = () => {
        if (!iframe || !window.YT?.Player) return;

        new window.YT.Player(iframe, {
            events: {
                onReady: event => {
                    event.target.mute();
                    event.target.playVideo();
                },
                onStateChange: event => {
                    if (event.data === window.YT.PlayerState.ENDED) {
                        event.target.seekTo(0);
                        event.target.playVideo();
                    }
                }
            }
        });
    };

    if (window.YT?.Player) {
        startBackgroundPlayer();
    } else {
        window.onYouTubeIframeAPIReady = startBackgroundPlayer;
        const apiScript = document.createElement('script');
        apiScript.src = 'https://www.youtube.com/iframe_api';
        apiScript.async = true;
        document.head.append(apiScript);
    }
})();
</script>
@endpush
@endif
