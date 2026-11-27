@extends('manager.layout')

@section('title', 'Pilotage éditorial — Culture Bénin')

@section('content')
@php($coverage = $totalRegions > 0 ? min(100, (int) round($regionsCouvertes / $totalRegions * 100)) : 0)
<div class="role-page">
    <section class="manager-welcome">
        <div class="manager-welcome__copy"><span class="role-eyebrow"><i class="bi bi-compass"></i> OBSERVATOIRE CULTUREL</span><h1>Les voix du Bénin,<br><em>en mouvement.</em></h1><p>Une lecture d’ensemble des récits qui se créent, se transmettent et se partagent sur la plateforme.</p></div>
        @include('components.cultural-carousel', ['variant' => 'manager', 'start' => 4])
    </section>

    <div class="role-section-heading"><div><span class="role-eyebrow">INDICATEURS DE LA PLATEFORME</span><h2>La collection aujourd’hui</h2></div><span class="manager-readonly"><i class="bi bi-eye"></i> Vue de suivi</span></div>
    <section class="role-metrics manager-metrics" aria-label="Indicateurs de la plateforme">
        <article class="role-metric role-metric--green"><span class="role-metric__icon"><i class="bi bi-journal-richtext"></i></span><div><span>Récits recensés</span><strong>{{ $totalContenus }}</strong><small>tous statuts confondus</small></div></article>
        <article class="role-metric role-metric--gold"><span class="role-metric__icon"><i class="bi bi-hourglass-split"></i></span><div><span>À relire</span><strong>{{ $enAttente }}</strong><small>en attente de modération</small></div></article>
        <article class="role-metric role-metric--clay"><span class="role-metric__icon"><i class="bi bi-person-hearts"></i></span><div><span>Auteurs contributeurs</span><strong>{{ $auteurs }}</strong><small>voix qui enrichissent la collection</small></div></article>
        <article class="role-metric role-metric--territory"><span class="role-metric__icon"><i class="bi bi-map"></i></span><div><span>Territoires représentés</span><strong>{{ $regionsCouvertes }}<small class="manager-denominator"> / {{ $totalRegions }}</small></strong><small>sur {{ $totalLangues }} langues référencées</small></div></article>
    </section>

    <section class="role-grid manager-insights">
        <article class="role-panel">
            <div class="role-panel__heading"><div><span class="role-eyebrow">ÉQUILIBRE ÉDITORIAL</span><h3>Cycle de vie des récits</h3></div><span class="role-panel__symbol"><i class="bi bi-pie-chart"></i></span></div>
            @if($totalContenus > 0)
                <div class="manager-chart-wrap"><canvas id="managerStatusChart" role="img" aria-label="Répartition des récits par statut"></canvas></div>
                <div class="manager-chart-caption"><span><i class="legend-dot legend-dot--green"></i> Publiés <b>{{ $contenusParStatut['Bon'] ?? 0 }}</b></span><span><i class="legend-dot legend-dot--gold"></i> En attente <b>{{ $contenusParStatut['En attente'] ?? 0 }}</b></span><span><i class="legend-dot legend-dot--clay"></i> À retravailler <b>{{ $contenusParStatut['Médiocre'] ?? 0 }}</b></span></div>
            @else
                <div class="role-empty-state"><span><i class="bi bi-journal-plus"></i></span><strong>La collection se construit</strong><p>Les premiers récits apparaîtront ici dès leur création.</p></div>
            @endif
        </article>
        <article class="role-panel manager-territory-panel">
            <div class="role-panel__heading"><div><span class="role-eyebrow">ANCRAGE TERRITORIAL</span><h3>Présence des régions</h3></div><span class="role-panel__symbol"><i class="bi bi-geo"></i></span></div>
            <div class="manager-coverage-number"><strong>{{ $regionsCouvertes }}</strong><span>régions associées à des récits</span></div>
            <div class="progress manager-progress" role="progressbar" aria-label="Couverture des régions" aria-valuenow="{{ $coverage }}" aria-valuemin="0" aria-valuemax="100"><div class="progress-bar" style="width: {{ $coverage }}%"></div></div>
            <div class="manager-progress-label"><span>Couverture de la collection</span><b>{{ $coverage }}%</b></div>
            <div class="manager-territory-note"><i class="bi bi-lightbulb"></i><span>Une région encore peu documentée est une invitation à recueillir de nouvelles voix.</span></div>
        </article>
    </section>

    <section class="role-panel manager-recent-panel">
        <div class="role-panel__heading"><div><span class="role-eyebrow">MOUVEMENT DE LA COLLECTION</span><h3>Récits récemment déposés</h3><p>Un aperçu des contributions récentes, sans action de modification.</p></div><span class="role-panel__symbol"><i class="bi bi-clock-history"></i></span></div>
        @if($derniersContenus->isNotEmpty())
            <div class="manager-recent-list">
                @foreach($derniersContenus as $contenu)
                    @php($statusClass = $contenu->statut === 'Bon' ? 'approved' : ($contenu->statut === 'Médiocre' ? 'revision' : 'pending'))
                    <article class="manager-recent-item">
                        <span class="manager-recent-item__initial">{{ mb_strtoupper(mb_substr($contenu->region->nom_region ?? 'B', 0, 1)) }}</span>
                        <div class="manager-recent-item__title"><strong>{{ $contenu->titre }}</strong><span>{{ trim(($contenu->auteur->prenom ?? '') . ' ' . ($contenu->auteur->nom ?? '')) ?: 'Auteur non renseigné' }} · {{ $contenu->region->nom_region ?? 'Région non précisée' }}</span></div>
                        <span class="manager-status-tag manager-status-tag--{{ $statusClass }}">{{ $contenu->statut === 'Médiocre' ? 'À retravailler' : ($contenu->statut === 'En attente' ? 'En relecture' : 'Publié') }}</span>
                        <time>{{ optional($contenu->date_creation)->diffForHumans() ?? '—' }}</time>
                    </article>
                @endforeach
            </div>
        @else
            <div class="role-empty-inline"><i class="bi bi-archive"></i><div><strong>Aucun récit pour le moment</strong><span>Les contributions apparaîtront dans cet espace au fil de leur création.</span></div></div>
        @endif
    </section>
</div>
@endsection

@push('scripts')
@if($totalContenus > 0)
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const canvas = document.getElementById('managerStatusChart');
    if (!canvas || !window.Chart) return;
    new Chart(canvas, { type:'doughnut', data:{ labels:['Publiés','En attente','À retravailler'], datasets:[{ data:[{{ $contenusParStatut['Bon'] ?? 0 }},{{ $contenusParStatut['En attente'] ?? 0 }},{{ $contenusParStatut['Médiocre'] ?? 0 }}], backgroundColor:['#286848','#d6a83d','#bd5c45'], borderColor:'#fffdf8', borderWidth:5, hoverOffset:5 }] }, options:{ responsive:true, maintainAspectRatio:false, cutout:'73%', plugins:{ legend:{display:false} } } });
});
</script>
@endif
@endpush
