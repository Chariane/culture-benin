@extends('layouts.app')

@section('title', 'Ma bibliothèque - Danxomè')

@section('styles')
<style>
    .reader-library {
        --library-card: var(--cb-surface);
        --library-soft: var(--cb-surface-alt);
        --library-line: var(--cb-line);
        color: var(--cb-ink);
        font-family: var(--cb-font-sans);
    }
    .reader-library h1,
    .reader-library h2,
    .reader-library h3 { color: var(--cb-ink); font-family: var(--cb-font-serif); }
    .library-heading { padding: clamp(1.4rem, 4vw, 2.5rem); border: 1px solid var(--library-line); border-radius: 1.35rem; background: var(--library-card); box-shadow: var(--cb-shadow-sm); }
    .library-eyebrow { color: var(--cb-clay); font-size: .7rem; font-weight: 800; letter-spacing: .14em; text-transform: uppercase; }
    html.dark .library-eyebrow { color: var(--cb-gold-bright); }
    .library-heading h1 { margin-top: .45rem; font-size: clamp(2rem, 4vw, 3rem); line-height: 1.08; }
    .library-heading p { max-width: 44rem; margin-top: .7rem; color: var(--cb-muted); }
    .library-summary { display: flex; flex-wrap: wrap; gap: .6rem; margin-top: 1.2rem; }
    .library-summary span { display: inline-flex; align-items: center; gap: .45rem; border: 1px solid var(--library-line); border-radius: 999px; padding: .5rem .75rem; color: var(--cb-ink-soft); background: var(--cb-paper); font-size: .78rem; font-weight: 700; }
    .library-summary i { color: var(--cb-gold); }
    .library-section { margin-top: clamp(2.2rem, 5vw, 3.5rem); }
    .library-section-heading { display: flex; align-items: end; justify-content: space-between; gap: 1rem; margin-bottom: 1.1rem; }
    .library-section-heading h2 { font-size: clamp(1.45rem, 3vw, 2rem); line-height: 1.15; }
    .library-section-heading p { margin-top: .35rem; color: var(--cb-muted); font-size: .88rem; }
    .library-count { flex: 0 0 auto; color: var(--cb-muted); font-size: .8rem; }
    .library-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 1rem; }
    .library-card { min-width: 0; overflow: hidden; border: 1px solid var(--library-line); border-radius: 1rem; color: var(--cb-ink); background: var(--library-card); box-shadow: var(--cb-shadow-sm); transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease; }
    .library-card:hover { transform: translateY(-3px); border-color: var(--cb-gold); box-shadow: var(--cb-shadow-md); }
    .library-card__image { position: relative; display: grid; place-items: center; height: 180px; overflow: hidden; color: var(--cb-forest); background: var(--library-soft); }
    .library-card__image img { width: 100%; height: 100%; object-fit: cover; transition: transform .35s ease; }
    .library-card:hover .library-card__image img { transform: scale(1.035); }
    .library-card__image > svg { width: 2rem; height: 2rem; color: var(--cb-gold); }
    .library-card__body { padding: 1rem; }
    .library-card__meta { display: flex; align-items: center; justify-content: space-between; gap: .5rem; color: var(--cb-muted); font-size: .7rem; }
    .library-card__type { color: var(--cb-clay); font-size: .65rem; font-weight: 800; letter-spacing: .1em; text-transform: uppercase; }
    html.dark .library-card__type { color: var(--cb-gold-bright); }
    .library-card h3 { display: -webkit-box; overflow: hidden; min-height: 2.7em; margin-top: .55rem; font-size: 1.12rem; line-height: 1.35; -webkit-box-orient: vertical; -webkit-line-clamp: 2; }
    .library-card__author { overflow: hidden; margin-top: .4rem; color: var(--cb-muted); font-size: .78rem; text-overflow: ellipsis; white-space: nowrap; }
    .library-card__link { display: inline-flex; align-items: center; gap: .45rem; margin-top: .9rem; color: var(--cb-forest); font-size: .78rem; font-weight: 800; }
    html.dark .library-card__link { color: var(--cb-gold-bright); }
    .library-empty { grid-column: 1 / -1; padding: clamp(1.5rem, 4vw, 2.5rem); border: 1px dashed var(--cb-line-strong); border-radius: 1rem; text-align: center; background: var(--library-card); }
    .library-empty svg { width: 2rem; height: 2rem; margin: 0 auto .8rem; color: var(--cb-gold); }
    .library-empty h3 { font-size: 1.2rem; }
    .library-empty p { max-width: 34rem; margin: .45rem auto 0; color: var(--cb-muted); font-size: .88rem; }
    .library-empty a { display: inline-flex; align-items: center; gap: .45rem; margin-top: 1rem; border-radius: 999px; padding: .65rem .95rem; color: #fff; background: var(--cb-forest); font-size: .8rem; font-weight: 700; }
    html.dark .library-empty a { color: #101813; background: var(--cb-gold-bright); }
    .library-pagination { margin-top: 1.2rem; }
    .library-pagination nav span,
    .library-pagination nav a { border-color: var(--library-line) !important; color: var(--cb-ink-soft) !important; background: var(--library-card) !important; }
    .library-pagination nav a:hover { color: var(--cb-forest) !important; background: var(--library-soft) !important; }
    html.dark .library-pagination nav a:hover { color: var(--cb-gold-bright) !important; }
    .library-goal-backdrop[hidden] { display: none; }
    .library-goal-backdrop { position: fixed; inset: 0; z-index: 200; display: grid; place-items: center; padding: 1rem; background: rgba(7, 29, 21, .62); backdrop-filter: blur(5px); }
    .library-goal-dialog { width: min(100%, 440px); padding: clamp(1.25rem, 4vw, 2rem); color: var(--cb-ink); background: var(--cb-surface); border: 1px solid var(--cb-line-strong); border-radius: 1.35rem; box-shadow: var(--cb-shadow-lg); }
    .library-goal-dialog h2 { margin: .3rem 0 .45rem; font-size: 1.55rem; line-height: 1.2; }
    .library-goal-dialog p { color: var(--cb-muted); font-size: .9rem; }
    .library-goal-dialog label { display: block; margin: 1rem 0 .4rem; color: var(--cb-ink-soft); font-size: .82rem; font-weight: 700; }
    .library-goal-dialog input { width: 100%; min-height: 46px; padding: .65rem .8rem; color: var(--cb-ink); background: var(--cb-paper); border: 1px solid var(--cb-line-strong); border-radius: .7rem; }
    .library-goal-dialog input:focus { outline: 3px solid color-mix(in srgb, var(--cb-gold) 28%, transparent); border-color: var(--cb-gold); }
    .library-goal-actions { display: flex; justify-content: flex-end; gap: .65rem; margin-top: 1.4rem; }
    .library-goal-actions button { min-height: 42px; padding: .6rem 1rem; border-radius: 999px; font-size: .85rem; font-weight: 700; }
    .library-goal-cancel { color: var(--cb-ink-soft); background: var(--cb-surface-alt); border: 1px solid var(--cb-line); }
    .library-goal-save { color: #fff; background: var(--cb-forest); }
    html.dark .library-goal-save { color: #101813; background: var(--cb-gold-bright); }
    .library-goal-save:disabled { opacity: .6; cursor: wait; }
    .library-goal-error { min-height: 1.2rem; margin-top: .65rem; color: var(--cb-clay) !important; font-size: .8rem !important; }
    .library-goals { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 1rem; }
    .library-goal-card { padding: 1.2rem; border: 1px solid var(--library-line); border-radius: 1rem; background: var(--library-card); }
    .library-goal-card__top { display: flex; align-items: start; justify-content: space-between; gap: .8rem; }
    .library-goal-card h3 { font-size: 1rem; }
    .library-goal-value { color: var(--cb-forest); font-size: 1.25rem; font-weight: 800; white-space: nowrap; }
    html.dark .library-goal-value { color: var(--cb-gold-bright); }
    .library-goal-card p { margin-top: .3rem; color: var(--cb-muted); font-size: .78rem; }
    .library-progress { height: 7px; margin-top: 1rem; overflow: hidden; border-radius: 999px; background: var(--library-soft); }
    .library-progress span { display: block; height: 100%; border-radius: inherit; background: linear-gradient(90deg, var(--cb-forest-light), var(--cb-gold)); }
    .library-goal-controls { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: .8rem; margin-top: 1rem; }
    .library-habit { color: var(--cb-muted); font-size: .8rem; }
    .library-goal-button { border: 1px solid var(--cb-line-strong); border-radius: 999px; padding: .55rem .8rem; color: var(--cb-forest); background: var(--cb-surface); font-size: .78rem; font-weight: 800; transition: background .2s ease, color .2s ease, border-color .2s ease; }
    .library-goal-button:hover { color: #fff; background: var(--cb-forest); border-color: var(--cb-forest); }
    html.dark .library-goal-button { color: var(--cb-gold-bright); }
    html.dark .library-goal-button:hover { color: #101813; background: var(--cb-gold-bright); border-color: var(--cb-gold-bright); }
    @media (max-width: 900px) { .library-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    @media (max-width: 600px) {
        .reader-library { padding-top: 1.25rem; }
        .library-grid, .library-goals { grid-template-columns: 1fr; }
        .library-section-heading { align-items: start; }
        .library-card__image { height: 200px; }
        .library-goal-card { padding: 1rem; }
    }
</style>
@endsection

@section('content')
<main class="reader-library mx-auto w-full max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
    <header class="library-heading">
        <div class="library-eyebrow">Votre espace de lecture</div>
        <h1>Ma bibliothèque</h1>
        <p>Retrouvez vos lectures terminées, suivez votre rythme et choisissez la prochaine histoire à découvrir.</p>
        <div class="library-summary" aria-label="Résumé de votre bibliothèque">
            <span><i class="fas fa-book-open" aria-hidden="true"></i>{{ $readContents->total() }} contenu(s) terminé(s)</span>
            <span><i class="fas fa-calendar-check" aria-hidden="true"></i>{{ $goals['current_month'] }} lecture(s) ce mois</span>
        </div>
    </header>

    <section class="library-section" aria-labelledby="completed-readings-title">
        <div class="library-section-heading">
            <div>
                <div class="library-eyebrow">Votre parcours</div>
                <h2 id="completed-readings-title">Contenus déjà lus</h2>
                <p>Les récits que vous avez terminés sont conservés ici.</p>
            </div>
            <span class="library-count">{{ $readContents->total() }} résultat(s)</span>
        </div>

        <div class="library-grid">
            @forelse($readContents as $reading)
                @php($content = $reading->contenu)
                @php($cover = $content->medias->firstWhere('category', 'image'))
                <article class="library-card">
                    <a href="{{ route('contenus.show', $content) }}" aria-label="Relire {{ $content->titre }}">
                        <div class="library-card__image">
                            @if($cover)
                                <img src="{{ $cover->url }}" alt="Illustration de {{ $content->titre }}" loading="lazy">
                            @else
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 4.75A2.75 2.75 0 017.75 2H20v17H7.75A2.75 2.75 0 005 21.75v-17zM5 18.5A2.5 2.5 0 017.5 16H20M9 6h7M9 9h7"/></svg>
                            @endif
                        </div>
                        <div class="library-card__body">
                            <div class="library-card__meta">
                                <span class="library-card__type">{{ $content->type->nom_contenu ?? 'Contenu' }}</span>
                                <span>{{ optional($reading->derniere_lecture)->format('d/m/Y') }}</span>
                            </div>
                            <h3>{{ $content->titre }}</h3>
                            <div class="library-card__author">{{ $content->auteur?->prenom }} {{ $content->auteur?->nom }}</div>
                            <span class="library-card__link">Relire <i class="fas fa-arrow-right" aria-hidden="true"></i></span>
                        </div>
                    </a>
                </article>
            @empty
                <div class="library-empty">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 4.75A2.75 2.75 0 017.75 2H20v17H7.75A2.75 2.75 0 005 21.75v-17zM5 18.5A2.5 2.5 0 017.5 16H20M9 6h7M9 9h7"/></svg>
                    <h3>Votre bibliothèque commence ici</h3>
                    <p>Quand vous aurez terminé un récit, il apparaîtra dans cette liste pour que vous puissiez le retrouver facilement.</p>
                    <a href="{{ route('contenus.index') }}">Explorer les récits <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
                </div>
            @endforelse
        </div>
        @if($readContents->hasPages())
            <div class="library-pagination">{{ $readContents->links() }}</div>
        @endif
    </section>

    <section class="library-section" aria-labelledby="reading-review-title">
        <div class="library-section-heading">
            <div>
                <div class="library-eyebrow">Votre régularité</div>
                <h2 id="reading-review-title">Bilan de lecture</h2>
                <p>Un repère simple pour installer vos habitudes, à votre rythme.</p>
            </div>
        </div>
        <div class="library-goals">
            <article class="library-goal-card">
                <div class="library-goal-card__top">
                    <div>
                        <h3>Ce mois-ci</h3>
                        <p>Votre objectif mensuel de lecture</p>
                    </div>
                    <div class="library-goal-value">{{ $goals['current_month'] }} / {{ $goals['monthly_goal'] }}</div>
                </div>
                <div class="library-progress" role="progressbar" aria-label="Progression de l’objectif mensuel" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $goals['monthly_progress'] }}"><span style="width: {{ $goals['monthly_progress'] }}%"></span></div>
                <div class="library-goal-controls">
                    <span class="library-habit">{{ $goals['monthly_progress'] }} % de l’objectif atteint</span>
                    <button type="button" class="library-goal-button" data-open-reading-goals>Définir mon rythme</button>
                </div>
            </article>
            <article class="library-goal-card">
                <div class="library-goal-card__top">
                    <div>
                        <h3>Cette semaine</h3>
                        <p>Votre objectif hebdomadaire de lecture</p>
                    </div>
                    <div class="library-goal-value">{{ $goals['current_week'] }} / {{ $goals['weekly_goal'] }}</div>
                </div>
                <div class="library-progress" role="progressbar" aria-label="Progression de l’objectif hebdomadaire" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $goals['weekly_progress'] }}"><span style="width: {{ $goals['weekly_progress'] }}%"></span></div>
                <div class="library-goal-controls">
                    <span class="library-habit">{{ $goals['weekly_progress'] }} % de l’objectif atteint</span>
                    <button type="button" class="library-goal-button" data-open-reading-goals>Modifier mes habitudes</button>
                </div>
            </article>
        </div>
    </section>

    <section class="library-section" aria-labelledby="suggestions-title">
        <div class="library-section-heading">
            <div>
                <div class="library-eyebrow">Pour la suite</div>
                <h2 id="suggestions-title">À découvrir</h2>
                <p>Des contenus publiés que vous n’avez pas encore lus.</p>
            </div>
            <a href="{{ route('contenus.index') }}" class="library-goal-button">Tout le journal <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
        </div>
        <div class="library-grid">
            @forelse($suggestions as $content)
                @php($cover = $content->medias->firstWhere('category', 'image'))
                <article class="library-card">
                    <a href="{{ route('contenus.show', $content) }}" aria-label="Découvrir {{ $content->titre }}">
                        <div class="library-card__image">
                            @if($cover)
                                <img src="{{ $cover->url }}" alt="Illustration de {{ $content->titre }}" loading="lazy">
                            @else
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 4.75A2.75 2.75 0 017.75 2H20v17H7.75A2.75 2.75 0 005 21.75v-17zM5 18.5A2.5 2.5 0 017.5 16H20M9 6h7M9 9h7"/></svg>
                            @endif
                        </div>
                        <div class="library-card__body">
                            <div class="library-card__meta"><span class="library-card__type">{{ $content->type->nom_contenu ?? 'Contenu' }}</span>@if($content->premium)<span>Premium</span>@endif</div>
                            <h3>{{ $content->titre }}</h3>
                            <div class="library-card__author">{{ $content->auteur?->prenom }} {{ $content->auteur?->nom }}</div>
                            <span class="library-card__link">Découvrir <i class="fas fa-arrow-right" aria-hidden="true"></i></span>
                        </div>
                    </a>
                </article>
            @empty
                <div class="library-empty">
                    <h3>Vous avez tout exploré pour le moment</h3>
                    <p>De nouveaux récits viendront enrichir votre bibliothèque. Revenez bientôt ou parcourez les archives.</p>
                    <a href="{{ route('contenus.index') }}">Parcourir le journal <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
                </div>
            @endforelse
        </div>
    </section>
</main>

<div class="library-goal-backdrop" data-reading-goals-modal hidden>
    <section class="library-goal-dialog" role="dialog" aria-modal="true" aria-labelledby="reading-goals-title" aria-describedby="reading-goals-description">
        <div class="library-eyebrow">Votre rythme de lecture</div>
        <h2 id="reading-goals-title">Définir vos habitudes</h2>
        <p id="reading-goals-description">Choisissez un objectif réaliste pour le mois et la semaine.</p>
        <form data-reading-goals-form>
            <label for="monthly-reading-goal">Lectures par mois</label>
            <input id="monthly-reading-goal" name="monthly_goal" type="number" min="1" max="200" required value="{{ $goals['monthly_goal'] }}">
            <label for="weekly-reading-goal">Lectures par semaine</label>
            <input id="weekly-reading-goal" name="weekly_goal" type="number" min="1" max="100" required value="{{ $goals['weekly_goal'] }}">
            <p class="library-goal-error" data-goal-error role="alert" aria-live="polite"></p>
            <div class="library-goal-actions">
                <button class="library-goal-cancel" type="button" data-close-reading-goals>Annuler</button>
                <button class="library-goal-save" type="submit" data-save-reading-goals>Enregistrer</button>
            </div>
        </form>
    </section>
</div>

@push('scripts')
<script>
    (() => {
        const modal = document.querySelector('[data-reading-goals-modal]');
        const form = document.querySelector('[data-reading-goals-form]');
        if (!modal || !form) return;

        const error = modal.querySelector('[data-goal-error]');
        const saveButton = modal.querySelector('[data-save-reading-goals]');
        let lastFocused = null;
        const closeModal = () => {
            modal.hidden = true;
            document.body.classList.remove('overflow-hidden');
            lastFocused?.focus();
        };
        document.querySelectorAll('[data-open-reading-goals]').forEach(button => button.addEventListener('click', () => {
            lastFocused = button;
            error.textContent = '';
            modal.hidden = false;
            document.body.classList.add('overflow-hidden');
            form.elements.monthly_goal.focus();
        }));
        modal.querySelector('[data-close-reading-goals]').addEventListener('click', closeModal);
        modal.addEventListener('click', event => { if (event.target === modal) closeModal(); });
        document.addEventListener('keydown', event => { if (event.key === 'Escape' && !modal.hidden) closeModal(); });
        form.addEventListener('submit', async event => {
            event.preventDefault();
            error.textContent = '';
            saveButton.disabled = true;
            saveButton.textContent = 'Enregistrement…';
            try {
                const response = await fetch('{{ route("bibliotheque.goals.update") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        monthly_goal: Number(form.elements.monthly_goal.value),
                        weekly_goal: Number(form.elements.weekly_goal.value)
                    })
                });
                const data = await response.json();
                if (!response.ok) throw new Error(Object.values(data.errors || {}).flat()[0] || data.message || 'Impossible d’enregistrer ces objectifs.');
                window.location.reload();
            } catch (exception) {
                error.textContent = exception.message || 'Une erreur est survenue. Réessayez.';
            } finally {
                saveButton.disabled = false;
                saveButton.textContent = 'Enregistrer';
            }
        });
    })();
</script>
@endpush
@endsection
