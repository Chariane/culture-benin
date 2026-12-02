@extends('auteur.layout')

@section('title', 'Type de média — Danxomè')

@section('Content')
<div class="author-page">
    <header class="author-page-heading">
        <div class="author-page-heading__copy"><span class="role-eyebrow"><i class="bi bi-collection" aria-hidden="true"></i> ATELIER D’AUTEUR · CLASSIFICATION</span><h1>Type de média</h1><p>Un format de fichier de votre médiathèque.</p></div>
        <a href="{{ route('auteur.type_medias.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left" aria-hidden="true"></i> Types de médias</a>
    </header>
    <article class="author-detail-card">
        <header class="author-detail-card__hero"><span class="role-eyebrow"><i class="bi bi-file-earmark-image" aria-hidden="true"></i> FORMAT DE MÉDIATHÈQUE</span><h1>{{ $type->nom_media }}</h1><p>Référence de classement #{{ $type->id_type_media }}</p></header>
        <div class="author-detail-card__body"><dl class="author-detail-meta"><div><dt>Identifiant</dt><dd>#{{ $type->id_type_media }}</dd></div><div><dt>Format</dt><dd>{{ $type->nom_media }}</dd></div></dl><a href="{{ route('auteur.medias.index') }}" class="btn role-button role-button--author"><i class="bi bi-images" aria-hidden="true"></i> Parcourir ma médiathèque</a></div>
    </article>
</div>
@endsection
