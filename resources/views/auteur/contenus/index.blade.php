@extends('auteur.layout')

@section('title', 'Mes récits — Danxomè')

@section('Content')
<div class="author-page">
    <header class="author-page-heading">
        <div class="author-page-heading__copy">
            <span class="role-eyebrow"><i class="bi bi-journal-richtext" aria-hidden="true"></i> ATELIER D’AUTEUR · COLLECTION</span>
            <h1>Mes récits</h1>
            <p>Retrouvez vos contributions, suivez leur relecture et faites évoluer les histoires que vous transmettez.</p>
        </div>
        <div class="author-page-heading__actions">
            <a href="{{ route('auteur.contenus.create') }}" class="btn role-button role-button--author"><i class="bi bi-feather" aria-hidden="true"></i> Écrire un récit</a>
            <a href="{{ route('auteur.medias.create') }}" class="btn btn-outline-success"><i class="bi bi-images" aria-hidden="true"></i> Ajouter un média</a>
        </div>
    </header>

    <div class="author-page-heading__note" role="note">
        <i class="bi bi-info-circle" aria-hidden="true"></i>
        <span>Après envoi, chaque récit passe en relecture. Son statut est indiqué dans le tableau ci-dessous.</span>
    </div>

    <section class="author-table-panel" aria-labelledby="author-stories-title">
        <div class="author-table-panel__top">
            <div><i class="bi bi-archive" aria-hidden="true"></i><strong id="author-stories-title">Votre collection éditoriale</strong></div>
            <div><i class="bi bi-search" aria-hidden="true"></i><span>Recherchez un titre, un territoire ou une langue.</span></div>
        </div>
        <div class="author-table-panel__body">
            <table id="contenusTable" class="table author-data-table w-100">
                <thead>
                    <tr>
                        <th>Titre</th>
                        <th>Extrait</th>
                        <th>Origine</th>
                        <th>Région</th>
                        <th>Langue</th>
                        <th>Statut</th>
                        <th>Accès</th>
                        <th>Prix</th>
                        <th>Date de création</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
            </table>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
$(function() {
    $('#contenusTable').DataTable({
        processing: true,
        serverSide: true,
        responsive: false,
        scrollX: true,
        autoWidth: false,
        ajax: "{{ route('auteur.contenus.datatable') }}",
        columns: [
            { data: 'titre', name: 'titre' },
            { data: 'texte', name: 'texte', orderable: false, searchable: true },
            { data: 'origine', name: 'parent.titre', orderable: false, searchable: false },
            { data: 'region', name: 'region.nom_region' },
            { data: 'langue', name: 'langue.nom_langue' },
            { data: 'statut', name: 'statut', searchable: false },
            { data: 'premium', name: 'premium', searchable: false },
            { data: 'prix', name: 'prix', searchable: false },
            { data: 'date_creation', name: 'date_creation' },
            { data: 'actions', name: 'actions', orderable: false, searchable: false, className: 'text-center' }
        ],
        language: { url: "https://cdn.datatables.net/plug-ins/1.13.6/i18n/fr-FR.json" },
        pageLength: 10,
        order: [[8, 'desc']]
    });
});
</script>
@endpush
