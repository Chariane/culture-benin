@extends('auteur.layout')

@section('title', 'Détail du média — Danxomè')

@section('Content')
@php
    $mediaType = strtolower($media->typeMedia->nom_media ?? '');
@endphp
<div class="author-page">
    <header class="author-page-heading">
        <div class="author-page-heading__copy">
            <span class="role-eyebrow"><i class="bi bi-images" aria-hidden="true"></i> ATELIER D’AUTEUR · MÉDIATHÈQUE</span>
            <h1>Détail du média</h1>
            <p>Vérifiez le fichier et le récit auquel il est associé.</p>
        </div>
        <div class="author-page-heading__actions">
            <a href="{{ route('auteur.medias.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left" aria-hidden="true"></i> Ma médiathèque</a>
            <a href="{{ route('auteur.medias.edit', $media->id_media) }}" class="btn role-button role-button--author"><i class="bi bi-pencil-square" aria-hidden="true"></i> Modifier</a>
        </div>
    </header>

    <article class="author-detail-card">
        <header class="author-detail-card__hero">
            <span class="role-eyebrow"><i class="bi bi-file-earmark-richtext" aria-hidden="true"></i> {{ $media->typeMedia->nom_media ?? 'Média' }}</span>
            <h1>{{ $media->contenu->titre ?? 'Média sans récit associé' }}</h1>
            <p>Fichier associé à votre collection</p>
        </header>
        <div class="author-detail-card__body">
            @if($mediaType === 'image')
                <div class="author-media-preview"><img src="{{ $media->url }}" alt="{{ $media->description ?? basename($media->chemin) }}"></div>
            @elseif(in_array($mediaType, ['vidéo', 'video'], true))
                <div class="author-media-preview"><video src="{{ $media->url }}" controls playsinline preload="metadata">Votre navigateur ne peut pas lire cette vidéo.</video></div>
            @elseif($mediaType === 'audio')
                <div class="author-media-preview"><audio src="{{ $media->url }}" controls preload="metadata">Votre navigateur ne peut pas lire cet enregistrement.</audio></div>
            @endif

            <dl class="author-detail-meta">
                <div><dt>Identifiant</dt><dd>#{{ $media->id_media }}</dd></div>
                <div><dt>Type</dt><dd>{{ $media->typeMedia->nom_media ?? 'Non précisé' }}</dd></div>
                <div><dt>Récit associé</dt><dd>{{ $media->contenu->titre ?? 'Aucun' }}</dd></div>
                <div><dt>Langue</dt><dd>{{ $media->langue->nom_langue ?? 'Non précisée' }}</dd></div>
            </dl>

            <div class="author-media-file"><i class="bi bi-file-earmark-arrow-down" aria-hidden="true"></i><span>{{ basename($media->chemin) }}</span><a class="role-inline-link ms-auto" href="{{ $media->url }}" target="_blank" rel="noopener">Ouvrir le fichier <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i></a></div>
        </div>
    </article>
</div>
@endsection
