@extends('auteur.layout')

@section('title', 'Modifier un média — Culture Bénin')

@section('Content')
<div class="culture-form-page">
    <header class="culture-form-heading">
        <div class="culture-form-heading__copy"><span class="culture-form-heading__eyebrow"><i class="bi bi-camera-reels" aria-hidden="true"></i> ATELIER D’AUTEUR · MÉDIATHÈQUE</span><h1>Mettre à jour un média</h1><p>Remplacez le fichier si nécessaire ou ajustez le récit et les informations qui l’accompagnent.</p></div>
        <a href="{{ route('auteur.medias.index') }}" class="culture-form-back"><i class="bi bi-arrow-left" aria-hidden="true"></i> Ma médiathèque</a>
    </header>
    <section class="culture-form-card">
        <div class="culture-form-card__intro"><span class="culture-form-card__icon"><i class="bi bi-image" aria-hidden="true"></i></span><div><strong>Informations du média</strong><span>Le fichier actuel reste conservé si vous ne le remplacez pas.</span></div></div>
        <div class="culture-form-card__body">
            <form action="{{ route('auteur.medias.update', $media->id_media) }}" method="POST" enctype="multipart/form-data" data-submit-feedback>
                @csrf
                @method('PUT')
                <section class="culture-form-section" aria-labelledby="media-file-title"><h2 class="culture-form-section__title" id="media-file-title"><span>01</span> Le fichier</h2>
                    <div class="mb-3"><span class="form-label d-block">Fichier actuellement associé</span>@if($media->chemin)<a class="d-inline-flex align-items-center gap-2 text-success" href="{{ Storage::disk('public')->url($media->chemin) }}" target="_blank" rel="noopener"><i class="bi bi-file-earmark-arrow-down" aria-hidden="true"></i>{{ basename($media->chemin) }}<i class="bi bi-box-arrow-up-right small" aria-hidden="true"></i></a>@else<span class="text-muted">Aucun fichier disponible</span>@endif</div>
                    <label for="chemin" class="form-label">Remplacer le fichier <span class="text-muted fw-normal">(facultatif)</span></label>
                    <div class="culture-upload" data-culture-upload><span class="culture-upload__icon"><i class="bi bi-arrow-repeat" aria-hidden="true"></i></span><strong>Déposez le nouveau fichier ou cliquez pour parcourir</strong><span>Images, audio, vidéo ou PDF · 50 Mo maximum</span><input id="chemin" type="file" name="chemin" accept="image/jpeg,image/png,image/webp,audio/mpeg,audio/wav,audio/ogg,video/mp4,video/quicktime,video/x-msvideo,video/x-matroska,application/pdf" aria-describedby="file-help @error('chemin') file-error @enderror"><div class="culture-upload__preview" data-upload-preview aria-live="polite"><img data-upload-image alt="Aperçu du nouveau fichier"><div><strong data-upload-name></strong><span data-upload-meta></span></div></div></div>
                    <div class="form-text" id="file-help">Laisser vide pour conserver le fichier actuel.</div>@error('chemin')<div class="invalid-feedback d-block" id="file-error">{{ $message }}</div>@enderror
                </section>
                <section class="culture-form-section" aria-labelledby="media-context-title"><h2 class="culture-form-section__title" id="media-context-title"><span>02</span> Récit et classement</h2>
                    <div class="row g-3">
                        <div class="col-12"><label for="id_contenu" class="form-label">Récit associé <span class="text-danger">*</span></label><select id="id_contenu" name="id_contenu" class="form-select @error('id_contenu') is-invalid @enderror" required>@foreach($contenus as $c)<option value="{{ $c->id_contenu }}" @selected(old('id_contenu', $media->id_contenu) == $c->id_contenu)>{{ $c->titre }}</option>@endforeach</select>@error('id_contenu')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                        <div class="col-md-6"><label for="id_type_media" class="form-label">Type de média <span class="text-danger">*</span></label><select id="id_type_media" name="id_type_media" class="form-select @error('id_type_media') is-invalid @enderror" required>@foreach($types as $t)<option value="{{ $t->id_type_media }}" @selected(old('id_type_media', $media->id_type_media) == $t->id_type_media)>{{ $t->nom_media }}</option>@endforeach</select>@error('id_type_media')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                        <div class="col-md-6"><label for="id_langue" class="form-label">Langue parlée ou écrite <span class="text-danger">*</span></label><select id="id_langue" name="id_langue" class="form-select @error('id_langue') is-invalid @enderror" required>@foreach($langues as $l)<option value="{{ $l->id_langue }}" @selected(old('id_langue', $media->id_langue) == $l->id_langue)>{{ $l->nom_langue }}</option>@endforeach</select>@error('id_langue')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                    </div>
                </section>
                <div class="culture-form-actions"><a href="{{ route('auteur.medias.index') }}" class="btn btn-outline-secondary"><i class="bi bi-x-lg" aria-hidden="true"></i> Annuler</a><button type="submit" class="btn btn-primary"><i class="bi bi-check2" aria-hidden="true"></i> Enregistrer les changements</button></div>
            </form>
        </div>
    </section>
</div>
@endsection
