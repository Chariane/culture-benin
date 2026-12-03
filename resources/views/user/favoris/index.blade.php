@extends('layouts.app')

@section('title', 'Mes favoris - Danxomè')

@section('content')
<main class="cb-public-section favorites-page py-10 sm:py-14">
    <div class="cb-container space-y-9">
        <header class="favorites-hero">
            <div class="favorites-hero__copy">
                <p class="cb-eyebrow cb-eyebrow--light">Votre carnet culturel</p>
                <h1 class="cb-serif">Mes favoris<span>.</span></h1>
                <p>Retrouvez facilement les récits que vous avez enregistrés pour les lire plus tard.</p>
            </div>
            <div class="favorites-hero__mark" aria-hidden="true">
                <i class="fas fa-bookmark"></i>
            </div>
        </header>

        <section class="favorites-stats" aria-label="Résumé de vos favoris">
            <article class="favorites-stat favorites-stat--total">
                <span class="favorites-stat__icon"><i class="fas fa-bookmark" aria-hidden="true"></i></span>
                <div><strong>{{ $stats['total'] }}</strong><span>Enregistrés</span></div>
            </article>
            <article class="favorites-stat">
                <span class="favorites-stat__icon"><i class="fas fa-file-alt" aria-hidden="true"></i></span>
                <div><strong>{{ $stats['par_type']['articles'] }}</strong><span>Articles</span></div>
            </article>
            <article class="favorites-stat">
                <span class="favorites-stat__icon"><i class="fas fa-camera" aria-hidden="true"></i></span>
                <div><strong>{{ $stats['par_type']['photos'] }}</strong><span>Photos</span></div>
            </article>
            <article class="favorites-stat">
                <span class="favorites-stat__icon"><i class="fas fa-video" aria-hidden="true"></i></span>
                <div><strong>{{ $stats['par_type']['videos'] }}</strong><span>Vidéos</span></div>
            </article>
        </section>

        <form action="{{ route('favoris.index') }}" method="GET" class="favorites-filter">
            <label for="favorite-type" class="sr-only">Filtrer les favoris par format</label>
            <select id="favorite-type" name="type">
                <option value="">Tous les formats</option>
                @foreach($typesDisponibles as $type)
                    <option value="{{ $type->id_type_contenu }}" {{ request('type') == $type->id_type_contenu ? 'selected' : '' }}>
                        {{ $type->nom_contenu }}
                    </option>
                @endforeach
            </select>
            <div class="favorites-filter__actions">
                <button type="submit" class="cb-btn cb-btn--primary"><i class="fas fa-filter" aria-hidden="true"></i> Filtrer</button>
                @if(request()->filled('type'))
                    <a href="{{ route('favoris.index') }}" class="cb-btn cb-btn--ghost">Effacer le filtre</a>
                @endif
            </div>
        </form>

        <section aria-labelledby="favorite-list-title">
            <div class="cb-section-head favorites-section-head">
                <div>
                    <p class="cb-eyebrow">À retrouver</p>
                    <h2 id="favorite-list-title">Votre sélection<em>.</em></h2>
                </div>
                <p class="favorites-result-count">{{ $favoris->total() }} contenu{{ $favoris->total() > 1 ? 's' : '' }} enregistré{{ $favoris->total() > 1 ? 's' : '' }}</p>
            </div>

            @if($favoris->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                    @foreach($favoris as $favori)
                        @php
                            $contenu = $favori->contenu;
                            $visuel = $contenu?->medias?->first(fn ($media) => $media->category === 'image');
                            $typeNom = $contenu?->type?->nom_contenu ?? 'Récit culturel';
                        @endphp

                        @if($contenu)
                            <article class="cb-card favorites-card" id="favorite-{{ $contenu->id_contenu }}">
                                <a href="{{ route('contenus.show', $contenu) }}" class="cb-card__media block">
                                    @if($visuel)
                                        <img src="{{ $visuel->url }}" alt="{{ $visuel->description ?: $contenu->titre }}" loading="lazy">
                                    @else
                                        <div class="favorites-card__placeholder" aria-hidden="true">
                                            <i class="{{ getTypeIcon($typeNom) }}"></i>
                                        </div>
                                    @endif
                                    <span class="cb-card__tag"><i class="{{ getTypeIcon($typeNom) }} mr-1" aria-hidden="true"></i>{{ $typeNom }}</span>
                                    @if($contenu->premium)
                                        <span class="cb-card__premium"><i class="fas fa-crown mr-1" aria-hidden="true"></i>Premium</span>
                                    @endif
                                    <span class="favorites-card__saved" title="Enregistré dans vos favoris">
                                        <i class="fas fa-bookmark" aria-hidden="true"></i>
                                    </span>
                                </a>

                                <div class="cb-card__body">
                                    <div class="cb-card__meta">
                                        <span>{{ $contenu->region?->nom_region ?? 'Bénin' }}</span>
                                        <span>{{ $favori->date_ajout?->format('d/m/Y') ?? 'Date inconnue' }}</span>
                                    </div>
                                    <h3 class="cb-card__title">
                                        <a href="{{ route('contenus.show', $contenu) }}">{{ $contenu->titre }}</a>
                                    </h3>
                                    <p class="cb-card__excerpt">{{ Str::limit(strip_tags($contenu->texte ?? ''), 125) ?: 'Découvrez ce contenu culturel.' }}</p>

                                    @if($contenu->auteur)
                                        <div class="favorites-card__author">
                                            @if($contenu->auteur->photo)
                                                <img src="{{ $contenu->auteur->photo_url }}" alt="" loading="lazy">
                                            @else
                                                <span class="favorites-card__avatar" aria-hidden="true">{{ strtoupper(substr($contenu->auteur->prenom ?? $contenu->auteur->nom ?? 'D', 0, 1)) }}</span>
                                            @endif
                                            <span>{{ $contenu->auteur->prenom }} {{ $contenu->auteur->nom }}</span>
                                        </div>
                                    @endif

                                    <div class="cb-card__footer favorites-card__footer">
                                        <span class="favorites-card__date"><i class="fas fa-calendar-alt" aria-hidden="true"></i> Ajouté {{ $favori->date_ajout?->diffForHumans() ?? 'à vos favoris' }}</span>
                                        <div class="favorites-card__actions">
                                            <a href="{{ route('contenus.show', $contenu) }}" class="cb-read-link">Lire <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
                                            <button type="button" onclick="toggleFavori({{ $contenu->id_contenu }}, this)" class="favorites-remove" aria-label="Retirer {{ $contenu->titre }} des favoris" title="Retirer des favoris">
                                                <i class="fas fa-bookmark" aria-hidden="true"></i><span>Retirer</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </article>
                        @endif
                    @endforeach
                </div>

                @if($favoris->hasPages())
                    <div class="pt-8">{{ $favoris->withQueryString()->links() }}</div>
                @endif
            @else
                <div class="favorites-empty">
                    <span class="favorites-empty__icon"><i class="far fa-bookmark" aria-hidden="true"></i></span>
                    <p class="cb-eyebrow">Votre carnet est prêt</p>
                    <h3 class="cb-serif">Aucun favori pour le moment</h3>
                    <p>Utilisez le signet sur une publication pour la garder à portée de main. Le cœur sert aux appréciations ; le signet sert à enregistrer.</p>
                    <a href="{{ route('contenus.index') }}" class="cb-btn cb-btn--primary"><i class="fas fa-compass" aria-hidden="true"></i> Explorer les récits</a>
                </div>
            @endif
        </section>
    </div>
</main>

<script>
async function toggleFavori(contenuId, button) {
    if (button.disabled) return;
    button.disabled = true;

    try {
        const response = await fetch(@json(route('favoris.toggle')), {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ id_contenu: contenuId })
        });
        const data = await response.json();

        if (!response.ok || !data.success) throw new Error(data.message || 'Impossible de retirer ce favori.');

        const card = document.getElementById(`favorite-${contenuId}`);
        card?.remove();
        window.location.reload();
    } catch (error) {
        button.disabled = false;
        window.alert(error.message || 'Une erreur est survenue.');
    }
}
</script>

