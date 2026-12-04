<div class="btn-group btn-group-sm" role="group" aria-label="Actions sur le récit">
    <a href="{{ route('auteur.contenus.show', $contenu->id_contenu) }}"
       class="btn btn-info" title="Voir le récit" aria-label="Voir le récit">
        <i class="bi bi-eye" aria-hidden="true"></i>
        <span class="visually-hidden">Voir</span>
    </a>
    <a href="{{ route('auteur.contenus.show', $contenu->id_contenu) }}#story-translations"
       class="btn btn-success" title="Transcrire ce récit" aria-label="Transcrire ce récit">
        <i class="bi bi-translate" aria-hidden="true"></i>
        <span class="visually-hidden">Transcrire</span>
    </a>
    <a href="{{ route('auteur.contenus.edit', $contenu->id_contenu) }}"
       class="btn btn-warning" title="Modifier le récit" aria-label="Modifier le récit">
        <i class="bi bi-pencil-square" aria-hidden="true"></i>
        <span class="visually-hidden">Modifier</span>
    </a>
    <form action="{{ route('auteur.contenus.destroy', $contenu->id_contenu) }}" method="POST"
          onsubmit="return confirm('Supprimer ce récit ?')" class="d-inline">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger" title="Supprimer le récit" aria-label="Supprimer le récit">
            <i class="bi bi-trash" aria-hidden="true"></i>
            <span class="visually-hidden">Supprimer</span>
        </button>
    </form>
</div>
