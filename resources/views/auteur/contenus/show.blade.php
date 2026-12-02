@extends('auteur.layout')

@section('title', $contenu->titre . ' — Danxomè')

@section('Content')
@php
    [$statusClass, $statusLabel] = match ($contenu->statut) {
        'Bon' => ['published', 'Publié'],
        'Médiocre' => ['revision', 'À reprendre'],
        default => ['pending', 'En relecture'],
    };
@endphp
<div class="author-page">
    <header class="author-page-heading">
        <div class="author-page-heading__copy">
            <span class="role-eyebrow"><i class="bi bi-journal-richtext" aria-hidden="true"></i> ATELIER D’AUTEUR · FICHE DU RÉCIT</span>
            <h1>Votre contribution</h1>
            <p>Consultez les détails éditoriaux, le statut de relecture et les retours associés à ce récit.</p>
        </div>
        <div class="author-page-heading__actions">
            <a href="{{ route('auteur.contenus.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left" aria-hidden="true"></i> Mes récits</a>
            <a href="{{ route('auteur.contenus.edit', $contenu->id_contenu) }}" class="btn role-button role-button--author"><i class="bi bi-pencil-square" aria-hidden="true"></i> Modifier le récit</a>
        </div>
    </header>

    <article class="author-detail-card">
        <header class="author-detail-card__hero">
            <span class="role-eyebrow"><i class="bi bi-bookmark-star" aria-hidden="true"></i> {{ optional($contenu->type)->nom_contenu ?? 'Récit' }} · {{ optional($contenu->region)->nom_region ?? 'Territoire non précisé' }}</span>
            <h1>{{ $contenu->titre }}</h1>
            <p>Créé le {{ $contenu->date_creation?->translatedFormat('j F Y') ?? 'date non renseignée' }}</p>
            <div class="author-detail-card__actions">
                <span class="author-status author-status--{{ $statusClass }}">{{ $statusLabel }}</span>
                <span class="author-status {{ $contenu->premium ? 'author-status--pending' : 'author-status--published' }}">{{ $contenu->premium ? 'Accès premium' : 'Accès libre' }}</span>
                @if($contenu->premium && $contenu->prix)
                    <span class="author-status author-status--draft">{{ number_format((float) $contenu->prix, 0, ',', ' ') }} FCFA</span>
                @endif
            </div>
        </header>
        <div class="author-detail-card__body">
            <dl class="author-detail-meta">
                <div><dt>Genre</dt><dd>{{ optional($contenu->type)->nom_contenu ?? 'Non précisé' }}</dd></div>
                <div><dt>Territoire</dt><dd>{{ optional($contenu->region)->nom_region ?? 'Non précisé' }}</dd></div>
                <div><dt>Langue</dt><dd>{{ optional($contenu->langue)->nom_langue ?? 'Non précisée' }}</dd></div>
                <div><dt>Accès</dt><dd>{{ $contenu->premium ? 'Premium · ' . number_format((float) $contenu->prix, 0, ',', ' ') . ' FCFA' : 'Libre et gratuit' }}</dd></div>
            </dl>

            <section class="author-detail-copy" aria-labelledby="story-copy-title">
                <h2 id="story-copy-title">Le récit</h2>
                {!! nl2br(e($contenu->texte)) !!}
            </section>

            <section class="author-detail-section" aria-labelledby="story-comments-title">
                <h2 id="story-comments-title"><i class="bi bi-chat-heart me-2" aria-hidden="true"></i>Échanges autour du récit</h2>
                @if($contenu->commentaires->isEmpty())
                    <div class="role-empty-inline"><i class="bi bi-chat-square-text" aria-hidden="true"></i><div><strong>Pas encore de commentaire</strong><span>Les retours des lecteurs apparaîtront ici.</span></div></div>
                @else
                    <ul class="author-detail-comments">
                        @foreach($contenu->commentaires as $commentaire)
                            <li><strong>{{ $commentaire->utilisateur->prenom ?? $commentaire->nom ?? 'Lecteur' }} :</strong> {{ $commentaire->texte }}</li>
                        @endforeach
                    </ul>
                @endif
            </section>

            <section class="author-detail-section d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div><strong class="d-block">Vous souhaitez retirer ce récit ?</strong><span class="small text-muted">Cette action supprimera aussi les médias associés.</span></div>
                <form method="POST" action="{{ route('auteur.contenus.destroy', $contenu->id_contenu) }}" onsubmit="return confirm('Supprimer ce récit et ses médias associés ?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger"><i class="bi bi-trash me-1" aria-hidden="true"></i> Supprimer le récit</button>
                </form>
            </section>
        </div>
    </article>
</div>
@endsection
