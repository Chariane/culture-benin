@extends('admin.layout')
@section('Content')
<div class="culture-form-page">
    <header class="culture-form-heading"><div class="culture-form-heading__copy"><span class="culture-form-heading__eyebrow"><i class="bi bi-camera-reels" aria-hidden="true"></i> COLLECTION · MÉDIATHÈQUE</span><h1>Ajouter un média</h1><p>Rattachez un fichier à un récit et renseignez ses repères pour le retrouver facilement.</p></div><a href="{{ route('admin.medias.index') }}" class="culture-form-back"><i class="bi bi-arrow-left" aria-hidden="true"></i> Retour aux médias</a></header>
    <section class="culture-form-card">
        <div class="culture-form-card__intro"><span class="culture-form-card__icon"><i class="bi bi-image" aria-hidden="true"></i></span><div><strong>Compléter la collection audiovisuelle</strong><span>Formats acceptés par la plateforme : JPG, JPEG, PNG, GIF, PDF, MP4 · 20 Mo maximum.</span></div></div>
        <div class="culture-form-card__body">
            <form action="{{ route('admin.medias.store') }}" method="POST" enctype="multipart/form-data" data-submit-feedback>
                @csrf
                @if($errors->any())<div class="alert alert-danger" role="alert"><strong>Quelques informations sont à corriger.</strong><ul class="mb-0 mt-1">@foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul></div>@endif
                <section class="culture-form-section" aria-labelledby="admin-media-file"><h2 class="culture-form-section__title" id="admin-media-file"><span>01</span> Le fichier</h2>
                    <label for="chemin" class="form-label">Fichier média <span class="text-danger">*</span></label>
                    <div class="culture-upload" data-culture-upload><span class="culture-upload__icon"><i class="bi bi-cloud-arrow-up" aria-hidden="true"></i></span><strong>Déposez le fichier ici ou cliquez pour parcourir</strong><span>Image, vidéo MP4 ou document PDF · 20 Mo maximum</span><input id="chemin" type="file" name="chemin" accept=".jpg,.jpeg,.png,.gif,.pdf,.mp4" required aria-describedby="chemin-help @error('chemin') chemin-error @enderror"><div class="culture-upload__preview" data-upload-preview aria-live="polite"><img data-upload-image alt="Aperçu de l’image sélectionnée"><div><strong data-upload-name></strong><span data-upload-meta></span></div></div></div>
                    <div class="form-text" id="chemin-help">Vérifiez les droits de partage et indiquez la source ou le crédit dans la description.</div>@error('chemin')<div class="invalid-feedback d-block" id="chemin-error">{{ $message }}</div>@enderror
                </section>
                <section class="culture-form-section" aria-labelledby="admin-media-context"><h2 class="culture-form-section__title" id="admin-media-context"><span>02</span> Informations et rattachement</h2>
                    <div class="row g-3">
                        <div class="col-12"><label for="description" class="form-label">Description et crédit <span class="text-muted fw-normal">(facultatif)</span></label><textarea id="description" name="description" class="form-control @error('description') is-invalid @enderror" rows="3" maxlength="1000" placeholder="Décrivez ce que l’on voit ou entend, indiquez le lieu, la date et les crédits utiles…">{{ old('description') }}</textarea><div class="form-text">Un court texte descriptif améliore l’accessibilité et documente la provenance.</div>@error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                        <div class="col-md-6"><label for="id_type_media" class="form-label">Type de média <span class="text-danger">*</span></label><select id="id_type_media" name="id_type_media" class="form-select @error('id_type_media') is-invalid @enderror" required><option value="">Choisir un type</option>@foreach($typeMedias as $type)<option value="{{ $type->id_type_media }}" @selected(old('id_type_media') == $type->id_type_media)>{{ $type->nom_media }}</option>@endforeach</select>@error('id_type_media')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                        <div class="col-md-6"><label for="id_langue" class="form-label">Langue du média <span class="text-danger">*</span></label><select id="id_langue" name="id_langue" class="form-select @error('id_langue') is-invalid @enderror" required><option value="">Choisir une langue</option>@foreach($langues as $langue)<option value="{{ $langue->id_langue }}" @selected(old('id_langue') == $langue->id_langue)>{{ $langue->nom_langue }}</option>@endforeach</select>@error('id_langue')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                        <div class="col-12"><label for="id_contenu" class="form-label">Récit associé <span class="text-danger">*</span></label><select id="id_contenu" name="id_contenu" class="form-select @error('id_contenu') is-invalid @enderror" required><option value="">Choisir un contenu</option>@foreach($contenus as $contenu)<option value="{{ $contenu->id_contenu }}" @selected(old('id_contenu') == $contenu->id_contenu)>{{ $contenu->titre }}</option>@endforeach</select>@error('id_contenu')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                    </div>
                </section>
                <div class="culture-form-actions"><a href="{{ route('admin.medias.index') }}" class="btn btn-outline-secondary"><i class="bi bi-x-lg" aria-hidden="true"></i> Annuler</a><button type="submit" class="btn btn-primary"><i class="bi bi-cloud-arrow-up" aria-hidden="true"></i> Enregistrer le média</button></div>
            </form>
        </div>
    </section>
</div>
@endsection
