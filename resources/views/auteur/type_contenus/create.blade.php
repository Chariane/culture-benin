<div class="modal fade" id="createModal" tabindex="-1">
  <div class="modal-dialog">
    <form class="modal-content" method="POST" action="{{ route('auteur.type_contenus.store') }}">
        @csrf
        <div class="modal-header">
            <h5 class="modal-title">Créer un type de contenu</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
        </div>

        <div class="modal-body">
            <label for="nom-contenu" class="form-label">Nom du type</label>
            <input id="nom-contenu" type="text" name="nom_contenu" class="form-control" maxlength="255" required>
        </div>

        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
            <button type="submit" class="btn btn-success">Enregistrer</button>
        </div>
    </form>
  </div>
</div>
