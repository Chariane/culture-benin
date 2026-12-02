@extends('auteur.layout')

@section('title', 'Genres de récits — Danxomè')

@section('Content')
<div class="author-page">
    <header class="author-page-heading">
        <div class="author-page-heading__copy">
            <span class="role-eyebrow"><i class="bi bi-bookmarks" aria-hidden="true"></i> ATELIER D’AUTEUR · CLASSIFICATION</span>
            <h1>Genres de récits</h1>
            <p>Les genres aident les lecteurs à comprendre la forme de vos contributions et à parcourir votre collection.</p>
        </div>
        <div class="author-page-heading__actions">
            <button class="btn role-button role-button--author" data-bs-toggle="modal" data-bs-target="#createModal"><i class="bi bi-plus-lg" aria-hidden="true"></i> Ajouter un genre</button>
        </div>
    </header>

    <section class="author-table-panel" aria-labelledby="author-types-title">
        <div class="author-table-panel__top">
            <div><i class="bi bi-tags" aria-hidden="true"></i><strong id="author-types-title">Genres disponibles</strong></div>
            <div><i class="bi bi-info-circle" aria-hidden="true"></i><span>Choisissez un genre lors de la création d’un récit.</span></div>
        </div>
        <div class="author-table-panel__body">
            <table class="table author-data-table w-100" id="typesTable">
                <thead><tr><th>Identifiant</th><th>Nom du genre</th><th class="text-center">Actions</th></tr></thead>
            </table>
        </div>
    </section>
</div>
@include('auteur.type_contenus.create')
@endsection

@push('scripts')
<script>
$(function () {
    $('#typesTable').DataTable({
        processing: true,
        serverSide: true,
        responsive: true,
        ajax: "{{ route('auteur.type_contenus.index') }}",
        columns: [
            { data: 'id_type_contenu', name: 'id_type_contenu', width: '130px' },
            { data: 'nom_contenu', name: 'nom_contenu' },
            { data: 'actions', name: 'actions', orderable: false, searchable: false, className: 'text-center', width: '100px' }
        ],
        language: { url: "https://cdn.datatables.net/plug-ins/1.13.6/i18n/fr-FR.json" },
        pageLength: 10
    });
});
</script>
@endpush
