<div class="modal fade author-type-modal" id="createModal" tabindex="-1" aria-labelledby="createContentTypeTitle" aria-hidden="true">
  <div class="modal-dialog">
    <form class="modal-content" method="POST" action="{{ route('auteur.type_contenus.store') }}">
        @csrf
        <div class="modal-header">
            <div><span class="role-eyebrow"><i class="bi bi-bookmarks" aria-hidden="true"></i> CLASSIFICATION</span><h5 class="modal-title mt-1" id="createContentTypeTitle">Créer un genre de récit</h5></div>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
        </div>

        <div class="modal-body">
            <p class="text-muted small mb-3">Un nom clair aidera les auteurs à classer leurs contributions.</p>
            <label for="nom-contenu" class="form-label">Nom du genre <span class="text-danger">*</span></label>
            <input id="nom-contenu" type="text" name="nom_contenu" class="form-control" maxlength="255" placeholder="Ex. Actualité, portrait, carnet de terrain" required>
        </div>

        <div class="modal-footer">
            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
            <button type="submit" class="btn role-button role-button--author"><i class="bi bi-check2" aria-hidden="true"></i> Enregistrer le genre</button>
        </div>
    </form>
  </div>
</div>
