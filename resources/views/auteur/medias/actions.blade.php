<div class="btn-group btn-group-sm" role="group" aria-label="Actions sur le média">
    <a href="{{ route('auteur.medias.show', $row->id_media) }}"
       class="btn btn-info" title="Voir le média" aria-label="Voir le média">
        <i class="bi bi-eye" aria-hidden="true"></i>
        <span class="visually-hidden">Voir</span>
    </a>

    <a href="{{ route('auteur.medias.edit', $row->id_media) }}"
       class="btn btn-warning" title="Modifier le média" aria-label="Modifier le média">
        <i class="bi bi-pencil-square" aria-hidden="true"></i>
        <span class="visually-hidden">Modifier</span>
    </a>

    <form action="{{ route('auteur.medias.destroy', $row->id_media) }}" method="POST"
          class="media-delete-form d-inline">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger" title="Supprimer le média" aria-label="Supprimer le média">
            <i class="bi bi-trash" aria-hidden="true"></i>
            <span class="visually-hidden">Supprimer</span>
        </button>
    </form>
</div>
