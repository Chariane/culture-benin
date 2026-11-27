@extends('moderateur.layout')

@section('title', 'Lire un récit — Modération')

@section('content')
@php
    $statusTone = $contenu->statut === 'Bon' ? 'approved' : ($contenu->statut === 'Médiocre' ? 'revision' : 'pending');
@endphp
<div class="role-page">
    <div class="role-page-heading">
        <div><span class="role-eyebrow">LECTURE ÉDITORIALE · RÉCIT N° {{ $contenu->id_contenu }}</span><h1>{{ $contenu->titre }}</h1><p>Vérifiez le récit, sa provenance et ses repères avant de prendre une décision.</p></div>
        <a href="{{ route('moderateur.contenus.en_attente') }}" class="role-back-link"><i class="bi bi-arrow-left"></i> Retour à la file</a>
    </div>
    <section class="moderator-content-meta">
        <div><span class="moderator-status-pill moderator-status-pill--{{ $statusTone }}"><i class="bi bi-circle-fill"></i>{{ $contenu->statut === 'Médiocre' ? 'À retravailler' : ($contenu->statut === 'En attente' ? 'En relecture' : 'Publié') }}</span></div>
        <div><i class="bi bi-person"></i><span><small>Auteur</small><strong>{{ trim(($contenu->auteur->prenom ?? '') . ' ' . ($contenu->auteur->nom ?? '')) ?: 'Auteur non renseigné' }}</strong></span></div>
        <div><i class="bi bi-calendar3"></i><span><small>Soumis le</small><strong>{{ optional($contenu->date_creation)->translatedFormat('j F Y') ?? 'Date non renseignée' }}</strong></span></div>
        <div><i class="bi bi-bookmark"></i><span><small>Genre</small><strong>{{ $contenu->type->nom_contenu ?? 'Non précisé' }}</strong></span></div>
        <div><i class="bi bi-geo-alt"></i><span><small>Région</small><strong>{{ $contenu->region->nom_region ?? 'Non précisée' }}</strong></span></div>
        <div><i class="bi bi-translate"></i><span><small>Langue</small><strong>{{ $contenu->langue->nom_langue ?? 'Non précisée' }}</strong></span></div>
    </section>

    <div class="moderator-reading-layout">
        <article class="role-panel moderator-reading-panel">
            <div class="moderator-reading-panel__eyebrow"><i class="bi bi-journal-text"></i> TEXTE DU RÉCIT</div>
            <div class="moderator-reading-copy">{!! nl2br(e($contenu->texte)) !!}</div>
            @if($contenu->medias && $contenu->medias->isNotEmpty())
                <div class="moderator-media-list"><h2><i class="bi bi-paperclip"></i> Médias associés</h2><div>
                    @foreach($contenu->medias as $media)
                        <a href="{{ Storage::disk('public')->url($media->chemin) }}" target="_blank" rel="noopener"><i class="bi bi-file-earmark-arrow-up"></i>{{ basename($media->chemin) }}<i class="bi bi-box-arrow-up-right"></i></a>
                    @endforeach
                </div></div>
            @endif
        </article>

        <aside class="role-panel moderator-decision-panel">
            <span class="role-eyebrow">VOTRE DÉCISION</span>
            <h2>Comment accompagner ce récit ?</h2>
            <p>Valider le rend accessible aux lecteurs. Le renvoyer à retravailler permet à l’auteur de l’améliorer.</p>
            <form action="{{ route('moderateur.contenus.change_statut', $contenu->id_contenu) }}" method="POST" class="moderator-decision-form">
                @csrf<input type="hidden" name="statut" value="Bon">
                <button class="btn role-button role-button--approve" type="submit"><i class="bi bi-check2-circle"></i> Valider le récit</button>
            </form>
            <form action="{{ route('moderateur.contenus.change_statut', $contenu->id_contenu) }}" method="POST" class="moderator-decision-form" onsubmit="return confirm('Renvoyer ce récit à l’auteur pour qu’il puisse le retravailler ?')">
                @csrf<input type="hidden" name="statut" value="Médiocre">
                <button class="btn role-button role-button--revise" type="submit"><i class="bi bi-arrow-return-left"></i> Demander une révision</button>
            </form>
            <div class="moderator-decision-footnote"><i class="bi bi-info-circle"></i> Cette décision sera associée à votre compte et datée.</div>
        </aside>
    </div>
</div>
@endsection
