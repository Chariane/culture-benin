@extends('auteur.layout')

@section('title', 'Médiathèque — Danxomè')

@section('Content')
<div class="author-page">
    <header class="author-page-heading">
        <div class="author-page-heading__copy">
            <span class="role-eyebrow"><i class="bi bi-images" aria-hidden="true"></i> ATELIER D’AUTEUR · ARCHIVES</span>
            <h1>Ma médiathèque</h1>
            <p>Organisez les images, enregistrements, vidéos et documents qui donnent du contexte à vos récits.</p>
        </div>
        <div class="author-page-heading__actions">
            <a href="{{ route('auteur.medias.create') }}" class="btn role-button role-button--author"><i class="bi bi-cloud-arrow-up" aria-hidden="true"></i> Ajouter un média</a>
            <a href="{{ route('auteur.contenus.index') }}" class="btn btn-outline-success"><i class="bi bi-journal-richtext" aria-hidden="true"></i> Voir mes récits</a>
        </div>
    </header>

    <div class="author-page-heading__note" role="note">
        <i class="bi bi-link-45deg" aria-hidden="true"></i>
        <span>Chaque fichier est rattaché à l’un de vos récits. Ajoutez un crédit et un contexte lorsque c’est nécessaire.</span>
    </div>

    <section class="author-table-panel" aria-labelledby="author-media-title">
        <div class="author-table-panel__top">
            <div><i class="bi bi-collection-play" aria-hidden="true"></i><strong id="author-media-title">Fichiers associés à mes récits</strong></div>
            <div><i class="bi bi-search" aria-hidden="true"></i><span>Filtrez par nom de fichier, type ou récit.</span></div>
        </div>
        <div class="author-table-panel__body">
            <table id="mediasTable" class="table author-data-table w-100">
                <thead>
                    <tr>
                        <th>Fichier</th>
                        <th>Type de média</th>
                        <th>Récit associé</th>
                        <th>Langue</th>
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
$(function () {
    const notify = (message, error = false) => {
        document.querySelector('.author-toast')?.remove();
        const toast = document.createElement('div');
        toast.className = `author-toast${error ? ' author-toast--error' : ''}`;
        toast.setAttribute('role', error ? 'alert' : 'status');
        toast.innerHTML = `<i class="bi ${error ? 'bi-exclamation-circle' : 'bi-check-circle'}" aria-hidden="true"></i><span></span>`;
        toast.querySelector('span').textContent = message;
        document.body.appendChild(toast);
        window.setTimeout(() => toast.remove(), 3800);
    };

    const table = $('#mediasTable').DataTable({
        processing: true,
        serverSide: true,
        responsive: false,
        scrollX: true,
        autoWidth: false,
        ajax: "{{ route('auteur.medias.index') }}",
        columns: [
            { data: 'chemin', name: 'chemin', orderable: false, searchable: true },
            { data: 'type_media', name: 'typeMedia.nom_media' },
            { data: 'contenu', name: 'contenu.titre' },
            { data: 'langue', name: 'langue.nom_langue' },
            { data: 'actions', name: 'actions', orderable: false, searchable: false, className: 'text-center' }
        ],
        language: { url: "https://cdn.datatables.net/plug-ins/1.13.6/i18n/fr-FR.json" },
        pageLength: 10
    });

    $(document).on('submit', '.media-delete-form', function(e) {
        e.preventDefault();
        if (!confirm('Supprimer ce média ?')) return;

        const form = $(this);
        $.ajax({
            url: form.attr('action'),
            method: 'POST',
            data: form.serialize(),
            success: function(resp) {
                table.ajax.reload(null, false);
                notify(resp.message || 'Média supprimé.');
            },
            error: function() { notify('La suppression du média a échoué.', true); }
        });
    });
});
</script>
@endpush
