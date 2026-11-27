@extends('layouts.app')

@section('title', $auteur->nom_complet . ' — Danxomè')

@section('content')
<section class="cb-page-hero pb-14">
    <img src="{{ asset('images/culture/abomey.jpg') }}" alt="" class="cb-page-hero__bg" aria-hidden="true">
    <div class="cb-page-hero__scrim" aria-hidden="true"></div>
    <div class="cb-container">
        <nav class="flex items-center gap-2 text-xs font-medium text-white/75 mb-8" aria-label="Fil d’Ariane">
            <a href="{{ route('home') }}" class="hover:text-[#E5BA4E] transition">Accueil</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('auteurs.index') }}" class="hover:text-[#E5BA4E] transition">Auteurs</a>
            <span aria-hidden="true">/</span>
            <span class="text-white font-semibold">{{ $auteur->nom_complet }}</span>
        </nav>

        <div class="flex flex-col md:flex-row items-center md:items-end gap-8">
            <img src="{{ asset($auteur->photo) }}" alt="{{ $auteur->nom_complet }}" class="w-36 h-36 md:w-44 md:h-44 rounded-3xl object-cover border-2 border-[#E5BA4E] shadow-2xl shrink-0">
            <div class="flex-1 text-center md:text-left">
                <p class="cb-eyebrow cb-eyebrow--light justify-center md:justify-start">{{ $auteur->titre }}</p>
                <h1 class="!mt-2 !mb-3">{{ $auteur->nom_complet }}</h1>
                <div class="flex flex-wrap items-center justify-center md:justify-start gap-3 text-xs font-semibold text-white/90 mb-4">
                    <span class="px-3 py-1 rounded-full bg-white/15 backdrop-blur-md border border-white/20"><i class="fas fa-language mr-1.5 text-[#E5BA4E]"></i>{{ $auteur->langue }}</span>
                    <span class="px-3 py-1 rounded-full bg-white/15 backdrop-blur-md border border-white/20"><i class="fas fa-map-marker-alt mr-1.5 text-[#E5BA4E]"></i>{{ $auteur->ville }}</span>
                    <span class="px-3 py-1 rounded-full bg-white/15 backdrop-blur-md border border-white/20"><i class="fas fa-calendar-alt mr-1.5 text-[#E5BA4E]"></i>Membre depuis {{ $auteur->depuis }}</span>
                </div>
                <p class="cb-page-hero__desc mx-auto md:mx-0">{{ $auteur->bio }}</p>
            </div>
        </div>
    </div>
</section>

<section class="py-12 sm:py-16">
    <div class="cb-container space-y-12">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-5">
            <div class="rounded-2xl bg-[var(--cb-surface)] border border-[var(--cb-line)] p-5 shadow-[var(--cb-shadow-sm)]">
                <div class="text-xs uppercase tracking-wider text-[var(--cb-muted)] mb-1">Publications</div>
                <div class="cb-serif text-4xl text-[var(--cb-forest)] dark:text-[#E5BA4E]">{{ $auteur->stats['total'] }}</div>
            </div>
            <div class="rounded-2xl bg-[var(--cb-surface)] border border-[var(--cb-line)] p-5 shadow-[var(--cb-shadow-sm)]">
                <div class="text-xs uppercase tracking-wider text-[var(--cb-muted)] mb-1">Articles</div>
                <div class="cb-serif text-4xl">{{ $auteur->stats['articles'] }}</div>
            </div>
            <div class="rounded-2xl bg-[var(--cb-surface)] border border-[var(--cb-line)] p-5 shadow-[var(--cb-shadow-sm)]">
                <div class="text-xs uppercase tracking-wider text-[var(--cb-muted)] mb-1">Reportages photo</div>
                <div class="cb-serif text-4xl">{{ $auteur->stats['photos'] }}</div>
            </div>
            <div class="rounded-2xl bg-[var(--cb-surface)] border border-[var(--cb-line)] p-5 shadow-[var(--cb-shadow-sm)]">
                <div class="text-xs uppercase tracking-wider text-[var(--cb-muted)] mb-1">Vidéos</div>
                <div class="cb-serif text-4xl">{{ $auteur->stats['videos'] }}</div>
            </div>
        </div>

        <div>
            <div class="flex items-center justify-between mb-6 pb-3 border-b border-[var(--cb-line)]">
                <h2 class="cb-serif text-3xl">Publications sélectionnées</h2>
                <a href="{{ route('auteurs.index') }}" class="cb-read-link">Tous les auteurs <i class="fas fa-arrow-right text-xs"></i></a>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-7">
                @foreach($recits as $item)
                    <article class="cb-card">
                        <a href="{{ route('showcase.recit', $item->slug) }}" class="cb-card__media block">
                            <img src="{{ asset($item->image) }}" alt="{{ $item->titre }}" loading="lazy">
                            <span class="cb-card__tag">{{ $item->categorie }}</span>
                        </a>
                        <div class="cb-card__body">
                            <div class="cb-card__meta">
                                <span>{{ $item->region }}</span>
                                <span>{{ $item->date }}</span>
                            </div>
                            <h3 class="cb-card__title">
                                <a href="{{ route('showcase.recit', $item->slug) }}">{{ $item->titre }}</a>
                            </h3>
                            <p class="cb-card__excerpt">{{ $item->chapeau }}</p>
                            <div class="cb-card__footer">
                                <span class="text-xs text-[var(--cb-muted)]">{{ $item->lecture }}</span>
                                <a href="{{ route('showcase.recit', $item->slug) }}" class="cb-read-link">Lire <i class="fas fa-arrow-right text-[11px]"></i></a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endsection
