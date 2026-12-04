@extends('layouts.app')

@section('title', $auteur->prenom . ' ' . $auteur->nom . ' — Danxomè')

@section('content')
{{-- Présentation du contributeur --}}
<section class="cb-page-hero cb-author-intro">
    <div class="cb-container">
        <nav class="cb-author-intro__breadcrumb" aria-label="Fil d’Ariane">
            <a href="{{ route('home') }}">Accueil</a><span aria-hidden="true">/</span>
            <a href="{{ route('auteurs.index') }}">Auteurs</a><span aria-hidden="true">/</span>
            <span>{{ $auteur->prenom }} {{ $auteur->nom }}</span>
        </nav>

        <div class="cb-author-intro__grid">
            <div class="cb-author-intro__identity">
                <div class="cb-author-intro__portrait-wrap">
                    <img src="{{ $auteur->photo_url }}" alt="Portrait de {{ $auteur->prenom }} {{ $auteur->nom }}" class="cb-author-intro__portrait">
                    <span class="cb-author-intro__role"><i class="fas fa-feather-alt" aria-hidden="true"></i> Auteur·e</span>
                </div>
                <div class="cb-author-intro__copy">
                    <p class="cb-eyebrow">Une voix de Danxomè</p>
                    <h1>{{ $auteur->prenom }}<br><em>{{ $auteur->nom }}</em></h1>
                    <div class="cb-author-intro__meta">
                        @if($auteur->langue)
                            <span><i class="fas fa-language" aria-hidden="true"></i>Langue du profil : {{ $auteur->langue->nom_langue }}</span>
                        @endif
                        <span><i class="fas fa-calendar-alt" aria-hidden="true"></i>Depuis {{ $auteur->created_at?->format('d/m/Y') ?? 'récemment' }}</span>
                        @if(filled($auteur->telephone_contact))
                            <a href="tel:{{ preg_replace('/[^0-9+]/', '', $auteur->telephone_contact) }}" aria-label="Appeler {{ $auteur->prenom }} {{ $auteur->nom }} au {{ $auteur->telephone_contact }}">
                                <i class="fas fa-phone-alt" aria-hidden="true"></i>{{ $auteur->telephone_contact }}
                            </a>
                        @endif
                    </div>
                    @if($auteur->languesAuteur->isNotEmpty())
                        <div class="flex flex-wrap gap-2 mt-3" aria-label="Langues de contribution">
                            @foreach($auteur->languesAuteur as $langueAuteur)
                                <span class="px-3 py-1 rounded-full border border-[var(--cb-line)] bg-[var(--cb-surface)] text-xs text-[var(--cb-ink)]"><i class="fas fa-language mr-1 text-[var(--cb-clay)]" aria-hidden="true"></i>{{ $langueAuteur->nom_langue }}</span>
                            @endforeach
                        </div>
                    @endif
                    <p class="cb-page-hero__desc">
                        @if($auteur->biographie)
                            {{ $auteur->biographie }}
                        @else
                            {{ $stats['total_contenus'] }} publication{{ $stats['total_contenus'] > 1 ? 's' : '' }} publiée{{ $stats['total_contenus'] > 1 ? 's' : '' }} par {{ $auteur->prenom }} {{ $auteur->nom }}.
                        @endif
                    </p>
                </div>
            </div>

            <aside class="cb-author-intro__highlight" aria-label="À découvrir dans les publications de cet auteur">
                <div class="cb-author-intro__highlight-head"><span class="cb-author-intro__spark"><i class="fas fa-book-open" aria-hidden="true"></i></span><span>Le carnet de l’auteur</span></div>
                @if($latestAuthorContent)
                    <a href="{{ route('contenus.show', $latestAuthorContent) }}" class="cb-author-intro__story">
                        <div class="cb-author-intro__story-image">
                            @if($authorHighlightImage)
                                <img src="{{ $authorHighlightImage->url }}" alt="" loading="lazy">
                            @else
                                <i class="fas fa-feather-pointed" aria-hidden="true"></i>
                            @endif
                        </div>
                        <span class="cb-author-intro__story-label">Dernière publication</span>
                        <strong>{{ $latestAuthorContent->titre }}</strong>
                        <span class="cb-author-intro__story-link">Lire le récit <i class="fas fa-arrow-right" aria-hidden="true"></i></span>
                    </a>
                @else
                    <div class="cb-author-intro__story cb-author-intro__story--empty">
                        <i class="fas fa-feather-pointed" aria-hidden="true"></i>
                        <strong>Des récits ancrés dans les territoires</strong>
                        <span>Les publications de cet auteur apparaîtront ici.</span>
                    </div>
                @endif
                <div class="cb-author-intro__highlight-foot"><span>{{ $stats['total_contenus'] }}</span> publication{{ $stats['total_contenus'] > 1 ? 's' : '' }} à parcourir</div>
            </aside>
        </div>
    </div>
