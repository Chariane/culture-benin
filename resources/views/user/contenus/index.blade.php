@extends('layouts.app')

@section('title', isset($currentType) ? $currentType->nom_contenu . ' — Journal Danxomè' : 'Actualités & récits — Danxomè')

@section('content')
{{-- Hero Éditorial --}}
<section class="cb-page-hero">
    <img src="{{ asset('images/culture/ouidah.jpg') }}" alt="" class="cb-page-hero__bg" aria-hidden="true">
    <div class="cb-page-hero__scrim" aria-hidden="true"></div>
    <div class="cb-container">
        <nav class="flex items-center gap-2 text-xs font-medium text-white/75 mb-6" aria-label="Fil d’Ariane">
            <a href="{{ route('home') }}" class="hover:text-[#E5BA4E] transition">Accueil</a>
            <span aria-hidden="true">/</span>
            @isset($currentType)
                <a href="{{ route('contenus.index') }}" class="hover:text-[#E5BA4E] transition">Le journal</a>
                <span aria-hidden="true">/</span>
                <span class="text-white font-semibold">{{ $currentType->nom_contenu }}</span>
            @else
                <span class="text-white font-semibold">Actualités &amp; récits</span>
            @endisset
        </nav>

        <p class="cb-eyebrow cb-eyebrow--light">Le Bénin raconté au présent</p>
        <h1>
            @isset($currentType)
                Les voix du Bénin <em>en {{ strtolower($currentType->nom_contenu) }}</em>
            @else
                Histoires, actualités<br><em>et vies du Bénin.</em>
            @endisset
        </h1>
        <p class="cb-page-hero__desc">
            @isset($currentType)
                Des {{ strtolower($currentType->nom_contenu) }}s pour écouter les territoires, comprendre les réalités et transmettre les mémoires.
            @else
                Parcourez les récits, les reportages et les archives qui donnent à voir le Bénin tel qu’il se vit et se transmet.
            @endisset
        </p>
    </div>
</section>

