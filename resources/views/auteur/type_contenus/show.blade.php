@extends('auteur.layout')

@section('title', 'Genre de récit — Danxomè')

@section('Content')
<div class="author-page">
    <header class="author-page-heading">
        <div class="author-page-heading__copy"><span class="role-eyebrow"><i class="bi bi-bookmarks" aria-hidden="true"></i> ATELIER D’AUTEUR · CLASSIFICATION</span><h1>Genre de récit</h1><p>Une catégorie pour organiser et retrouver les contributions.</p></div>
        <a href="{{ route('auteur.type_contenus.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left" aria-hidden="true"></i> Genres de récits</a>
    </header>
    <article class="author-detail-card">
        <header class="author-detail-card__hero"><span class="role-eyebrow"><i class="bi bi-bookmark-star" aria-hidden="true"></i> CLASSIFICATION ÉDITORIALE</span><h1>{{ $type->nom_contenu }}</h1><p>Référence de classement #{{ $type->id_type_contenu }}</p></header>
        <div class="author-detail-card__body"><dl class="author-detail-meta"><div><dt>Identifiant</dt><dd>#{{ $type->id_type_contenu }}</dd></div><div><dt>Genre</dt><dd>{{ $type->nom_contenu }}</dd></div></dl><a href="{{ route('auteur.contenus.index') }}" class="btn role-button role-button--author"><i class="bi bi-journal-richtext" aria-hidden="true"></i> Parcourir mes récits</a></div>
    </article>
</div>
@endsection
