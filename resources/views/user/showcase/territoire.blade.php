@extends('layouts.app')

@section('title', $territoire->nom . ' — CultureBénin')

@section('content')
<section class="cb-page-hero">
    <img src="{{ asset($territoire->image) }}" alt="{{ $territoire->nom }}" class="cb-page-hero__bg">
    <div class="cb-page-hero__scrim" aria-hidden="true"></div>
    <div class="cb-container">
        <nav class="flex items-center gap-2 text-xs font-medium text-white/70 mb-6" aria-label="Fil d’Ariane">
            <a href="{{ route('home') }}" class="hover:text-[#E5BA4E] transition">Accueil</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('regions.index') }}" class="hover:text-[#E5BA4E] transition">Territoires</a>
            <span aria-hidden="true">/</span>
            <span class="text-white">{{ $territoire->nom }}</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-end">
            <div class="lg:col-span-7">
                <p class="cb-eyebrow cb-eyebrow--light">Territoire du Bénin</p>
                <h1>{{ $territoire->nom }}</h1>
                <p class="cb-page-hero__desc">{{ $territoire->description }}</p>
            </div>
            <div class="lg:col-span-5 grid grid-cols-3 gap-3">
                <div class="rounded-2xl bg-white/10 backdrop-blur-md border border-white/15 p-4 text-center">
                    <div class="cb-serif text-3xl text-[#E5BA4E]">{{ $territoire->contenus_count }}</div>
                    <div class="text-[11px] uppercase tracking-wider text-white/75 mt-1">Récits</div>
                </div>
                <div class="rounded-2xl bg-white/10 backdrop-blur-md border border-white/15 p-4 text-center">
                    <div class="cb-serif text-3xl text-[#E5BA4E]">{{ count($territoire->langues) }}</div>
                    <div class="text-[11px] uppercase tracking-wider text-white/75 mt-1">Langues</div>
                </div>
                <div class="rounded-2xl bg-white/10 backdrop-blur-md border border-white/15 p-4 text-center">
                    <div class="cb-serif text-3xl text-[#E5BA4E]">{{ count($territoire->atouts) }}</div>
                    <div class="text-[11px] uppercase tracking-wider text-white/75 mt-1">Repères</div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-14">
    <div class="cb-container">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            <div class="lg:col-span-8 space-y-12">
                <div>
                    <p class="cb-eyebrow mb-2">Patrimoine linguistique</p>
                    <h2 class="cb-serif text-3xl mb-5">Langues parlées</h2>
                    <div class="flex flex-wrap gap-2.5">
                        @foreach($territoire->langues as $langue)
                            <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-[var(--cb-surface)] border border-[var(--cb-line-strong)] text-sm font-semibold">
                                <i class="fas fa-language text-[var(--cb-clay)] dark:text-[#E5BA4E]"></i> {{ $langue }}
                            </span>
                        @endforeach
                    </div>
                </div>

                <div>
                    <p class="cb-eyebrow mb-2">Lieux &amp; traditions</p>
                    <h2 class="cb-serif text-3xl mb-6 pb-3 border-b border-[var(--cb-line)]">Repères culturels majeurs</h2>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                        @foreach($territoire->atouts as $atout)
                            <div class="rounded-2xl bg-[var(--cb-surface)] border border-[var(--cb-line)] p-6 shadow-[var(--cb-shadow-sm)]">
                                <h3 class="cb-serif text-2xl text-[var(--cb-ink)] mb-2">{{ $atout['titre'] }}</h3>
                                <p class="text-sm text-[var(--cb-muted)] leading-relaxed">{{ $atout['desc'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div>
                    <h2 class="cb-serif text-3xl mb-6 pb-3 border-b border-[var(--cb-line)]">Récits associés</h2>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        @foreach($recits as $item)
                            <article class="cb-card">
                                <a href="{{ route('showcase.recit', $item->slug) }}" class="cb-card__media block">
                                    <img src="{{ asset($item->image) }}" alt="{{ $item->titre }}" loading="lazy">
                                    <span class="cb-card__tag">{{ $item->categorie }}</span>
                                </a>
                                <div class="cb-card__body">
                                    <h3 class="cb-card__title !text-xl">
                                        <a href="{{ route('showcase.recit', $item->slug) }}">{{ $item->titre }}</a>
                                    </h3>
                                    <a href="{{ route('showcase.recit', $item->slug) }}" class="cb-read-link mt-auto">Lire <i class="fas fa-arrow-right text-[11px]"></i></a>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            </div>

            <aside class="lg:col-span-4 space-y-6">
                <div class="rounded-2xl bg-[var(--cb-surface)] border border-[var(--cb-line)] p-6 shadow-[var(--cb-shadow-sm)] space-y-4">
                    <h3 class="cb-serif text-2xl">Repères géographiques</h3>
                    <div class="pt-2 space-y-3 text-sm">
                        <div class="flex justify-between py-2 border-b border-[var(--cb-line)]">
                            <span class="text-[var(--cb-muted)]">Population</span>
                            <span class="font-bold">{{ $territoire->population }}</span>
                        </div>
                        <div class="flex justify-between py-2 border-b border-[var(--cb-line)]">
                            <span class="text-[var(--cb-muted)]">Superficie</span>
                            <span class="font-bold">{{ $territoire->superficie }}</span>
                        </div>
                    </div>
                    <a href="{{ route('regions.index') }}" class="cb-btn cb-btn--primary w-full">Tous les territoires</a>
                </div>

                <div class="rounded-2xl bg-[var(--cb-surface)] border border-[var(--cb-line)] p-6 shadow-[var(--cb-shadow-sm)]">
                    <h3 class="cb-serif text-2xl mb-4">Autres territoires</h3>
                    <div class="space-y-2.5">
                        @foreach($autres as $autre)
                            <a href="{{ route('showcase.territoire', $autre->slug) }}" class="flex items-center justify-between p-3 rounded-xl hover:bg-[var(--cb-surface-alt)] transition">
                                <span class="font-semibold text-sm">{{ $autre->nom }}</span>
                                <span class="text-xs text-[var(--cb-muted)]">{{ $autre->contenus_count }} récits</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </aside>
        </div>
    </div>
</section>
@endsection
