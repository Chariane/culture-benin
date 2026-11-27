@extends('auteur.layout')

@section('title', 'Ajouter un média — Culture Bénin')

@section('Content')
<div class="culture-form-page">
    <header class="culture-form-heading">
        <div class="culture-form-heading__copy"><span class="culture-form-heading__eyebrow"><i class="bi bi-camera-reels" aria-hidden="true"></i> ATELIER D’AUTEUR · MÉDIATHÈQUE</span><h1>Enrichir un récit avec un média</h1><p>Une photographie, une voix ou une vidéo peut donner du relief à une mémoire. Ajoutez-la à l’un de vos récits.</p></div>
        <a href="{{ route('auteur.medias.index') }}" class="culture-form-back"><i class="bi bi-arrow-left" aria-hidden="true"></i> Ma médiathèque</a>
    </header>
    <section class="culture-form-card">
        <div class="culture-form-card__intro"><span class="culture-form-card__icon"><i class="bi bi-image" aria-hidden="true"></i></span><div><strong>Un média lié à un récit</strong><span>Formats pris en charge : images, sons, vidéos et PDF · Taille maximale : 50 Mo.</span></div></div>
        <div class="culture-form-card__body">
            @if($contenus->isEmpty())
                <div class="role-empty-state"><span><i class="bi bi-journal-plus"></i></span><strong>Créez d’abord un récit</strong><p>Chaque média doit enrichir un contenu dont vous êtes l’auteur.</p><a href="{{ route('auteur.contenus.create') }}" class="btn role-button role-button--author"><i class="bi bi-feather" aria-hidden="true"></i> Écrire un récit</a></div>
            @else
                <form action="{{ route('auteur.medias.store') }}" method="POST" enctype="multipart/form-data" data-submit-feedback>
                    @csrf
                    <section class="culture-form-section" aria-labelledby="media-file-title"><h2 class="culture-form-section__title" id="media-file-title"><span>01</span> Le fichier à transmettre</h2>
                        <label for="chemin" class="form-label">Fichier média <span class="text-danger">*</span></label>
                        <div class="culture-upload" data-culture-upload>
                            <span class="culture-upload__icon"><i class="bi bi-cloud-arrow-up" aria-hidden="true"></i></span>
                            <strong>Déposez un fichier ici ou cliquez pour parcourir</strong>
                            <span>JPG, PNG, WEBP, MP3, WAV, OGG, MP4, MOV, AVI, MKV ou PDF · 50 Mo maximum</span>
                            <input id="chemin" type="file" name="chemin" accept="image/jpeg,image/png,image/webp,audio/mpeg,audio/wav,audio/ogg,video/mp4,video/quicktime,video/x-msvideo,video/x-matroska,application/pdf" required aria-describedby="chemin-help @error('chemin') chemin-error @enderror">
                            <div class="culture-upload__preview" data-upload-preview aria-live="polite"><img data-upload-image alt="Aperçu du fichier sélectionné"><div><strong data-upload-name></strong><span data-upload-meta></span></div></div>
                        </div>
                        <div class="form-text" id="chemin-help">Choisissez un fichier que vous êtes autorisé·e à partager. Ajoutez toujours un contexte et un crédit lorsque c’est nécessaire.</div>
                        @error('chemin')<div class="invalid-feedback d-block" id="chemin-error">{{ $message }}</div>@enderror
                    </section>
                    <section class="culture-form-section" aria-labelledby="media-context-title"><h2 class="culture-form-section__title" id="media-context-title"><span>02</span> Contexte du média</h2>
                        <div class="row g-3">
                            <div class="col-12"><label for="id_contenu" class="form-label">Récit associé <span class="text-danger">*</span></label><select id="id_contenu" name="id_contenu" class="form-select @error('id_contenu') is-invalid @enderror" required><option value="">Choisir l’un de vos récits</option>@foreach($contenus as $c)<option value="{{ $c->id_contenu }}" @selected(old('id_contenu') == $c->id_contenu)>{{ $c->titre }}</option>@endforeach</select><div class="form-text">Le média sera visible depuis la page de ce récit.</div>@error('id_contenu')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                            <div class="col-md-6"><label for="id_type_media" class="form-label">Type de média <span class="text-danger">*</span></label><select id="id_type_media" name="id_type_media" class="form-select @error('id_type_media') is-invalid @enderror" required><option value="">Choisir un type</option>@foreach($types as $t)<option value="{{ $t->id_type_media }}" @selected(old('id_type_media') == $t->id_type_media)>{{ $t->nom_media }}</option>@endforeach</select>@error('id_type_media')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                            <div class="col-md-6"><label for="id_langue" class="form-label">Langue parlée ou écrite <span class="text-danger">*</span></label><select id="id_langue" name="id_langue" class="form-select @error('id_langue') is-invalid @enderror" required><option value="">Choisir une langue</option>@foreach($langues as $l)<option value="{{ $l->id_langue }}" @selected(old('id_langue') == $l->id_langue)>{{ $l->nom_langue }}</option>@endforeach</select>@error('id_langue')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                        </div>
                    </section>
                    <div class="culture-form-actions"><a href="{{ route('auteur.medias.index') }}" class="btn btn-outline-secondary"><i class="bi bi-x-lg" aria-hidden="true"></i> Annuler</a><button type="submit" class="btn btn-primary"><i class="bi bi-cloud-arrow-up" aria-hidden="true"></i> Ajouter à la médiathèque</button></div>
                </form>
            @endif
        </div>
    </section>
</div>
@endsection
