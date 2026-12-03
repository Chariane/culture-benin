@extends('moderateur.layout')

@section('title', 'Détail du type de contenu — Modération')

@section('content')
<div class="role-page">
    <header class="role-page-heading"><div><span class="role-eyebrow">RÉFÉRENTIELS ÉDITORIAUX</span><h1>Détail du type</h1><p>Informations du format de contenu sélectionné.</p></div><a href="{{ route('moderateur.type_contenus.index') }}" class="role-back-link"><i class="bi bi-arrow-left"></i> Retour aux types</a></header>
    <section class="role-panel">
        <dl class="row mb-0"><dt class="col-sm-3">Identifiant</dt><dd class="col-sm-9">{{ $typeContenu->id_type_contenu }}</dd><dt class="col-sm-3">Nom</dt><dd class="col-sm-9">{{ $typeContenu->nom_contenu }}</dd><dt class="col-sm-3">Créé le</dt><dd class="col-sm-9">{{ $typeContenu->created_at?->format('d/m/Y H:i') ?? '—' }}</dd></dl>
        <div class="d-flex gap-2 mt-4"><a href="{{ route('moderateur.type_contenus.edit', $typeContenu->id_type_contenu) }}" class="role-button role-button--moderator"><i class="bi bi-pencil-square"></i> Modifier</a><a href="{{ route('moderateur.type_contenus.index') }}" class="btn btn-outline-secondary">Fermer</a></div>
    </section>
</div>
@endsection