{{-- Corps principal --}}
<section class="py-12 sm:py-16">
    <div class="cb-container space-y-10">
        {{-- Mobile Filter Toggle --}}
        <div class="lg:hidden">
            <button id="filter-toggle" type="button" class="w-full flex items-center justify-between px-5 py-3.5 rounded-xl bg-[var(--cb-forest)] text-white font-semibold text-sm shadow-sm">
                <span><i class="fas fa-sliders-h mr-2"></i> Filtres &amp; recherche</span>
                <i class="fas fa-chevron-down text-xs"></i>
            </button>
        </div>

        {{-- Barre de filtres éditoriale --}}
        <div id="filters-panel" class="hidden lg:block rounded-2xl bg-[var(--cb-surface)] border border-[var(--cb-line)] p-6 shadow-[var(--cb-shadow-sm)] space-y-5">
            <div class="flex flex-wrap items-center justify-between gap-4 pb-4 border-b border-[var(--cb-line)]">
                <h2 class="text-sm font-bold uppercase tracking-wider text-[var(--cb-ink)] flex items-center gap-2">
                    <i class="fas fa-filter text-[var(--cb-forest)] dark:text-[#D4A338]"></i>
                    Affiner la lecture
                </h2>
                <button type="button" onclick="resetFilters()" class="text-xs font-semibold text-[var(--cb-clay)] hover:underline flex items-center gap-1.5">
                    <i class="fas fa-rotate-left"></i> Réinitialiser les filtres
                </button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
                {{-- Recherche --}}
                <div class="md:col-span-4 space-y-1.5">
                    <label for="search" class="block text-xs font-bold uppercase tracking-wider text-[var(--cb-muted)]">Recherche</label>
                    <div class="relative">
                        <input type="text"
                               id="search"
                               name="search"
                               placeholder="Titre, mot-clé, sujet..."
                               value="{{ request('search') }}"
                               class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-[var(--cb-line-strong)] bg-[var(--cb-paper)] text-sm focus:border-[var(--cb-forest)] focus:outline-none">
                        <i class="fas fa-search absolute left-3.5 top-1/2 -translate-y-1/2 text-xs text-[var(--cb-muted)]"></i>
                    </div>
                </div>

                {{-- Région --}}
                <div class="md:col-span-3 space-y-1.5">
                    <label for="region" class="block text-xs font-bold uppercase tracking-wider text-[var(--cb-muted)]">Territoire</label>
                    <select id="region"
                            name="region"
                            onchange="applyFilters()"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-[var(--cb-line-strong)] bg-[var(--cb-paper)] text-sm focus:border-[var(--cb-forest)] focus:outline-none">
                        <option value="">Toutes les régions</option>
                        @foreach($regions as $region)
                            <option value="{{ $region->id_region }}" {{ request('region') == $region->id_region ? 'selected' : '' }}>
                                {{ $region->nom_region }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Accès --}}
                <div class="md:col-span-2 space-y-1.5">
                    <span class="block text-xs font-bold uppercase tracking-wider text-[var(--cb-muted)]">Accès</span>
                    <div class="grid grid-cols-2 gap-2">
                        <label class="flex items-center justify-center gap-1.5 py-2.5 px-2 rounded-xl border text-xs font-semibold cursor-pointer transition {{ request('premium') === '0' ? 'border-[var(--cb-forest)] bg-[var(--cb-forest)] text-white' : 'border-[var(--cb-line-strong)] bg-[var(--cb-paper)] text-[var(--cb-ink-soft)]' }}">
                            <input type="radio" name="premium" value="0" {{ request('premium') === '0' ? 'checked' : '' }} onchange="applyFilters()" class="hidden">
                            <i class="fas fa-unlock text-[11px]"></i> Gratuit
                        </label>
                        <label class="flex items-center justify-center gap-1.5 py-2.5 px-2 rounded-xl border text-xs font-semibold cursor-pointer transition {{ request('premium') === '1' ? 'border-[#D4A338] bg-[#D4A338] text-[#141E18]' : 'border-[var(--cb-line-strong)] bg-[var(--cb-paper)] text-[var(--cb-ink-soft)]' }}">
                            <input type="radio" name="premium" value="1" {{ request('premium') === '1' ? 'checked' : '' }} onchange="applyFilters()" class="hidden">
                            <i class="fas fa-crown text-[11px]"></i> Premium
                        </label>
                    </div>
                </div>

                {{-- Tri --}}
                <div class="md:col-span-2 space-y-1.5">
                    <label for="sort" class="block text-xs font-bold uppercase tracking-wider text-[var(--cb-muted)]">Trier par</label>
                    <select id="sort"
                            name="sort"
                            onchange="applyFilters()"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-[var(--cb-line-strong)] bg-[var(--cb-paper)] text-sm focus:border-[var(--cb-forest)] focus:outline-none">
                        <option value="date_creation" {{ request('sort') == 'date_creation' ? 'selected' : '' }}>Plus récent</option>
                        <option value="titre" {{ request('sort') == 'titre' ? 'selected' : '' }}>Titre A–Z</option>
                        <option value="popularite" {{ request('sort') == 'popularite' ? 'selected' : '' }}>Plus populaire</option>
                    </select>
                </div>

                {{-- Bouton Appliquer --}}
                <div class="md:col-span-1">
                    <button type="button" onclick="applyFilters()" class="w-full py-2.5 px-4 rounded-xl bg-[var(--cb-forest)] hover:bg-[var(--cb-forest-light)] text-white text-sm font-bold transition" title="Appliquer">
                        <i class="fas fa-check"></i>
                    </button>
                </div>
            </div>

            {{-- Formats (Types) --}}
            <div class="flex flex-wrap items-center gap-2 pt-2">
                <span class="text-xs font-bold uppercase tracking-wider text-[var(--cb-muted)] mr-2">Formats :</span>
                @foreach($types as $type)
                    <label class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full border text-xs font-semibold cursor-pointer transition {{ request('type') == $type->id_type_contenu ? 'border-[var(--cb-forest)] bg-[var(--cb-forest)] text-white' : 'border-[var(--cb-line-strong)] bg-[var(--cb-paper)] text-[var(--cb-ink-soft)] hover:border-[var(--cb-forest)]' }}">
                        <input type="radio" name="type" value="{{ $type->id_type_contenu }}" {{ request('type') == $type->id_type_contenu ? 'checked' : '' }} onchange="applyFilters()" class="hidden">
                        <i class="{{ getTypeIcon($type->nom_contenu) }} text-[11px]"></i>
                        <span>{{ $type->nom_contenu }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        {{-- En-tête résultats --}}
        <div class="flex flex-wrap items-center justify-between gap-4 pb-4 border-b border-[var(--cb-line)]">
            <div>
                <h2 class="cb-serif text-3xl font-semibold text-[var(--cb-ink)]">
                    @isset($currentType)
                        {{ $currentType->nom_contenu }}s culturels
                    @else
                        Toutes les publications
                    @endisset
                </h2>
                <p class="text-sm text-[var(--cb-muted)] mt-1">
                    {{ $contenus->total() }} résultat{{ $contenus->total() > 1 ? 's' : '' }}
                    @if(request()->hasAny(['search', 'type', 'region', 'langue', 'premium']))
                        · <button type="button" onclick="resetFilters()" class="text-[var(--cb-clay)] font-semibold hover:underline">Effacer les filtres</button>
                    @endif
                </p>
            </div>

            <div class="flex items-center gap-2">
                <button id="grid-view" type="button" class="cb-icon-btn !bg-[var(--cb-forest)] !text-white !border-[var(--cb-forest)]" title="Vue grille" aria-label="Vue grille">
                    <i class="fas fa-th-large text-xs"></i>
                </button>
                <button id="list-view" type="button" class="cb-icon-btn" title="Vue liste" aria-label="Vue liste">
                    <i class="fas fa-list text-xs"></i>
                </button>
            </div>
        </div>

        {{-- Contenus --}}
        <div id="content-container">
            @if($contenus->count() > 0)
                {{-- Vue Grille --}}
                <div id="grid-view-content" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
                    @foreach($contenus as $content)
                        @php
                            $firstImage = $content->medias->first(fn ($m) => strtolower($m->typeMedia->nom_media ?? '') === 'image') ?? $content->medias->first();
                        @endphp
                        <article class="cb-card">
                            <a href="{{ route('contenus.show', $content) }}" class="cb-card__media block">
                                @if($firstImage)
                                    <img src="{{ Storage::url($firstImage->chemin) }}" alt="{{ $content->titre }}" loading="lazy">
                                @else
                                    <img src="{{ asset('images/connexion-culture-beninoise.jpg') }}" alt="{{ $content->titre }}" loading="lazy">
                                @endif
                                <span class="cb-card__tag">
                                    <i class="{{ getTypeIcon($content->type->nom_contenu ?? 'Article') }} mr-1"></i>
                                    {{ $content->type->nom_contenu ?? 'Article' }}
                                </span>
                                @if($content->premium)
                                    <span class="cb-card__premium"><i class="fas fa-crown mr-1"></i>Premium</span>
                                @endif
                            </a>

                            <div class="cb-card__body">
                                <div class="cb-card__meta">
                                    <span>{{ $content->region->nom_region ?? 'Bénin' }} · {{ $content->date_creation->format('d M Y') }}</span>
                                    <span><i class="far fa-eye mr-1"></i>{{ $content->nombre_vues ?? 0 }}</span>
                                </div>

                                <h3 class="cb-card__title">
                                    <a href="{{ route('contenus.show', $content) }}">{{ $content->titre }}</a>
                                </h3>

                                <p class="cb-card__excerpt">{{ Str::limit(strip_tags($content->texte), 108) }}</p>

                                <div class="cb-card__footer">
                                    <div class="flex items-center gap-2.5 min-w-0">
                                        @if($content->auteur->photo)
                                            <img src="{{ Storage::url($content->auteur->photo) }}" alt="{{ $content->auteur->prenom }}" class="w-7 h-7 rounded-full object-cover">
                                        @else
                                            <div class="w-7 h-7 rounded-full bg-[var(--cb-forest)] text-white flex items-center justify-center text-xs font-bold shrink-0">
                                                {{ strtoupper(substr($content->auteur->prenom, 0, 1)) }}
                                            </div>
                                        @endif
                                        <span class="text-xs font-semibold truncate">{{ $content->auteur->prenom }} {{ $content->auteur->nom }}</span>
                                    </div>

                                    <div class="flex items-center gap-2 shrink-0">
                                        @auth
                                            <button type="button" onclick="toggleFavorite({{ $content->id_contenu }}, this)" class="p-1.5 {{ $content->is_favorite ? 'text-[#B24B35]' : 'text-[var(--cb-muted)] hover:text-[#B24B35]' }} transition" title="{{ $content->is_favorite ? 'Retirer des favoris' : 'Ajouter aux favoris' }}">
                                                <i class="{{ $content->is_favorite ? 'fas' : 'far' }} fa-heart"></i>
                                            </button>
                                        @else
                                            <a href="{{ route('login') }}?redirect={{ urlencode(route('contenus.index')) }}" class="p-1.5 text-[var(--cb-muted)] hover:text-[#B24B35] transition" title="Se connecter pour ajouter aux favoris">
                                                <i class="far fa-heart"></i>
                                            </a>
                                        @endauth

                                        <a href="{{ route('contenus.show', $content) }}" class="cb-read-link">
                                            Lire <i class="fas fa-arrow-right text-[11px]"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                {{-- Vue Liste --}}
                <div id="list-view-content" class="hidden space-y-5">
                    @foreach($contenus as $content)
                        @php
                            $firstImage = $content->medias->first(fn ($m) => strtolower($m->typeMedia->nom_media ?? '') === 'image') ?? $content->medias->first();
                        @endphp
                        <article class="flex flex-col sm:flex-row gap-6 p-5 rounded-2xl bg-[var(--cb-surface)] border border-[var(--cb-line)] shadow-[var(--cb-shadow-sm)] hover:shadow-[var(--cb-shadow-md)] transition">
                            <a href="{{ route('contenus.show', $content) }}" class="sm:w-56 aspect-[16/10] sm:aspect-[4/3] rounded-xl overflow-hidden shrink-0 bg-[var(--cb-surface-alt)]">
                                @if($firstImage)
                                    <img src="{{ Storage::url($firstImage->chemin) }}" alt="{{ $content->titre }}" class="w-full h-full object-cover" loading="lazy">
                                @else
                                    <img src="{{ asset('images/connexion-culture-beninoise.jpg') }}" alt="{{ $content->titre }}" class="w-full h-full object-cover" loading="lazy">
                                @endif
                            </a>
                            <div class="flex-1 flex flex-col justify-between min-w-0">
                                <div>
                                    <div class="flex flex-wrap items-center gap-2 mb-2">
                                        <span class="px-2.5 py-0.5 rounded-full bg-[var(--cb-surface-alt)] text-xs font-bold text-[var(--cb-forest)] dark:text-[#D4A338]">
                                            {{ $content->type->nom_contenu ?? 'Article' }}
                                        </span>
                                        @if($content->premium)
                                            <span class="px-2.5 py-0.5 rounded-full bg-[#D4A338] text-[#141E18] text-xs font-bold">
                                                <i class="fas fa-crown mr-1"></i>Premium
                                            </span>
                                        @endif
                                        <span class="text-xs text-[var(--cb-muted)]">
                                            {{ $content->region->nom_region ?? 'Bénin' }} · {{ $content->date_creation->format('d M Y') }}
                                        </span>
                                    </div>
                                    <h3 class="cb-serif text-2xl font-semibold text-[var(--cb-ink)] mb-2">
                                        <a href="{{ route('contenus.show', $content) }}" class="hover:text-[var(--cb-forest)] dark:hover:text-[#D4A338]">{{ $content->titre }}</a>
                                    </h3>
                                    <p class="text-sm text-[var(--cb-muted)] line-clamp-2">{{ Str::limit(strip_tags($content->texte), 170) }}</p>
                                </div>
                                <div class="flex items-center justify-between pt-4 mt-4 border-t border-[var(--cb-line)]">
                                    <span class="text-xs font-semibold text-[var(--cb-muted)]">
                                        Par {{ $content->auteur->prenom }} {{ $content->auteur->nom }} · {{ $content->nombre_vues ?? 0 }} lectures
                                    </span>
                                    <a href="{{ route('contenus.show', $content) }}" class="cb-read-link">
                                        Lire l’histoire <i class="fas fa-arrow-right text-xs"></i>
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                {{-- Pagination --}}
                @if($contenus->hasPages())
                    <div class="pt-6">
                        {{ $contenus->withQueryString()->links('vendor.pagination.custom') }}
                    </div>
                @endif
            @else
                @if(!request()->hasAny(['search', 'type', 'region', 'langue', 'premium']))
                    @php
                        $staticJournal = collect([
                            (object)['slug' => 'palais-royaux-abomey', 'titre' => 'Les Palais royaux d’Abomey : mémoire sculptée du Danxomè', 'type' => 'Patrimoine', 'region' => 'Zou · Abomey', 'date' => '24 Nov 2026', 'vues' => 1840, 'auteur' => 'Sènakpon Houngbédji', 'image' => asset('images/culture/abomey.jpg'), 'excerpt' => 'Bas-reliefs en terre polychrome, trônes sculptés et récits dynastiques au cœur de l’ancienne capitale royale.'],
                            (object)['slug' => 'ganvie-architecture-lacustre', 'titre' => 'Ganvié sur le lac Nokoué : l’architecture lacustre des Tofinu', 'type' => 'Reportage', 'region' => 'Atlantique · Ganvié', 'date' => '21 Nov 2026', 'vues' => 1420, 'auteur' => 'Mahugnon Dossou', 'image' => asset('images/culture/ganvie.jpg'), 'excerpt' => 'Comment tout un peuple a inventé sur pilotis une cité flottante rythmée par les pirogues et les marchés sur l’eau.'],
                            (object)['slug' => 'ouidah-cite-spirituelle', 'premium' => true, 'titre' => 'Ouidah, cité spirituelle : de la Route des Esclaves au Vodoun', 'type' => 'Histoire', 'region' => 'Littoral · Ouidah', 'date' => '18 Nov 2026', 'vues' => 2190, 'auteur' => 'Afiavi Glèlè', 'image' => asset('images/culture/ouidah.jpg'), 'excerpt' => 'Entre recueillement historique face à l’Atlantique et ferveur des couvents, Ouidah demeure le carrefour spirituel du Bénin.'],
                            (object)['slug' => 'tata-somba-atacora', 'premium' => false, 'titre' => 'Les Tata Somba de l’Atacora : forteresses de terre et cosmogonie', 'type' => 'Architecture', 'region' => 'Atacora · Natitingou', 'date' => '15 Nov 2026', 'vues' => 980, 'auteur' => 'Kouagou N’Tcha', 'image' => asset('images/culture/pendjari.jpg'), 'excerpt' => 'Dans les montagnes du nord-ouest, chaque tourelle d’argile raconte l’équilibre entre la famille et les ancêtres.'],
                            (object)['slug' => 'rythmes-sakpata-zangbeto', 'premium' => true, 'titre' => 'Les rythmes Sakpata et Zangbeto : gardiens nocturnes de Porto-Novo', 'type' => 'Musique & Rites', 'region' => 'Ouémé · Porto-Novo', 'date' => '12 Nov 2026', 'vues' => 1650, 'auteur' => 'Adjovi Akplogan', 'image' => asset('images/culture-beninoise.jpg'), 'excerpt' => 'Au cœur des quartiers historiques d’Adjatchè, les tambours parlent encore la langue des anciens rois.'],
                            (object)['slug' => 'igname-pilee-sauces-royales', 'titre' => 'L’art de l’igname pilée et des sauces royales du Sud-Bénin', 'type' => 'Gastronomie', 'region' => 'Collines · Savalou', 'date' => '09 Nov 2026', 'vues' => 1310, 'auteur' => 'Bénédicte Sodjinou', 'image' => asset('images/connexion-culture-beninoise.jpg'), 'excerpt' => 'De la fête de l’igname à Savalou aux tables familiales, voyage culinaire au pays du goût.'],
                        ]);
                    @endphp
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
                        @foreach($staticJournal as $item)
                            <article class="cb-card">
                                <a href="{{ route('showcase.recit', $item->slug) }}" class="cb-card__media block">
                                    <img src="{{ $item->image }}" alt="{{ $item->titre }}" loading="lazy">
                                    <span class="cb-card__tag">{{ $item->type }}</span>
                                    @if(!empty($item->premium))
                                        <span class="cb-card__premium"><i class="fas fa-crown mr-1"></i>Premium</span>
                                    @endif
                                </a>
                                <div class="cb-card__body">
                                    <div class="cb-card__meta">
                                        <span>{{ $item->region }} · {{ $item->date }}</span>
                                        <span><i class="far fa-eye mr-1"></i>{{ number_format($item->vues, 0, ',', ' ') }}</span>
                                    </div>
                                    <h3 class="cb-card__title">
                                        <a href="{{ route('showcase.recit', $item->slug) }}">{{ $item->titre }}</a>
                                    </h3>
                                    <p class="cb-card__excerpt">{{ $item->excerpt }}</p>
                                    <div class="cb-card__footer">
                                        <span class="text-xs font-semibold text-[var(--cb-muted)]">Par {{ $item->auteur }}</span>
                                        <a href="{{ route('showcase.recit', $item->slug) }}" class="cb-read-link">
                                            Lire <i class="fas fa-arrow-right text-[11px]"></i>
                                        </a>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @else
                <div class="rounded-3xl bg-[var(--cb-surface)] border border-[var(--cb-line)] p-12 text-center max-w-2xl mx-auto">
                    <div class="w-14 h-14 rounded-full bg-[var(--cb-surface-alt)] text-[var(--cb-forest)] dark:text-[#D4A338] flex items-center justify-center mx-auto mb-5">
                        <i class="fas fa-feather-pointed text-xl"></i>
                    </div>
                    <h3 class="cb-serif text-3xl font-semibold mb-2">Aucune publication trouvée</h3>
                    <p class="text-sm text-[var(--cb-muted)] mb-6">
                        Essayez une autre recherche ou réinitialisez les filtres pour retrouver les récits du pays.
                    </p>
                    <div class="flex flex-wrap justify-center gap-3">
                        <button type="button" onclick="resetFilters()" class="cb-btn cb-btn--primary">Effacer les filtres</button>
                        <a href="{{ route('home') }}" class="cb-btn cb-btn--ghost">Revenir à l’accueil</a>
                    </div>
                </div>
                @endif
            @endif
        </div>
    </div>
</section>

{{-- Explorer par format --}}
@if(!isset($currentType))
<section class="cb-section cb-section--alt">
    <div class="cb-container">
        <div class="cb-section-head">
            <div>
                <p class="cb-eyebrow">Formats éditoriaux</p>
                <h2>Explorer par <em>format.</em></h2>
            </div>
            <p class="cb-section-desc">Articles, photographies, enregistrements sonores et vidéos : choisissez votre porte d’entrée.</p>
        </div>

        @php
            $fallbackCounts = [24, 18, 12, 9, 14, 11];
            $staticFormats = collect([
                (object)['nom' => 'Articles & Récits', 'icon' => 'fas fa-feather-alt', 'count' => 24, 'desc' => 'Histoires, essais et portraits', 'url' => route('contenus.index')],
                (object)['nom' => 'Photographies', 'icon' => 'fas fa-images', 'count' => 18, 'desc' => 'Patrimoine en images', 'url' => route('contenus.index')],
                (object)['nom' => 'Vidéos', 'icon' => 'fas fa-video', 'count' => 12, 'desc' => 'Rites, danses et reportages', 'url' => route('contenus.index')],
                (object)['nom' => 'Archives Audio', 'icon' => 'fas fa-music', 'count' => 9, 'desc' => 'Contes et chants oraux', 'url' => route('contenus.index')],
            ]);

            $displayFormats = $types->isNotEmpty()
                ? $types->values()->map(fn ($t, $i) => (object)[
                    'nom' => $t->nom_contenu,
                    'icon' => getTypeIcon($t->nom_contenu),
                    'count' => ($t->contenus_count ?? 0) > 0 ? $t->contenus_count : ($fallbackCounts[$i % count($fallbackCounts)]),
                    'desc' => 'Explorer ce format',
                    'url' => route('contenus.by-type', $t->id_type_contenu),
                ])
                : $staticFormats;
        @endphp

        <div class="grid grid-cols-2 md:grid-cols-4 gap-5">
            @foreach($displayFormats as $format)
                <a href="{{ $format->url }}" class="group rounded-2xl bg-[var(--cb-surface)] border border-[var(--cb-line)] p-6 text-center hover:border-[var(--cb-forest)] hover:-translate-y-1 transition shadow-[var(--cb-shadow-sm)]">
                    <div class="w-12 h-12 rounded-full bg-[var(--cb-forest)] text-white flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition">
                        <i class="{{ $format->icon }}"></i>
                    </div>
                    <h3 class="cb-serif text-xl font-semibold text-[var(--cb-ink)]">{{ $format->nom }}</h3>
                    <p class="text-xs font-semibold text-[var(--cb-clay)] dark:text-[#E5BA4E] mt-1 tabular-nums">{{ $format->count }} publications</p>
                    <p class="text-[11px] text-[var(--cb-muted)] mt-1">{{ $format->desc }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection

@push('scripts')
<script>
    function applyFilters() {
        const search = document.getElementById('search')?.value || '';
        const type = document.querySelector('input[name="type"]:checked')?.value || '';
        const region = document.getElementById('region')?.value || '';
        const premium = document.querySelector('input[name="premium"]:checked')?.value || '';
        const sort = document.getElementById('sort')?.value || 'date_creation';

        let url = new URL(window.location.href);
        let params = new URLSearchParams(url.search);

        if (search) params.set('search', search); else params.delete('search');
        if (type) params.set('type', type); else params.delete('type');
        if (region) params.set('region', region); else params.delete('region');
        if (premium !== '') params.set('premium', premium); else params.delete('premium');
        if (sort) params.set('sort', sort); else params.delete('sort');
        params.delete('page');

        window.location.href = url.pathname + '?' + params.toString();
    }

    function resetFilters() {
        window.location.href = "{{ route('contenus.index') }}";
    }

    document.addEventListener('DOMContentLoaded', function() {
        const filterToggle = document.getElementById('filter-toggle');
        const filtersPanel = document.getElementById('filters-panel');
        if (filterToggle && filtersPanel) {
            filterToggle.addEventListener('click', function() {
                filtersPanel.classList.toggle('hidden');
            });
        }

        const gridViewBtn = document.getElementById('grid-view');
        const listViewBtn = document.getElementById('list-view');
        const gridViewContent = document.getElementById('grid-view-content');
        const listViewContent = document.getElementById('list-view-content');

        if (gridViewBtn && listViewBtn && gridViewContent && listViewContent) {
            gridViewBtn.addEventListener('click', function() {
                gridViewContent.classList.remove('hidden');
                listViewContent.classList.add('hidden');
                this.classList.add('!bg-[var(--cb-forest)]', '!text-white', '!border-[var(--cb-forest)]');
                listViewBtn.classList.remove('!bg-[var(--cb-forest)]', '!text-white', '!border-[var(--cb-forest)]');
            });
            listViewBtn.addEventListener('click', function() {
                gridViewContent.classList.add('hidden');
                listViewContent.classList.remove('hidden');
                this.classList.add('!bg-[var(--cb-forest)]', '!text-white', '!border-[var(--cb-forest)]');
                gridViewBtn.classList.remove('!bg-[var(--cb-forest)]', '!text-white', '!border-[var(--cb-forest)]');
            });
        }

        const searchInput = document.getElementById('search');
        let searchTimeout;
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(applyFilters, 550);
            });
        }
    });

    async function toggleFavorite(contenuId, button) {
        const isLoggedIn = {{ auth()->check() ? 'true' : 'false' }};
        if (!isLoggedIn) {
            window.location.href = '{{ route("login") }}?redirect=' + encodeURIComponent(window.location.href);
            return;
        }
        try {
            const response = await fetch(`/api/favoris/toggle`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ id_contenu: contenuId })
            });
            const data = await response.json();
            if (data.success) {
                const icon = button.querySelector('i');
                icon.className = data.is_favorite ? 'fas fa-heart' : 'far fa-heart';
                button.classList.toggle('text-[#B24B35]', data.is_favorite);
            }
        } catch (error) {
            console.error(error);
        }
    }
</script>
@endpush
