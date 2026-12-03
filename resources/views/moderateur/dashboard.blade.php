@extends('moderateur.layout')

@section('title', 'Vue d’ensemble — Modération')

@section('content')
<div class="role-page">
    @if($migrationsRequired)
        <div class="alert alert-warning" role="status"><i class="bi bi-exclamation-triangle me-2"></i>Les compteurs affichent l’état actuel des contenus. L’historique complet et les versements seront actifs après l’application des migrations.</div>
    @endif
    <section class="moderator-welcome">
        <div>
            <span class="role-eyebrow"><i class="bi bi-shield-check"></i> GARANTS DE LA MÉMOIRE</span>
            <h1>La qualité se construit <em>ensemble.</em></h1>
            <p>Votre regard aide à préserver des récits fiables, respectueux et dignes d’être transmis.</p>
            <a href="{{ route('moderateur.contenus.en_attente') }}" class="btn role-button role-button--moderator"><i class="bi bi-inboxes"></i> Ouvrir la file de validation <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="moderator-welcome__mark" aria-hidden="true"><span><i class="bi bi-shield-fill-check"></i></span><small>ÉDITORIAL<br>· BÉNIN ·</small></div>
    </section>
    @include('components.cultural-carousel', ['variant' => 'moderator', 'start' => 3])

    <div class="role-section-heading">
        <div><span class="role-eyebrow">SUIVI DE MODÉRATION</span><h2>Votre activité</h2></div>
        <span class="moderator-updated"><i class="bi bi-arrow-repeat"></i> Données actualisées à l’ouverture</span>
    </div>
    <section class="role-metrics moderator-metrics" aria-label="Statistiques de modération">
        <article class="role-metric role-metric--gold"><span class="role-metric__icon"><i class="bi bi-hourglass-split"></i></span><div><span>À examiner</span><strong id="stat-en-attente">{{ $en_attente }}</strong><small>dans la file commune</small></div><a href="{{ route('moderateur.contenus.en_attente') }}" aria-label="Voir les contenus à examiner"><i class="bi bi-arrow-up-right"></i></a></article>
        <article class="role-metric role-metric--green"><span class="role-metric__icon"><i class="bi bi-check2-circle"></i></span><div><span>Validés par moi</span><strong id="stat-valides">{{ $valides }}</strong><small>jugés prêts à transmettre</small></div></article>
        <article class="role-metric role-metric--clay"><span class="role-metric__icon"><i class="bi bi-arrow-counterclockwise"></i></span><div><span>À retravailler</span><strong id="stat-rejetes">{{ $rejetes }}</strong><small>retours enregistrés par moi</small></div></article>
    </section>

    <section class="role-panel moderator-payout-panel">
        <div class="role-panel__heading"><div><span class="role-eyebrow">RÉMUNÉRATION</span><h3>Mes versements</h3><p>Les versements enregistrés par l’administration apparaissent ici.</p></div><a href="{{ route('moderateur.versements') }}" class="role-inline-link">Historique complet <i class="bi bi-arrow-right"></i></a></div>
        <div class="moderator-payout-summary"><span class="role-metric__icon"><i class="bi bi-cash-coin"></i></span><div><span>Total reçu</span><strong>{{ number_format($totalVerse, 0, ',', ' ') }} XOF</strong></div><small>{{ $valides }} contenus validés · {{ $rejetes }} contenus renvoyés</small></div>
        @if($versementsRecents->isNotEmpty())
            <div class="moderator-payout-recent">
                @foreach($versementsRecents as $versement)
                    <div><span>{{ $versement->date_versement?->format('d/m/Y') }} · {{ $versement->methode ?: 'Versement' }}</span><strong>{{ number_format($versement->montant, 0, ',', ' ') }} XOF</strong></div>
                @endforeach
            </div>
        @endif
    </section>

    <section class="role-panel moderation-queue-panel">
        <div class="role-panel__heading"><div><span class="role-eyebrow">PRIORITÉ ÉDITORIALE</span><h3>Contenus en attente de votre regard</h3><p>Ouvrez chaque récit pour le lire avant de prendre une décision.</p></div><a class="role-inline-link" href="{{ route('moderateur.contenus.en_attente') }}">Voir toute la file <i class="bi bi-arrow-right"></i></a></div>
        @include('moderateur.contenus._queue-table')
    </section>

    <section class="moderator-archives">
        <div class="role-section-heading"><div><span class="role-eyebrow">VOS DÉCISIONS</span><h2>Historique récent</h2></div></div>
        <div class="role-grid role-grid--archives">
            <article class="role-panel">
                <div class="role-panel__heading"><div><h3><i class="bi bi-check-circle"></i> Validés</h3><p>Récits approuvés par vous</p></div></div>
                <div class="role-table-wrap"><table id="validesTable" class="table role-table w-100"><thead><tr><th>Titre</th><th>Date de décision</th><th>Auteur</th></tr></thead></table></div>
            </article>
            <article class="role-panel">
                <div class="role-panel__heading"><div><h3><i class="bi bi-arrow-return-left"></i> À retravailler</h3><p>Récits renvoyés pour amélioration</p></div></div>
                <div class="role-table-wrap"><table id="mediocresTable" class="table role-table w-100"><thead><tr><th>Titre</th><th>Date de décision</th><th>Auteur</th></tr></thead></table></div>
            </article>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
$(function () {
    const locale = { url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/fr-FR.json', emptyTable: 'Aucun récit à afficher pour le moment.', zeroRecords: 'Aucun récit ne correspond à votre recherche.' };
    const queue = $('#enAttenteTable').DataTable({ processing: true, serverSide: true, responsive: true, ajax: "{{ route('moderateur.contenus.en_attente.data') }}", columns: [{data:'titre',name:'titre'},{data:'auteur',name:'auteur',orderable:false},{data:'date_creation',name:'date_creation'},{data:'type',name:'type',orderable:false},{data:'actions',orderable:false,searchable:false}], language: locale, pageLength: 5, lengthChange: false, order: [[2,'desc']] });
    $('#validesTable').DataTable({ processing: true, serverSide: true, responsive: true, ajax: "{{ route('moderateur.contenus.valides.data') }}", columns: [{data:'titre',name:'titre'},{data:'date_validation',name:'date_validation'},{data:'auteur',name:'auteur',orderable:false}], language: locale, pageLength: 5, lengthChange: false, order: [[1,'desc']] });
    $('#mediocresTable').DataTable({ processing: true, serverSide: true, responsive: true, ajax: "{{ route('moderateur.contenus.mediocres.data') }}", columns: [{data:'titre',name:'titre'},{data:'date_validation',name:'date_validation'},{data:'auteur',name:'auteur',orderable:false}], language: locale, pageLength: 5, lengthChange: false, order: [[1,'desc']] });
    document.addEventListener('visibilitychange', () => { if (!document.hidden) { queue.ajax.reload(null, false); } });
});
</script>
@endpush