</section>

<section class="cb-public-section py-12 sm:py-16">
    <div class="cb-container space-y-12">
        {{-- Statistiques --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-5">
            <div class="rounded-2xl bg-[var(--cb-surface)] border border-[var(--cb-line)] p-5 shadow-[var(--cb-shadow-sm)]">
                <div class="text-xs uppercase tracking-wider text-[var(--cb-muted)] mb-1">Publications</div>
                <div class="cb-serif text-4xl font-semibold text-[var(--cb-forest)] dark:text-[#D4A338]">{{ $stats['total_contenus'] }}</div>
            </div>
            <div class="rounded-2xl bg-[var(--cb-surface)] border border-[var(--cb-line)] p-5 shadow-[var(--cb-shadow-sm)]">
                <div class="text-xs uppercase tracking-wider text-[var(--cb-muted)] mb-1">Articles</div>
                <div class="cb-serif text-4xl font-semibold text-[var(--cb-ink)]">{{ $stats['articles'] }}</div>
            </div>
            <div class="rounded-2xl bg-[var(--cb-surface)] border border-[var(--cb-line)] p-5 shadow-[var(--cb-shadow-sm)]">
                <div class="text-xs uppercase tracking-wider text-[var(--cb-muted)] mb-1">Photos</div>
                <div class="cb-serif text-4xl font-semibold text-[var(--cb-ink)]">{{ $stats['photos'] }}</div>
            </div>
            <div class="rounded-2xl bg-[var(--cb-surface)] border border-[var(--cb-line)] p-5 shadow-[var(--cb-shadow-sm)]">
                <div class="text-xs uppercase tracking-wider text-[var(--cb-muted)] mb-1">Vidéos</div>
                <div class="cb-serif text-4xl font-semibold text-[var(--cb-ink)]">{{ $stats['videos'] }}</div>
            </div>
        </div>

        {{-- Filtres --}}
        <form action="{{ route('auteurs.show', $auteur) }}" method="GET" class="rounded-2xl bg-[var(--cb-surface)] border border-[var(--cb-line)] p-5 shadow-[var(--cb-shadow-sm)]">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-center">
                <div class="md:col-span-4">
                    <select name="type" class="w-full px-3.5 py-2.5 rounded-xl border border-[var(--cb-line-strong)] bg-[var(--cb-paper)] text-sm focus:border-[var(--cb-forest)] focus:outline-none">
                        <option value="">Tous les formats</option>
                        @foreach($typesAuteur as $id => $nom)
                            <option value="{{ $id }}" {{ request('type') == $id ? 'selected' : '' }}>{{ $nom }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="md:col-span-4">
                    <select name="region" class="w-full px-3.5 py-2.5 rounded-xl border border-[var(--cb-line-strong)] bg-[var(--cb-paper)] text-sm focus:border-[var(--cb-forest)] focus:outline-none">
                        <option value="">Toutes les régions</option>
                        @foreach($regionsAuteur as $id => $nom)
                            <option value="{{ $id }}" {{ request('region') == $id ? 'selected' : '' }}>{{ $nom }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="md:col-span-2">
                    <select name="date" class="w-full px-3.5 py-2.5 rounded-xl border border-[var(--cb-line-strong)] bg-[var(--cb-paper)] text-sm focus:border-[var(--cb-forest)] focus:outline-none">
                        <option value="">Par date</option>
                        <option value="recent" {{ request('date') == 'recent' ? 'selected' : '' }}>Plus récents</option>
                        <option value="ancien" {{ request('date') == 'ancien' ? 'selected' : '' }}>Plus anciens</option>
                    </select>
                </div>
                <div class="md:col-span-2 flex gap-2">
                    <button type="submit" class="flex-1 cb-btn cb-btn--sm cb-btn--primary">Filtrer</button>
                    <a href="{{ route('auteurs.show', $auteur) }}" class="cb-icon-btn" title="Réinitialiser">
                        <i class="fas fa-rotate-left text-xs"></i>
                    </a>
                </div>
            </div>
        </form>

        {{-- Publications --}}
        <div>
            <div class="flex items-center justify-between mb-6 pb-3 border-b border-[var(--cb-line)]">
                <h2 class="cb-serif text-3xl font-semibold">Publications</h2>
                <span class="text-sm text-[var(--cb-muted)]">{{ $contenus->total() }} publication(s)</span>
            </div>

            @if($contenus->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
                    @foreach($contenus as $contenu)
                        @php
                            $firstImage = $contenu->medias->first(fn ($media) => $media->category === 'image');
                        @endphp
                        <article class="cb-card">
                            <a href="{{ route('contenus.show', $contenu) }}" class="cb-card__media block">
                                @if($firstImage)
                                    <img src="{{ $firstImage->url }}" alt="{{ $contenu->titre }}" loading="lazy">
                                @else
                                    <img src="{{ asset('images/connexion-culture-beninoise.jpg') }}" alt="{{ $contenu->titre }}" loading="lazy">
                                @endif
                                <span class="cb-card__tag">{{ $contenu->type->nom_contenu ?? 'Publication' }}</span>
                            </a>
                            <div class="cb-card__body">
                                <div class="cb-card__meta">
                                    <span>{{ $contenu->region->nom_region ?? 'Territoire non renseigné' }}</span>
                                    <span>{{ $contenu->date_creation?->format('d/m/Y') ?? 'Date non renseignée' }}</span>
                                </div>
                                <h3 class="cb-card__title">
                                    <a href="{{ route('contenus.show', $contenu) }}">{{ $contenu->titre }}</a>
                                </h3>
                                <p class="cb-card__excerpt">
                                    {{ Str::limit(strip_tags($contenu->texte), 100) }}
                                </p>
                                <div class="cb-card__footer">
                                    <span class="text-xs text-[var(--cb-muted)]">Par {{ $auteur->prenom }}</span>
                                    <a href="{{ route('contenus.show', $contenu) }}" class="cb-read-link">
                                        Lire <i class="fas fa-arrow-right text-[11px]"></i>
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                @if($contenus->hasPages())
                    <div class="mt-10">
                        {{ $contenus->links() }}
                    </div>
                @endif
            @else
                <div class="rounded-3xl bg-[var(--cb-surface)] border border-[var(--cb-line)] p-12 text-center max-w-xl mx-auto">
                    <i class="fas fa-box-open text-3xl text-[var(--cb-muted)] mb-4"></i>
                    <h3 class="cb-serif text-2xl font-semibold mb-2">Aucune publication trouvée</h3>
                    <p class="text-sm text-[var(--cb-muted)] mb-6">Cet auteur n’a pas encore publié de contenu correspondant à ces filtres.</p>
                    <a href="{{ route('auteurs.index') }}" class="cb-btn cb-btn--primary">Retour aux auteurs</a>
                </div>
            @endif
        </div>
    </div>
</section>
@endsection
