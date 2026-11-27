@extends('layouts.app')

@section('title', $recit->titre . ' — CultureBénin')

@section('content')
<article class="py-10 sm:py-14">
    <div class="cb-container">
        {{-- Fil d'Ariane --}}
        <nav class="flex items-center gap-2 text-xs font-medium text-[var(--cb-muted)] mb-8" aria-label="Fil d’Ariane">
            <a href="{{ route('home') }}" class="hover:text-[var(--cb-forest)] dark:hover:text-[#E5BA4E] transition">Accueil</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('contenus.index') }}" class="hover:text-[var(--cb-forest)] dark:hover:text-[#E5BA4E] transition">Actualités &amp; récits</a>
            <span aria-hidden="true">/</span>
            <span class="text-[var(--cb-ink)] truncate max-w-xs">{{ $recit->titre }}</span>
        </nav>

        {{-- En-tête éditorial 2 colonnes (équilibré & moderne) --}}
        <header class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center pb-10 mb-10 border-b border-[var(--cb-line)]">
            <div class="lg:col-span-6 space-y-5">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="px-3.5 py-1 rounded-full bg-[var(--cb-forest)] text-white text-[11px] font-bold uppercase tracking-wider">
                        {{ $recit->categorie }}
                    </span>
                    @if(!empty($recit->premium))
                        <span class="px-3.5 py-1 rounded-full bg-[#E5BA4E] text-[#131B16] text-[11px] font-extrabold uppercase tracking-wider">
                            <i class="fas fa-crown mr-1"></i>Premium · {{ $recit->prix ?? '1 500 FCFA' }}
                        </span>
                    @endif
                    <span class="px-3.5 py-1 rounded-full bg-[var(--cb-surface-alt)] border border-[var(--cb-line)] text-[11px] font-semibold text-[var(--cb-ink-soft)]">
                        <i class="fas fa-map-marker-alt mr-1.5 text-[var(--cb-clay)]"></i>{{ $recit->region }}
                    </span>
                </div>

                <h1 class="cb-serif text-4xl sm:text-5xl leading-[1.03] text-[var(--cb-ink)]">
                    {{ $recit->titre }}
                </h1>

                <p class="text-base sm:text-lg text-[var(--cb-muted)] leading-relaxed">
                    {{ $recit->chapeau }}
                </p>

                <div class="flex flex-wrap items-center gap-4 pt-3 text-xs font-semibold text-[var(--cb-muted)]">
                    <a href="{{ route('showcase.auteur', $recit->auteur_slug) }}" class="inline-flex items-center gap-2.5 text-[var(--cb-ink)] hover:text-[var(--cb-forest)] dark:hover:text-[#E5BA4E] transition">
                        <img src="{{ asset($recit->auteur_photo) }}" alt="{{ $recit->auteur }}" class="w-9 h-9 rounded-full object-cover border border-[var(--cb-gold)]">
                        <span>{{ $recit->auteur }}</span>
                    </a>
                    <span>·</span>
                    <span>{{ $recit->date }}</span>
                    <span>·</span>
                    <span>{{ $recit->lecture }}</span>
                </div>
            </div>

            <div class="lg:col-span-6">
                <figure class="aspect-[16/11] rounded-2xl overflow-hidden bg-[var(--cb-surface-alt)] border border-[var(--cb-line)] shadow-[var(--cb-shadow-md)]">
                    <img src="{{ asset($recit->image) }}" alt="{{ $recit->titre }}" class="w-full h-full object-cover">
                </figure>
            </div>
        </header>

        {{-- Corps structuré : Lecture (8 cols) + Repères Sticky (4 cols) --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
            <div class="lg:col-span-8 space-y-10">
                {{-- Texte de l'article --}}
                <div class="content-body space-y-6">
                    @if(!empty($recit->premium))
                        <p class="first-letter:float-left first-letter:mr-3 first-letter:text-5xl first-letter:leading-none first-letter:font-serif first-letter:text-[var(--cb-forest)] dark:first-letter:text-[#E5BA4E]">
                            {{ $recit->paragraphes[0] ?? '' }}
                        </p>

                        @if(isset($recit->paragraphes[1]))
                            <p class="select-none blur-[4px] opacity-50 pointer-events-none" aria-hidden="true">
                                {{ $recit->paragraphes[1] }}
                            </p>
                        @endif

                        <div class="rounded-2xl bg-[var(--cb-surface)] border border-[#C99A2E]/45 p-8 text-center shadow-[var(--cb-shadow-sm)] space-y-4 my-6">
                            <div class="w-11 h-11 rounded-full bg-[#E5BA4E]/20 text-[#C99A2E] flex items-center justify-center mx-auto">
                                <i class="fas fa-crown"></i>
                            </div>
                            <p class="cb-eyebrow justify-center">Édition Premium · {{ $recit->prix ?? '1 500 FCFA' }}</p>
                            <h2 class="cb-serif text-3xl text-[var(--cb-ink)] !mt-1">Poursuivez la lecture intégrale</h2>
                            <p class="text-sm text-[var(--cb-muted)] max-w-md mx-auto">
                                Débloquez ce dossier complet, ses archives photo/vidéo et soutenez directement nos auteurs.
                            </p>
                            <div class="flex flex-wrap justify-center gap-3 pt-2">
                                @auth
                                    <a href="{{ route('contenus.index', ['premium' => 1]) }}" class="cb-btn cb-btn--gold">
                                        <i class="fas fa-unlock-alt text-xs"></i> Accéder aux dossiers Premium
                                    </a>
                                @else
                                    <a href="{{ route('login') }}" class="cb-btn cb-btn--gold">
                                        <i class="fas fa-lock text-xs"></i> Se connecter pour débloquer
                                    </a>
                                    <a href="{{ route('register') }}" class="cb-btn cb-btn--ghost">Créer un compte</a>
                                @endauth
                            </div>
                        </div>
                    @else
                        @foreach($recit->paragraphes as $index => $paragraphe)
                            <p class="{{ $index === 0 ? 'first-letter:float-left first-letter:mr-3 first-letter:text-5xl first-letter:leading-none first-letter:font-serif first-letter:text-[var(--cb-forest)] dark:first-letter:text-[#E5BA4E]' : '' }}">
                                {{ $paragraphe }}
                            </p>
                            @if($index === 1 && !empty($recit->citation))
                                <blockquote>
                                    « {{ $recit->citation }} »
                                </blockquote>
                            @endif
                        @endforeach
                    @endif
                </div>

                {{-- Galerie Médias associés --}}
                @if(!empty($recit->medias))
                    <section class="pt-8 border-t border-[var(--cb-line)]">
                        <div class="mb-5">
                            <p class="cb-eyebrow mb-1">Archives multimédias</p>
                            <h2 class="cb-serif text-3xl text-[var(--cb-ink)]">Images &amp; vidéos <em>associées</em></h2>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            @foreach($recit->medias as $media)
                                <figure class="cb-card">
                                    <div class="relative aspect-[16/10] bg-black overflow-hidden">
                                        @if($media['type'] === 'video')
                                            <video controls playsinline preload="metadata" poster="{{ $media['poster'] ?? '' }}" class="w-full h-full object-cover">
                                                <source src="{{ $media['src'] }}" type="video/webm">
                                            </video>
                                            <span class="cb-card__tag pointer-events-none"><i class="fas fa-video mr-1"></i>Vidéo</span>
                                        @else
                                            <img src="{{ $media['src'] }}" alt="{{ $media['titre'] }}" class="w-full h-full object-cover" loading="lazy">
                                            <span class="cb-card__tag"><i class="fas fa-camera mr-1"></i>Photographie</span>
                                        @endif
                                    </div>
                                    <figcaption class="p-4 bg-[var(--cb-surface)]">
                                        <div class="cb-serif text-xl text-[var(--cb-ink)]">{{ $media['titre'] }}</div>
                                        @if(!empty($media['caption']))
                                            <p class="text-xs text-[var(--cb-muted)] mt-1 leading-relaxed">{{ $media['caption'] }}</p>
                                        @endif
                                    </figcaption>
                                </figure>
                            @endforeach
                        </div>
                    </section>
                @endif
            </div>

            {{-- Colonne latérale sticky (Repères & Auteur) --}}
            <aside class="lg:col-span-4 space-y-6 lg:sticky lg:top-24">
                {{-- Fiche Repères --}}
                <div class="rounded-2xl bg-[var(--cb-surface)] border border-[var(--cb-line)] p-6 shadow-[var(--cb-shadow-sm)] space-y-4">
                    <h2 class="cb-serif text-2xl text-[var(--cb-ink)]">En bref</h2>
                    <dl class="divide-y divide-[var(--cb-line)] text-sm">
                        <div class="flex justify-between py-2.5">
                            <dt class="text-[var(--cb-muted)]">Format</dt>
                            <dd class="font-semibold text-[var(--cb-ink)]">{{ $recit->categorie }}</dd>
                        </div>
                        <div class="flex justify-between py-2.5">
                            <dt class="text-[var(--cb-muted)]">Territoire</dt>
                            <dd class="font-semibold text-[var(--cb-ink)]">{{ $recit->region }}</dd>
                        </div>
                        <div class="flex justify-between py-2.5">
                            <dt class="text-[var(--cb-muted)]">Lecture</dt>
                            <dd class="font-semibold text-[var(--cb-ink)]">{{ $recit->lecture }}</dd>
                        </div>
                        <div class="flex justify-between py-2.5">
                            <dt class="text-[var(--cb-muted)]">Consultations</dt>
                            <dd class="font-semibold text-[var(--cb-ink)] tabular-nums">{{ number_format($recit->vues, 0, ',', ' ') }}</dd>
                        </div>
                        <div class="flex justify-between py-2.5">
                            <dt class="text-[var(--cb-muted)]">Accès</dt>
                            <dd class="font-semibold {{ !empty($recit->premium) ? 'text-[#C99A2E]' : 'text-[var(--cb-forest)] dark:text-[#E5BA4E]' }}">
                                {{ !empty($recit->premium) ? 'Premium (' . ($recit->prix ?? '1 500 FCFA') . ')' : 'Libre & gratuit' }}
                            </dd>
                        </div>
                    </dl>
                </div>

                {{-- Carte Auteur --}}
                <div class="rounded-2xl bg-[var(--cb-surface)] border border-[var(--cb-line)] p-6 shadow-[var(--cb-shadow-sm)] space-y-4">
                    <div class="flex items-center gap-3.5">
                        <img src="{{ asset($recit->auteur_photo) }}" alt="{{ $recit->auteur }}" class="w-12 h-12 rounded-full object-cover border-2 border-[var(--cb-gold)] shrink-0">
                        <div class="min-w-0">
                            <div class="text-[11px] uppercase tracking-wider text-[var(--cb-muted)]">Auteur</div>
                            <div class="cb-serif text-xl text-[var(--cb-ink)] truncate">{{ $recit->auteur }}</div>
                        </div>
                    </div>
                    <a href="{{ route('showcase.auteur', $recit->auteur_slug) }}" class="cb-btn cb-btn--sm cb-btn--ghost w-full">
                        Voir le profil de l’auteur <i class="fas fa-arrow-right text-[11px]"></i>
                    </a>
                </div>

                <a href="{{ route('contenus.index') }}" class="cb-btn cb-btn--primary w-full">
                    <i class="fas fa-arrow-left text-xs"></i> Retour au journal
                </a>
            </aside>
        </div>
    </div>
</article>

{{-- À lire ensuite --}}
<section class="cb-section cb-section--alt">
    <div class="cb-container">
        <div class="cb-section-head">
            <div>
                <p class="cb-eyebrow">Poursuivre la lecture</p>
                <h2>Autres récits <em>du Bénin.</em></h2>
            </div>
            <a href="{{ route('contenus.index') }}" class="cb-read-link">Tout le journal <i class="fas fa-arrow-right text-xs"></i></a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-7">
            @foreach($related as $item)
                <article class="cb-card">
                    <a href="{{ route('showcase.recit', $item->slug) }}" class="cb-card__media block">
                        <img src="{{ asset($item->image) }}" alt="{{ $item->titre }}" loading="lazy">
                        <span class="cb-card__tag">{{ $item->categorie }}</span>
                        @if(!empty($item->premium))
                            <span class="cb-card__premium"><i class="fas fa-crown mr-1"></i>Premium</span>
                        @endif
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
                            <span class="text-xs text-[var(--cb-muted)]">{{ $item->auteur }}</span>
                            <a href="{{ route('showcase.recit', $item->slug) }}" class="cb-read-link">Lire <i class="fas fa-arrow-right text-[11px]"></i></a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endsection
