<div class="d-flex justify-content-center gap-2">
    <a href="{{ route('moderateur.type_contenus.show', $type->id_type_contenu) }}" class="btn btn-sm btn-outline-secondary" title="Voir" aria-label="Voir le type"><i class="bi bi-eye"></i></a>
    <a href="{{ route('moderateur.type_contenus.edit', $type->id_type_contenu) }}" class="btn btn-sm btn-outline-primary" title="Modifier" aria-label="Modifier le type"><i class="bi bi-pencil-square"></i></a>
    <form action="{{ route('moderateur.type_contenus.destroy', $type->id_type_contenu) }}" method="POST" onsubmit="return confirm('Supprimer ce type de contenu ?')">
        @csrf @method('DELETE')
        <button class="btn btn-sm btn-outline-danger" type="submit" title="Supprimer" aria-label="Supprimer le type"><i class="bi bi-trash"></i></button>
    </form>
</div>
