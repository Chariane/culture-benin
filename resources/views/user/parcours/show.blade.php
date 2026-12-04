@extends('layouts.app')

@section('title', $parcour->titre . ' — Parcours Danxomè')

@section('content')
<div class="cb-journey-page">
    <section class="cb-journey-hero">
        <div class="cb-container">
            <nav class="flex flex-wrap items-center gap-2 text-xs text-white/70 mb-7" aria-label="Fil d’Ariane">
                <a href="{{ route('home') }}" class="hover:text-[#E5BA4E]">Accueil</a><span aria-hidden="true">/</span>
                <a href="{{ route('parcours.index') }}" class="hover:text-[#E5BA4E]">Parcours culturels</a><span aria-hidden="true">/</span>
                <span class="text-white">{{ $parcour->region->nom_region }}</span>
            </nav>
            <p class="cb-journey-hero__eyebrow">Parcours culturel · {{ $parcour->region->nom_region }}</p>
            <h1>{{ $parcour->titre }}</h1>
            <p class="cb-journey-hero__intro">{{ $parcour->accroche ?: Str::limit(strip_tags($parcour->description), 320) }}</p>
            <div class="cb-journey-facts">
                <span class="cb-journey-fact"><i class="far fa-clock" aria-hidden="true"></i>{{ $parcour->duree_label }}</span>
                <span class="cb-journey-fact"><i class="fas fa-map-signs" aria-hidden="true"></i>{{ $parcour->etapes->count() }} étapes</span>
                @if($parcour->point_depart)<span class="cb-journey-fact"><i class="fas fa-location-arrow" aria-hidden="true"></i>Départ : {{ $parcour->point_depart }}</span>@endif
            </div>
        </div>
    </section>

    <section class="cb-journey-body cb-container">
        <div class="cb-journey-layout">
            <div>
                <div class="cb-section-head mb-6">
                    <div><p class="cb-eyebrow">Votre fil de visite</p><h2>Les étapes <em>du parcours.</em></h2></div>
                    <span class="text-xs text-[var(--cb-muted)]">Horaires et durées indicatifs</span>
                </div>

                <div class="cb-journey-timeline">
                    @foreach($parcour->etapes as $index => $etape)
                        @php
                            $mapQuery = !is_null($etape->latitude) && !is_null($etape->longitude)
                                ? $etape->latitude . ',' . $etape->longitude
                                : trim(($etape->adresse ?: $etape->lieu) . ', ' . $parcour->region->nom_region . ', Bénin');
                            $durationHours = intdiv((int) $etape->duree_minutes, 60);
                            $durationRemainder = (int) $etape->duree_minutes % 60;
                            $durationLabel = $durationHours > 0 ? $durationHours . ' h' . ($durationRemainder ? ' ' . $durationRemainder . ' min' : '') : $durationRemainder . ' min';
                            $categoryLabel = ['visite' => 'Visite', 'rencontre' => 'Rencontre', 'activite' => 'À vivre', 'repas' => 'Pause gourmande', 'pause' => 'Temps libre'][$etape->categorie] ?? 'Étape';
                        @endphp
                        <article class="cb-journey-stop">
                            <span class="cb-journey-stop__marker" aria-label="Étape {{ $index + 1 }}">{{ sprintf('%02d', $index + 1) }}</span>
                            <div class="cb-journey-stop__card">
                                <div class="cb-journey-stop__meta">
                                    <span class="cb-journey-stop__kind">{{ $categoryLabel }}</span>
                                    @if($etape->heure_debut)<span class="cb-journey-stop__time"><i class="far fa-clock mr-1" aria-hidden="true"></i>{{ substr((string) $etape->heure_debut, 0, 5) }}</span>@endif
                                    <span class="cb-journey-stop__time">{{ $durationLabel }}</span>
                                </div>
                                <h2>{{ $etape->titre }}</h2>
                                <p class="cb-journey-stop__place"><i class="fas fa-map-marker-alt mr-1" aria-hidden="true"></i>{{ $etape->lieu }}</p>
                                @if($etape->adresse)<p class="cb-journey-stop__address">{{ $etape->adresse }}</p>@endif
                                <p class="cb-journey-stop__description">{{ $etape->description }}</p>
                                @if(filled($etape->lieu) || filled($etape->adresse) || (!is_null($etape->latitude) && !is_null($etape->longitude)))
                                    <div class="cb-embedded-map cb-embedded-map--journey">
                                        <div class="cb-embedded-map__heading"><i class="fas fa-location-dot" aria-hidden="true"></i><span>Repère de l’étape</span></div>
                                        <iframe
                                            src="https://maps.google.com/maps?q={{ rawurlencode($mapQuery) }}&amp;output=embed"
                                            title="Carte de {{ $etape->lieu }} — {{ $parcour->region->nom_region }}"
                                            loading="lazy"
                                            referrerpolicy="no-referrer-when-downgrade"
                                            allowfullscreen></iframe>
                                    </div>
                                @endif
                                <div class="cb-journey-stop__actions">
                                    @if($etape->contenu)
                                        <a href="{{ route('contenus.show', $etape->contenu) }}"><i class="fas fa-book-open" aria-hidden="true"></i>Lire : {{ Str::limit($etape->contenu->titre, 46) }}</a>
                                    @endif
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>

            <aside class="cb-journey-aside">
                @if($parcour->point_depart)
                    <section class="cb-journey-note cb-journey-note--start">
                        <h2><i class="fas fa-location-arrow text-[var(--cb-gold)] mr-2" aria-hidden="true"></i>Avant de partir</h2>
                        <p><strong class="text-[var(--cb-ink)]">Point de départ</strong><br>{{ $parcour->point_depart }}</p>
                    </section>
                @endif

                @if($parcour->conseils_pratiques)
                    <section class="cb-journey-note">
                        <h2><i class="fas fa-lightbulb text-[var(--cb-gold)] mr-2" aria-hidden="true"></i>Conseils pratiques</h2>
                        <p>{{ $parcour->conseils_pratiques }}</p>
                    </section>
                @endif

                <section class="cb-journey-note cb-journey-no-print">
                    <h2>Garder le parcours</h2>
                    <p>Emportez cet itinéraire avec vous ou partagez-le avec vos compagnons de visite.</p>
                    <div class="cb-journey-note__actions">
                        <button type="button" onclick="window.print()"><i class="fas fa-print" aria-hidden="true"></i>Imprimer le parcours</button>
                        <button type="button" data-share-journey><i class="fas fa-share-alt" aria-hidden="true"></i>Partager</button>
                    </div>
                    <p class="text-xs mt-2" data-share-status role="status" aria-live="polite"></p>
                </section>

                @php
                    $relatedContents = $parcour->etapes->pluck('contenu')->filter();
                @endphp
                @if($relatedContents->isNotEmpty())
                    <section class="cb-journey-note">
                        <h2>À lire en chemin</h2>
                        @foreach($relatedContents as $content)
                            @php $thumb = $content->medias->first(fn ($media) => $media->category === 'image'); @endphp
                            <a class="cb-journey-related" href="{{ route('contenus.show', $content) }}">
                                <img src="{{ $thumb?->url ?? asset('images/culture-beninoise.jpg') }}" alt="" loading="lazy">
                                <span><strong>{{ $content->titre }}</strong><small>{{ $content->type->nom_contenu ?? 'Récit' }}</small></span>
                            </a>
                        @endforeach
                    </section>
                @endif

                <a href="{{ route('regions.show', $parcour->region) }}" class="cb-btn cb-btn--ghost w-full"><i class="fas fa-map mr-2" aria-hidden="true"></i>Explorer {{ $parcour->region->nom_region }}</a>
            </aside>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
document.querySelector('[data-share-journey]')?.addEventListener('click', async () => {
    const data = { title: @json($parcour->titre), text: @json($parcour->accroche ?: $parcour->description), url: window.location.href };
    const status = document.querySelector('[data-share-status]');
    try {
        if (navigator.share) await navigator.share(data);
        else { await navigator.clipboard.writeText(data.url); if (status) status.textContent = 'Lien copié. Vous pouvez le partager.'; }
    } catch (error) {
        if (error.name !== 'AbortError' && status) status.textContent = 'Le partage n’a pas abouti. Copiez le lien depuis la barre d’adresse.';
    }
});
</script>
@endpush
