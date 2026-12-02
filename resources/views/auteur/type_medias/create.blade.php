<div class="modal fade author-type-modal" id="createModal" tabindex="-1" aria-labelledby="createMediaTypeTitle" aria-hidden="true">
  <div class="modal-dialog">
    <form class="modal-content" method="POST" action="{{ route('auteur.type_medias.store') }}">
        @csrf
        <div class="modal-header">
            <div><span class="role-eyebrow"><i class="bi bi-collection" aria-hidden="true"></i> MÉDIATHÈQUE</span><h5 class="modal-title mt-1" id="createMediaTypeTitle">Créer un type de média</h5></div>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
        </div>

        <div class="modal-body">
            <p class="text-muted small mb-3">Décrivez le format que vous souhaitez pouvoir classer dans vos médias.</p>
            <label for="nom-media" class="form-label">Nom du type <span class="text-danger">*</span></label>
            <input id="nom-media" type="text" name="nom_media" class="form-control" maxlength="255" placeholder="Ex. Photographie, témoignage audio" required>
        </div>

        <div class="modal-footer">
            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
            <button type="submit" class="btn role-button role-button--author"><i class="bi bi-check2" aria-hidden="true"></i> Enregistrer le type</button>
        </div>
    </form>
  </div>
</div>
