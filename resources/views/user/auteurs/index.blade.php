@extends('layouts.app')

@section('title', 'Nos Auteurs — Danxomè')

@section('content')
{{-- Hero Auteurs --}}
<section class="cb-page-hero">
    <img src="{{ $heroMedia?->url ?? asset('images/culture-beninoise.jpg') }}" alt="" class="cb-page-hero__bg" aria-hidden="true">
    <div class="cb-page-hero__scrim" aria-hidden="true"></div>
    <div class="cb-container">
        <nav class="flex items-center gap-2 text-xs font-medium text-white/75 mb-6" aria-label="Fil d’Ariane">
            <a href="{{ route('home') }}" class="hover:text-[#E5BA4E] transition">Accueil</a>
            <span aria-hidden="true">/</span>
            <span class="text-white font-semibold">Auteurs</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-end">
            <div class="lg:col-span-7">
                <p class="cb-eyebrow cb-eyebrow--light">Passeurs de mémoire</p>
                <h1>Nos <em>auteurs.</em></h1>
                <p class="cb-page-hero__desc">
                    Rencontrez les écrivains, chercheurs, photographes et conteurs qui documentent et célèbrent les cultures du Bénin.
                </p>
            </div>
            <div class="lg:col-span-5 grid grid-cols-3 gap-3">
                <div class="cb-page-hero__stat">
                    <div class="cb-serif text-3xl text-[#E5BA4E] tabular-nums">{{ $stats['total_auteurs'] ?? 0 }}</div>
                    <div class="text-[11px] uppercase tracking-wider text-white/80 mt-1">Inscrits</div>
                </div>
                <div class="cb-page-hero__stat">
                    <div class="cb-serif text-3xl text-[#E5BA4E] tabular-nums">{{ $stats['total_contenus'] ?? 0 }}</div>
                    <div class="text-[11px] uppercase tracking-wider text-white/80 mt-1">Récits</div>
                </div>
                <div class="cb-page-hero__stat">
                    <div class="cb-serif text-3xl text-[#E5BA4E] tabular-nums">{{ $stats['auteurs_actifs'] ?? 0 }}</div>
                    <div class="text-[11px] uppercase tracking-wider text-white/80 mt-1">Actifs</div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="cb-public-section py-12 sm:py-16">
    <div class="cb-container space-y-10">
        {{-- Barre de recherche et filtres --}}
        <form action="{{ route('auteurs.index') }}" method="GET" class="rounded-2xl bg-[var(--cb-surface)] border border-[var(--cb-line)] p-5 shadow-[var(--cb-shadow-sm)]">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-center">
                <div class="md:col-span-5 relative">
                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="Rechercher par nom, prénom ou email..."
                           class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-[var(--cb-line-strong)] bg-[var(--cb-paper)] text-sm focus:border-[var(--cb-forest)] focus:outline-none">
                    <i class="fas fa-search absolute left-3.5 top-1/2 -translate-y-1/2 text-xs text-[var(--cb-muted)]"></i>
                </div>

                <div class="md:col-span-3">
                    <select name="langue" class="w-full px-3.5 py-2.5 rounded-xl border border-[var(--cb-line-strong)] bg-[var(--cb-paper)] text-sm focus:border-[var(--cb-forest)] focus:outline-none">
                        <option value="">Toutes les langues</option>
                        @foreach($languesDisponibles as $id => $nom)
                            <option value="{{ $id }}" {{ request('langue') == $id ? 'selected' : '' }}>{{ $nom }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-2">
                    <select name="sexe" class="w-full px-3.5 py-2.5 rounded-xl border border-[var(--cb-line-strong)] bg-[var(--cb-paper)] text-sm focus:border-[var(--cb-forest)] focus:outline-none">
                        <option value="">Tous genres</option>
                        <option value="Homme" {{ request('sexe') == 'Homme' ? 'selected' : '' }}>Homme</option>
                        <option value="Femme" {{ request('sexe') == 'Femme' ? 'selected' : '' }}>Femme</option>
                    </select>
                </div>

                <div class="md:col-span-2 flex gap-2">
                    <button type="submit" class="flex-1 cb-btn cb-btn--sm cb-btn--primary">Filtrer</button>
                    <a href="{{ route('auteurs.index') }}" class="cb-icon-btn" title="Réinitialiser">
                        <i class="fas fa-rotate-left text-xs"></i>
                    </a>
                </div>
            </div>
        </form>

        {{-- Grille des auteurs --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @foreach($auteurs as $auteur)
                <article class="cb-card cb-author-card text-center">
                    <div class="pt-7 pb-2 px-5 flex justify-center">
                        <img src="{{ $auteur->photo_url }}"
                             alt="{{ $auteur->nom_complet }}"
                             class="w-24 h-24 rounded-full object-cover border-2 border-[var(--cb-gold)] shadow-sm">
                    </div>

                    <div class="pt-3 pb-6 px-5 flex-1 flex flex-col justify-between">
                        <div>
                            <h3 class="cb-serif text-2xl text-[var(--cb-ink)]">
                                {{ $auteur->nom_complet }}
                            </h3>
                            <p class="text-xs font-medium text-[var(--cb-muted)] mt-1">
                                <i class="fas fa-language mr-1 text-[var(--cb-gold)]"></i>{{ $auteur->langue->nom_langue ?? '—' }}
                            </p>
                            @if($auteur->biographie)
                                <p class="text-sm text-[var(--cb-muted)] mt-3">{{ Str::limit($auteur->biographie, 115) }}</p>
                            @endif

                            <div class="flex items-center justify-center gap-6 my-5 py-3 border-y border-[var(--cb-line)]">
                                <div>
                                    <div class="cb-serif text-2xl text-[var(--cb-forest)] dark:text-[#E5BA4E]">{{ $auteur->contenus_count }}</div>
                                    <div class="text-[11px] uppercase tracking-wider text-[var(--cb-muted)]">Récits</div>
                                </div>
                                <div class="h-7 w-px bg-[var(--cb-line)]"></div>
                                <div>
                                    <div class="text-xs font-semibold text-[var(--cb-ink-soft)]">{{ $auteur->created_at?->format('m/Y') ?? '—' }}</div>
                                    <div class="text-[11px] uppercase tracking-wider text-[var(--cb-muted)]">Membre</div>
                                </div>
                            </div>
                        </div>

                        <a href="{{ route('auteurs.show', $auteur) }}" class="cb-btn cb-btn--sm cb-btn--ghost w-full">
                            Voir le profil <i class="fas fa-arrow-right text-[11px]"></i>
                        </a>
                    </div>
                </article>
            @endforeach
        </div>

        @if($auteurs->hasPages())
            <div class="pt-4">
                {{ $auteurs->links() }}
            </div>
        @endif
    </div>
</section>
@endsection
