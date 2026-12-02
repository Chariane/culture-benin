@extends('auteur.layout')

@section('Content')
<div class="role-page">
    <section class="author-welcome">
        <div class="author-welcome__copy">
            <span class="role-eyebrow"><i class="bi bi-sunrise"></i> VOTRE ESPACE DE CRÉATION</span>
            <h1>Bonjour {{ auth()->user()->prenom ?? 'et bienvenue' }}<span>.</span></h1>
            <p>Vos mots, vos images et vos voix gardent vivante la richesse des cultures du Bénin.</p>
            <div class="author-welcome__actions">
                <a href="{{ route('auteur.contenus.create') }}" class="btn role-button role-button--author"><i class="bi bi-plus-lg"></i> Écrire un récit</a>
                <a href="{{ route('auteur.medias.create') }}" class="author-welcome__text-link"><i class="bi bi-camera"></i> Ajouter un média</a>
            </div>
        </div>
        @include('components.cultural-carousel', ['variant' => 'author', 'start' => 2])
    </section>

    <div class="role-section-heading">
        <div><span class="role-eyebrow">VOTRE ACTIVITÉ</span><h2>Le fil de vos récits</h2></div>
        <a href="{{ route('auteur.contenus.index') }}" class="role-inline-link">Gérer mes contenus <i class="bi bi-arrow-right"></i></a>
    </div>

    <section class="role-metrics author-metrics" aria-label="Statistiques de vos contenus">
        <article class="role-metric role-metric--green"><span class="role-metric__icon"><i class="bi bi-journal-check"></i></span><div><span>Publiés</span><strong>{{ $bons }}</strong><small>récits accessibles</small></div></article>
        <article class="role-metric role-metric--gold"><span class="role-metric__icon"><i class="bi bi-hourglass-split"></i></span><div><span>En relecture</span><strong>{{ $attentes }}</strong><small>en attente de validation</small></div></article>
        <article class="role-metric role-metric--clay"><span class="role-metric__icon"><i class="bi bi-pencil-square"></i></span><div><span>À reprendre</span><strong>{{ $mediocres }}</strong><small>retour de modération</small></div></article>
    </section>

    <section class="role-grid role-grid--author">
        <article class="role-panel author-chart-panel">
            <div class="role-panel__heading"><div><span class="role-eyebrow">EN UN COUP D’ŒIL</span><h3>État de votre collection</h3></div><span class="role-panel__symbol"><i class="bi bi-bar-chart-line"></i></span></div>
            @if(($bons + $attentes + $mediocres) > 0)
                <div class="author-chart-wrap"><canvas id="contenuChart" aria-label="Répartition des contenus par statut" role="img"></canvas></div>
                <div class="author-chart-legend"><span><i class="legend-dot legend-dot--green"></i> Publiés <b>{{ $bons }}</b></span><span><i class="legend-dot legend-dot--gold"></i> En relecture <b>{{ $attentes }}</b></span><span><i class="legend-dot legend-dot--clay"></i> À reprendre <b>{{ $mediocres }}</b></span></div>
            @else
                <div class="role-empty-state"><span><i class="bi bi-journal-plus"></i></span><strong>Votre collection commence ici</strong><p>Partagez une histoire, une pratique ou une mémoire du Bénin.</p><a href="{{ route('auteur.contenus.create') }}" class="btn role-button role-button--author">Créer mon premier récit</a></div>
            @endif
        </article>
        <article class="author-note-panel">
            <span class="author-note-panel__seal"><i class="bi bi-flower1"></i></span>
            <span class="role-eyebrow">TRANSMETTRE, C’EST PRÉSERVER</span>
            <h3>Une histoire mérite d’être entendue.</h3>
            <p>Ajoutez une région, une langue et des médias à vos récits pour aider chacun à mieux situer et ressentir votre témoignage.</p>
            <a href="{{ route('auteur.medias.index') }}">Enrichir ma médiathèque <i class="bi bi-arrow-up-right"></i></a>
        </article>
    </section>

    <section class="role-panel role-feedback-panel">
        <div class="role-panel__heading"><div><span class="role-eyebrow">ÉCHANGES AVEC VOS LECTEURS</span><h3>Les derniers commentaires</h3></div><span class="role-panel__symbol"><i class="bi bi-chat-heart"></i></span></div>
        @php
            $recentFeedback = $commentairesContenus->concat($commentairesMedias)->sortByDesc('created_at')->take(6);
        @endphp
        @if($recentFeedback->isNotEmpty())
            <div class="role-feedback-list">
                @foreach($recentFeedback as $commentaire)
                    <article class="role-feedback-item">
                        <span class="role-feedback-avatar">{{ mb_strtoupper(mb_substr($commentaire->utilisateur->prenom ?? $commentaire->utilisateur->nom ?? 'L', 0, 1)) }}</span>
                        <div class="role-feedback-item__body"><div><strong>{{ trim(($commentaire->utilisateur->prenom ?? '') . ' ' . ($commentaire->utilisateur->nom ?? '')) ?: 'Un lecteur' }}</strong><span>à propos de <b>{{ $commentaire->contenu->titre ?? 'votre contenu' }}</b></span></div><p>{{ $commentaire->texte }}</p></div>
                        <time datetime="{{ optional($commentaire->created_at)->toIso8601String() }}">{{ optional($commentaire->created_at)->diffForHumans() }}</time>
                    </article>
                @endforeach
            </div>
        @else
            <div class="role-empty-inline"><i class="bi bi-chat-square-text"></i><div><strong>Les conversations apparaîtront ici</strong><span>Les lecteurs pourront échanger autour de vos publications.</span></div></div>
        @endif
    </section>
</div>
@endsection

@push('scripts')
@if(($bons + $attentes + $mediocres) > 0)
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const canvas = document.getElementById('contenuChart');
    if (!canvas || !window.Chart) return;
    new Chart(canvas, {
        type: 'doughnut',
        data: { labels: ['Publiés', 'En relecture', 'À reprendre'], datasets: [{ data: [{{ $bons }}, {{ $attentes }}, {{ $mediocres }}], backgroundColor: ['#286848', '#d6a83d', '#bd5c45'], borderColor: '#fffdf8', borderWidth: 5, hoverOffset: 5 }] },
        options: { responsive: true, maintainAspectRatio: false, cutout: '72%', plugins: { legend: { display: false }, tooltip: { padding: 12, displayColors: true } } }
    });
});
</script>
@endif
@endpush
