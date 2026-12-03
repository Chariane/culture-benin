@extends('layouts.app')

@section('title', $auteur->prenom . ' ' . $auteur->nom . ' — Danxomè')

@section('content')
{{-- Bannière Auteur --}}
<section class="cb-page-hero pb-14">
    <img src="{{ $contenus->first()?->medias->first()?->url ?? asset('images/culture-beninoise.jpg') }}" alt="" class="cb-page-hero__bg" aria-hidden="true">
    <div class="cb-page-hero__scrim" aria-hidden="true"></div>
    <div class="cb-container">
        <nav class="flex items-center gap-2 text-xs font-medium text-white/70 mb-8" aria-label="Fil d’Ariane">
            <a href="{{ route('home') }}" class="hover:text-[#D4A338] transition">Accueil</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('auteurs.index') }}" class="hover:text-[#D4A338] transition">Auteurs</a>
            <span aria-hidden="true">/</span>
            <span class="text-white">{{ $auteur->prenom }} {{ $auteur->nom }}</span>
        </nav>

        <div class="flex flex-col md:flex-row items-center md:items-end gap-8">
            <div class="relative shrink-0">
                <img src="{{ $auteur->photo_url }}"
                     alt="{{ $auteur->prenom }} {{ $auteur->nom }}"
                     class="w-36 h-36 md:w-44 md:h-44 rounded-3xl object-cover border-4 border-[#D4A338] shadow-2xl">
                <span class="absolute -bottom-2.5 left-1/2 -translate-x-1/2 px-3.5 py-1 rounded-full bg-[#D4A338] text-[#141E18] text-[11px] font-extrabold uppercase tracking-wider whitespace-nowrap shadow">
                    <i class="fas fa-feather-alt mr-1"></i> Auteur
                </span>
            </div>

            <div class="flex-1 text-center md:text-left">
                <p class="cb-eyebrow cb-eyebrow--light justify-center md:justify-start">Profil contributeur</p>
                <h1 class="!mt-2 !mb-3">{{ $auteur->prenom }} <em>{{ $auteur->nom }}</em></h1>
                <div class="flex flex-wrap items-center justify-center md:justify-start gap-3 text-xs text-white/80 mb-4">
                    @if($auteur->langue)
                        <span class="px-3 py-1 rounded-full bg-white/10 border border-white/15">
                            <i class="fas fa-language mr-1.5 text-[#D4A338]"></i>{{ $auteur->langue->nom_langue }}
                        </span>
                    @endif
                    <span class="px-3 py-1 rounded-full bg-white/10 border border-white/15">
                        <i class="fas fa-calendar-alt mr-1.5 text-[#D4A338]"></i>Membre depuis {{ $auteur->created_at?->format('d/m/Y') ?? 'Date non renseignée' }}
                    </span>
                    @if(filled($auteur->telephone_contact))
                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $auteur->telephone_contact) }}"
                           aria-label="Appeler {{ $auteur->prenom }} {{ $auteur->nom }} au {{ $auteur->telephone_contact }}"
                           class="px-3 py-1 rounded-full bg-white/10 border border-white/15 hover:bg-white/20 focus-visible:outline focus-visible:outline-2 focus-visible:outline-[#D4A338] transition">
                            <i class="fas fa-phone-alt mr-1.5 text-[#D4A338]" aria-hidden="true"></i>{{ $auteur->telephone_contact }}
                        </a>
                    @endif
                </div>
                <p class="cb-page-hero__desc mx-auto md:mx-0">
                    @if($auteur->biographie)
                        {{ $auteur->biographie }}
                    @else
                        {{ $stats['total_contenus'] }} publication{{ $stats['total_contenus'] > 1 ? 's' : '' }} publiée{{ $stats['total_contenus'] > 1 ? 's' : '' }} par {{ $auteur->prenom }} {{ $auteur->nom }}.
                    @endif
                </p>
            </div>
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
