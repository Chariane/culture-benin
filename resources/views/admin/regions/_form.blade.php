<main class="app-main">
    <div class="app-content">
        <div class="container-fluid py-3">
            <div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-4">
                <div>
                    <p class="text-uppercase small fw-bold text-success mb-1">Référentiel territorial · Danxomè</p>
                    <h1 class="h2 mb-1">{{ $isEditing ? 'Mettre à jour le territoire' : 'Créer un territoire' }}</h1>
                    <p class="text-muted mb-0">Les informations saisies alimentent directement la page publique du territoire.</p>
                </div>
                <a href="{{ route('admin.regions.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i> Retour aux territoires</a>
            </div>

            @if(!$schemaReady)
                <div class="alert alert-warning" role="status">
                    Le formulaire détaillé sera activé après l’installation des nouveaux champs territoriaux. Lancez la migration <code>2026_12_03_231000_add_editorial_details_to_regions_table</code> lorsque PostgreSQL est disponible.
                </div>
            @else

            @if($errors->any())
                <div class="alert alert-danger" role="alert"><strong>Quelques champs sont à corriger.</strong><ul class="mb-0 mt-2">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
            @endif

            <form action="{{ $isEditing ? route('admin.regions.update', $region->id_region) : route('admin.regions.store') }}" method="POST" enctype="multipart/form-data" class="row g-4">
                @csrf
                @if($isEditing) @method('PUT') @endif

                <div class="col-xl-8">
                    <section class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-body py-3"><h2 class="h5 mb-1">Identité du territoire</h2><p class="small text-muted mb-0">Le nom et le texte court apparaissent dans les pages de découverte.</p></div>
                        <div class="card-body row g-3">
                            <div class="col-md-7">
                                <label for="nom_region" class="form-label">Nom du territoire <span class="text-danger">*</span></label>
                                <input id="nom_region" name="nom_region" class="form-control @error('nom_region') is-invalid @enderror" maxlength="255" value="{{ old('nom_region', $region->nom_region ?? '') }}" required>
                                @error('nom_region')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-5">
                                <label for="chef_lieu" class="form-label">Chef-lieu</label>
                                <input id="chef_lieu" name="chef_lieu" class="form-control @error('chef_lieu') is-invalid @enderror" maxlength="160" value="{{ old('chef_lieu', $region->chef_lieu ?? '') }}" placeholder="Ville principale">
                                @error('chef_lieu')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12">
                                <label for="description" class="form-label">Présentation courte <span class="text-danger">*</span></label>
                                <textarea id="description" name="description" class="form-control @error('description') is-invalid @enderror" rows="3" minlength="30" maxlength="1200" required>{{ old('description', $region->description ?? '') }}</textarea>
                                <div class="form-text">30 à 1 200 caractères. Ce texte introduit le territoire sur sa fiche et dans les listes.</div>
                                @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12">
                                <label for="presentation_culturelle" class="form-label">Portrait culturel et historique</label>
                                <textarea id="presentation_culturelle" name="presentation_culturelle" class="form-control @error('presentation_culturelle') is-invalid @enderror" rows="6" maxlength="10000" placeholder="Décrivez les mémoires, pratiques, arts, langues et savoir-faire en donnant le contexte nécessaire.">{{ old('presentation_culturelle', $region->presentation_culturelle ?? '') }}</textarea>
                                <div class="form-text">Ajoutez des informations contextualisées et vérifiées. Ce texte sera présenté dans une section dédiée.</div>
                                @error('presentation_culturelle')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12">
                                <label for="repere_geographique" class="form-label">Paysages et repères géographiques</label>
                                <textarea id="repere_geographique" name="repere_geographique" class="form-control @error('repere_geographique') is-invalid @enderror" rows="4" maxlength="5000" placeholder="Relief, cours d’eau, zones urbaines ou rurales, limites et repères utiles.">{{ old('repere_geographique', $region->repere_geographique ?? '') }}</textarea>
                                @error('repere_geographique')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </section>

                    <section class="card border-0 shadow-sm">
                        <div class="card-header bg-body py-3"><h2 class="h5 mb-1">Repères et localisation</h2><p class="small text-muted mb-0">Ces données sont facultatives et ne sont affichées que lorsqu’elles sont renseignées.</p></div>
                        <div class="card-body row g-3">
                            <div class="col-md-6">
                                <label for="localisation" class="form-label">Position dans le pays</label>
                                <input id="localisation" name="localisation" class="form-control @error('localisation') is-invalid @enderror" maxlength="255" value="{{ old('localisation', $region->localisation ?? '') }}" placeholder="Ex. Nord-Ouest du Bénin">
                                @error('localisation')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4">
                                <label for="population" class="form-label">Population</label>
                                <input id="population" type="number" min="0" step="1" name="population" class="form-control @error('population') is-invalid @enderror" value="{{ old('population', $region->population ?? '') }}">
                                @error('population')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4">
                                <label for="annee_population" class="form-label">Année du chiffre</label>
                                <input id="annee_population" type="number" min="1900" max="{{ now()->year + 1 }}" step="1" name="annee_population" class="form-control @error('annee_population') is-invalid @enderror" value="{{ old('annee_population', $region->annee_population ?? '') }}" placeholder="{{ now()->year }}">
                                @error('annee_population')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4">
                                <label for="superficie" class="form-label">Superficie (km²)</label>
                                <input id="superficie" type="number" min="0" step="0.01" name="superficie" class="form-control @error('superficie') is-invalid @enderror" value="{{ old('superficie', $region->superficie ?? '') }}">
                                @error('superficie')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12">
                                <label for="source_donnees" class="form-label">Source des repères chiffrés</label>
                                <input id="source_donnees" name="source_donnees" class="form-control @error('source_donnees') is-invalid @enderror" maxlength="500" value="{{ old('source_donnees', $region->source_donnees ?? '') }}" placeholder="Organisme, publication ou lien de référence">
                                <div class="form-text">Indiquez la source et, pour la population, l’année de référence.</div>
                                @error('source_donnees')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label for="latitude" class="form-label">Latitude du repère central</label>
                                <input id="latitude" type="number" step="any" min="-90" max="90" name="latitude" class="form-control @error('latitude') is-invalid @enderror" value="{{ old('latitude', $region->latitude ?? '') }}" placeholder="6.4969">
                                @error('latitude')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label for="longitude" class="form-label">Longitude du repère central</label>
                                <input id="longitude" type="number" step="any" min="-180" max="180" name="longitude" class="form-control @error('longitude') is-invalid @enderror" value="{{ old('longitude', $region->longitude ?? '') }}" placeholder="2.6289">
                                @error('longitude')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </section>
                </div>

                <div class="col-xl-4">
                    <section class="card border-0 shadow-sm">
                        <div class="card-header bg-body py-3"><h2 class="h5 mb-1">Image de couverture</h2><p class="small text-muted mb-0">Elle illustrera les cartes et la fiche publique.</p></div>
                        <div class="card-body">
                            @if($isEditing && $region->image_couverture)
                                <img src="{{ $region->image_couverture_url }}" alt="Couverture actuelle de {{ $region->nom_region }}" class="img-fluid rounded-3 mb-3" style="width:100%;aspect-ratio:16/10;object-fit:cover">
                                <div class="form-check mb-3"><input id="supprimer_image" class="form-check-input" type="checkbox" name="supprimer_image" value="1" @checked(old('supprimer_image'))><label class="form-check-label" for="supprimer_image">Retirer l’image actuelle</label></div>
                            @endif
                            <label for="image_couverture" class="form-label">{{ $isEditing && $region->image_couverture ? 'Remplacer l’image' : 'Choisir une image' }}</label>
                            <input id="image_couverture" type="file" name="image_couverture" accept="image/jpeg,image/png,image/webp" class="form-control @error('image_couverture') is-invalid @enderror">
                            <div class="form-text">JPEG, PNG ou WebP · 5 Mo maximum. Une image horizontale est recommandée.</div>
                            @error('image_couverture')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            <label for="image_description" class="form-label mt-3">Légende descriptive</label>
                            <input id="image_description" name="image_description" maxlength="255" class="form-control @error('image_description') is-invalid @enderror" value="{{ old('image_description', $region->image_description ?? '') }}" placeholder="Ex. Marché de Kandi, dans l’Alibori">
                            @error('image_description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            <label for="image_credit" class="form-label mt-3">Crédit photo</label>
                            <input id="image_credit" name="image_credit" maxlength="180" class="form-control @error('image_credit') is-invalid @enderror" value="{{ old('image_credit', $region->image_credit ?? '') }}" placeholder="Photographe ou organisme · licence">
                            @error('image_credit')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            <label for="image_source_url" class="form-label mt-3">Lien vers la source de l’image</label>
                            <input id="image_source_url" name="image_source_url" type="url" maxlength="500" class="form-control @error('image_source_url') is-invalid @enderror" value="{{ old('image_source_url', $region->image_source_url ?? '') }}" placeholder="https://commons.wikimedia.org/wiki/File:…">
                            @error('image_source_url')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </section>

                    <div class="d-grid gap-2 mt-4">
                        <button type="submit" class="btn btn-primary btn-lg"><i class="bi bi-check2-circle me-1"></i>{{ $isEditing ? 'Enregistrer les changements' : 'Créer le territoire' }}</button>
                        <a href="{{ route('admin.regions.index') }}" class="btn btn-outline-secondary">Annuler</a>
                    </div>
                </div>
            </form>
            @endif
        </div>
    </div>
</main>
