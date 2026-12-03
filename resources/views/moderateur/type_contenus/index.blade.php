@extends('moderateur.layout')

@section('title', 'Types de contenus — Modération')

@section('content')
<div class="role-page">
    <header class="role-page-heading">
        <div><span class="role-eyebrow"><i class="bi bi-bookmarks"></i> RÉFÉRENTIELS ÉDITORIAUX</span><h1>Types de contenus</h1><p>Gérez les formats disponibles pour classer les récits et actualités de la plateforme.</p></div>
        <a href="{{ route('moderateur.type_contenus.create') }}" class="role-button role-button--moderator"><i class="bi bi-plus-lg"></i> Ajouter un type</a>
    </header>
    <section class="role-panel moderation-queue-panel">
        <div class="role-panel__heading"><div><span class="role-eyebrow">CLASSIFICATION</span><h3>Formats disponibles</h3><p>Ces types apparaissent dans les formulaires de publication.</p></div></div>
        <div class="role-table-wrap">
            <table id="moderator-content-types" class="table role-table w-100">
                <thead><tr><th>Identifiant</th><th>Nom du type</th><th>Actions</th></tr></thead>
            </table>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
$(function () {
    $('#moderator-content-types').DataTable({
        processing: true,
        serverSide: true,
        responsive: true,
        ajax: "{{ route('moderateur.type_contenus.data') }}",
        columns: [
            { data: 'id_type_contenu', name: 'id_type_contenu' },
            { data: 'nom_contenu', name: 'nom_contenu' },
            { data: 'actions', orderable: false, searchable: false }
        ],
        language: { url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/fr-FR.json' },
        pageLength: 10
    });
});
</script>
@endpush
