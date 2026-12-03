@extends('moderateur.layout')

@section('title', 'Modifier un type de contenu — Modération')

@section('content')
<div class="role-page">
    <header class="role-page-heading"><div><span class="role-eyebrow">RÉFÉRENTIELS ÉDITORIAUX</span><h1>Modifier un type de contenu</h1><p>Les modifications s’appliqueront à la classification de la plateforme.</p></div><a href="{{ route('moderateur.type_contenus.index') }}" class="role-back-link"><i class="bi bi-arrow-left"></i> Retour aux types</a></header>
    <section class="role-panel">
        <form action="{{ route('moderateur.type_contenus.update', $typeContenu->id_type_contenu) }}" method="POST">
            @csrf @method('PUT')
            <div class="mb-3"><label for="nom_contenu" class="form-label">Nom du type</label><input id="nom_contenu" name="nom_contenu" class="form-control" value="{{ old('nom_contenu', $typeContenu->nom_contenu) }}" maxlength="255" required autofocus>@error('nom_contenu')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror</div>
            <div class="d-flex flex-wrap gap-2"><button class="role-button role-button--moderator" type="submit"><i class="bi bi-check-lg"></i> Enregistrer</button><a href="{{ route('moderateur.type_contenus.index') }}" class="btn btn-outline-secondary">Annuler</a></div>
        </form>
    </section>
</div>
@endsection
