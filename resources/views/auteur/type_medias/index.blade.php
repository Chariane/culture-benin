@extends('auteur.layout')

@section('title', 'Types de médias — Danxomè')

@section('Content')
<div class="author-page">
    <header class="author-page-heading">
        <div class="author-page-heading__copy">
            <span class="role-eyebrow"><i class="bi bi-collection" aria-hidden="true"></i> ATELIER D’AUTEUR · MÉDIATHÈQUE</span>
            <h1>Types de médias</h1>
            <p>Classez les pièces qui accompagnent vos récits : images, enregistrements sonores, vidéos et documents.</p>
        </div>
        <div class="author-page-heading__actions">
            <button class="btn role-button role-button--author" data-bs-toggle="modal" data-bs-target="#createModal"><i class="bi bi-plus-lg" aria-hidden="true"></i> Ajouter un type</button>
        </div>
    </header>

    <section class="author-table-panel" aria-labelledby="author-media-types-title">
        <div class="author-table-panel__top">
            <div><i class="bi bi-collection-play" aria-hidden="true"></i><strong id="author-media-types-title">Formats disponibles</strong></div>
            <div><i class="bi bi-info-circle" aria-hidden="true"></i><span>Le type permet de choisir le bon affichage dans la médiathèque.</span></div>
        </div>
        <div class="author-table-panel__body">
            <table class="table author-data-table w-100" id="typesTable">
                <thead><tr><th>Identifiant</th><th>Type de média</th><th class="text-center">Actions</th></tr></thead>
            </table>
        </div>
    </section>
</div>
@include('auteur.type_medias.create')
@endsection

@push('scripts')
<script>
$(function () {
    $('#typesTable').DataTable({
        processing: true,
        serverSide: true,
        responsive: true,
        ajax: "{{ route('auteur.type_medias.index') }}",
        columns: [
            { data: 'id_type_media', name: 'id_type_media', width: '130px' },
            { data: 'nom_media', name: 'nom_media' },
            { data: 'actions', name: 'actions', orderable: false, searchable: false, className: 'text-center', width: '100px' }
        ],
        language: { url: "https://cdn.datatables.net/plug-ins/1.13.6/i18n/fr-FR.json" },
        pageLength: 10
    });
});
</script>
@endpush