<style>
.favorites-page { min-height: 70vh; }
.favorites-hero {
    position: relative; display: flex; align-items: center; justify-content: space-between; gap: 24px;
    min-height: 230px; padding: clamp(28px, 5vw, 56px); overflow: hidden; border-radius: 28px;
    color: #fff; background: radial-gradient(circle at 90% 15%, rgba(229,186,78,.24), transparent 28%), linear-gradient(115deg, #0D2E22, #184D39);
    box-shadow: var(--cb-shadow-md);
}
.favorites-hero::after { content: ''; position: absolute; width: 340px; height: 340px; right: 8%; bottom: -265px; border: 1px solid rgba(255,255,255,.14); border-radius: 50%; pointer-events: none; }
.favorites-hero__copy { position: relative; z-index: 1; max-width: 670px; }
.favorites-hero .cb-eyebrow { color: #E5BA4E; }
.favorites-hero h1 { margin: 12px 0; color: #fff; font-size: clamp(2.5rem, 5vw, 4rem); line-height: 1; letter-spacing: -.04em; }
.favorites-hero h1 span { color: #E5BA4E; }
.favorites-hero__copy > p:last-child { max-width: 560px; margin: 0; color: rgba(255,255,255,.78); line-height: 1.7; }
.favorites-hero__mark { display: grid; place-items: center; width: 112px; height: 112px; border: 1px solid rgba(255,255,255,.24); border-radius: 30px; color: #E5BA4E; background: rgba(255,255,255,.08); font-size: 2.6rem; transform: rotate(6deg); }
.favorites-stats { display: grid; grid-template-columns: repeat(4, minmax(0,1fr)); gap: 14px; }
.favorites-stat { display: flex; align-items: center; gap: 14px; min-height: 106px; padding: 20px; border: 1px solid var(--cb-line); border-radius: 18px; background: var(--cb-surface); box-shadow: var(--cb-shadow-sm); }
.favorites-stat__icon { display: grid; place-items: center; flex: 0 0 46px; width: 46px; height: 46px; border-radius: 14px; color: var(--cb-forest); background: var(--cb-surface-alt); }
.favorites-stat--total .favorites-stat__icon { color: var(--cb-gold); background: color-mix(in srgb, var(--cb-gold) 16%, var(--cb-surface)); }
.favorites-stat strong,.favorites-stat span:last-child { display: block; }
.favorites-stat strong { color: var(--cb-ink); font-size: 1.55rem; line-height: 1.15; }
.favorites-stat div > span { margin-top: 4px; color: var(--cb-muted); font-size: .8rem; }
.favorites-filter { display: flex; align-items: center; justify-content: space-between; gap: 16px; padding: 18px; border: 1px solid var(--cb-line-strong); border-radius: 20px; border-top: 4px solid var(--cb-gold); background: var(--cb-surface); box-shadow: var(--cb-shadow-sm); }
.favorites-filter select { min-width: min(100%, 330px); padding: 12px 14px; border: 1px solid var(--cb-line-strong); border-radius: 12px; outline: none; color: var(--cb-ink); background: var(--cb-paper); }
.favorites-filter select:focus { border-color: var(--cb-forest); box-shadow: 0 0 0 3px color-mix(in srgb, var(--cb-forest) 14%, transparent); }
.favorites-filter__actions { display: flex; flex-wrap: wrap; gap: 10px; }
.favorites-section-head { margin-bottom: 24px; }
.favorites-section-head h2 em { margin-left: 4px; color: var(--cb-gold); }
.favorites-result-count { margin: 0 0 4px; color: var(--cb-muted); font-size: .86rem; }
.favorites-card .cb-card__media { aspect-ratio: 16 / 10; }
.favorites-card__placeholder { display: grid; place-items: center; width: 100%; height: 100%; color: var(--cb-forest); background: radial-gradient(circle at 80% 10%, color-mix(in srgb, var(--cb-gold) 24%, transparent), transparent 35%), linear-gradient(135deg, var(--cb-surface-alt), var(--cb-paper)); font-size: 3rem; }
html.dark .favorites-card__placeholder { color: var(--cb-gold-bright); }
.favorites-card__saved { position: absolute; top: 12px; right: 12px; display: grid; place-items: center; width: 34px; height: 34px; border-radius: 50%; color: #fff; background: var(--cb-forest); box-shadow: 0 4px 14px rgba(0,0,0,.2); }
.favorites-card__author { display: flex; align-items: center; gap: 9px; margin: 0 0 14px; color: var(--cb-ink-soft); font-size: .78rem; font-weight: 600; }
.favorites-card__author img,.favorites-card__avatar { display: grid; place-items: center; width: 30px; height: 30px; border-radius: 50%; object-fit: cover; color: var(--cb-forest); background: var(--cb-surface-alt); }
.favorites-card__footer { align-items: center; gap: 12px; }
.favorites-card__date { color: var(--cb-muted); font-size: .7rem; }
.favorites-card__date i { margin-right: 4px; color: var(--cb-gold); }
.favorites-card__actions { display: flex; align-items: center; gap: 14px; }
.favorites-remove { display: inline-flex; align-items: center; gap: 6px; padding: 7px 10px; border: 1px solid var(--cb-line-strong); border-radius: 10px; color: var(--cb-forest); background: transparent; font-size: .72rem; font-weight: 700; transition: .2s ease; }
.favorites-remove:hover { color: #fff; border-color: var(--cb-clay); background: var(--cb-clay); }
.favorites-remove:disabled { opacity: .55; cursor: wait; }
html.dark .favorites-remove { color: var(--cb-gold-bright); }
.favorites-empty { display: grid; justify-items: center; padding: clamp(36px, 7vw, 76px) 24px; border: 1px dashed var(--cb-line-strong); border-radius: 24px; text-align: center; background: var(--cb-surface); }
.favorites-empty__icon { display: grid; place-items: center; width: 68px; height: 68px; margin-bottom: 20px; border-radius: 22px; color: var(--cb-gold); background: var(--cb-gold-soft); font-size: 1.5rem; }
html.dark .favorites-empty__icon { background: rgba(229,186,78,.12); }
.favorites-empty h3 { margin: 8px 0; color: var(--cb-ink); font-size: clamp(1.6rem, 3vw, 2.2rem); }
.favorites-empty > p:not(.cb-eyebrow) { max-width: 540px; margin: 0 0 22px; color: var(--cb-muted); line-height: 1.7; }
@media (max-width: 760px) { .favorites-stats { grid-template-columns: repeat(2,minmax(0,1fr)); } .favorites-filter { align-items: stretch; flex-direction: column; } .favorites-filter select { width: 100%; } .favorites-filter__actions > * { flex: 1; justify-content: center; } }
@media (max-width: 480px) { .favorites-hero { min-height: 200px; padding: 26px 22px; } .favorites-hero__mark { width: 58px; height: 58px; flex: 0 0 58px; border-radius: 17px; font-size: 1.4rem; } .favorites-stats { gap: 10px; } .favorites-stat { min-height: 88px; padding: 13px 12px; gap: 10px; } .favorites-stat__icon { flex-basis: 38px; width: 38px; height: 38px; border-radius: 12px; } .favorites-stat strong { font-size: 1.25rem; } .favorites-card__footer { align-items: flex-start; flex-direction: column; } }
</style>
@endsection
