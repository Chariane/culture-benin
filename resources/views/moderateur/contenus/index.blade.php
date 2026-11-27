@extends('moderateur.layout')

@section('title', 'File de validation — Modération')

@section('content')
<div class="role-page">
    <div class="role-page-heading">
        <div><span class="role-eyebrow">LECTURE ET TRANSMISSION</span><h1>File de validation</h1><p>Examinez les récits dans leur contexte et accompagnez leur publication avec soin.</p></div>
        <a href="{{ route('moderateur.dashboard') }}" class="role-back-link"><i class="bi bi-arrow-left"></i> Vue d’ensemble</a>
    </div>
    <div class="moderator-review-note"><i class="bi bi-info-circle"></i><p><strong>Votre décision compte.</strong> Prenez le temps de vérifier la clarté, le respect des communautés citées et la cohérence des informations avant de valider ou de renvoyer un récit.</p></div>
    <section class="role-panel moderation-queue-panel">
        <div class="role-panel__heading"><div><span class="role-eyebrow">{{ $en_attente }} {{ $en_attente > 1 ? 'RÉCITS' : 'RÉCIT' }} EN ATTENTE</span><h3>À lire maintenant</h3></div></div>
        @include('moderateur.contenus._queue-table')
    </section>
</div>
@endsection

@push('scripts')
<script>
$(function () {
    $('#enAttenteTable').DataTable({ processing: true, serverSide: true, responsive: true, ajax: "{{ route('moderateur.contenus.en_attente.data') }}", columns: [{data:'titre',name:'titre'},{data:'auteur',name:'auteur',orderable:false},{data:'date_creation',name:'date_creation'},{data:'type',name:'type',orderable:false},{data:'actions',orderable:false,searchable:false}], language: { url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/fr-FR.json', emptyTable: 'Aucun récit à examiner pour le moment.', zeroRecords: 'Aucun récit ne correspond à votre recherche.' }, pageLength: 10, order: [[2,'desc']] });
});
</script>
@endpush
