@extends('auteur.layout')

@section('title', 'Mes parcours — Danxomè')

@section('Content')
<div class="role-page">
    <header class="role-page-heading">
        <div>
            <span class="role-eyebrow"><i class="bi bi-signpost-split"></i> VOS ITINÉRAIRES CULTURELS</span>
            <h1>Mes parcours</h1>
            <p>Composez des journées de découverte en reliant des lieux, des activités et vos récits.</p>
        </div>
        <a href="{{ route('auteur.parcours.create') }}" class="btn role-button role-button--author"><i class="bi bi-plus-lg"></i> Créer un parcours</a>
    </header>

    <div class="alert alert-info d-flex gap-2 align-items-start" role="status">
        <i class="bi bi-info-circle-fill mt-1"></i>
        <span>Vos parcours sont enregistrés en brouillon et soumis à l’équipe éditoriale avant publication. Vous ne pouvez gérer que les parcours que vous avez créés.</span>
    </div>

    <section class="role-panel">
        <div class="role-panel__heading">
            <div><span class="role-eyebrow">VOTRE COLLECTION</span><h2>Parcours proposés</h2><p>{{ $parcours->total() }} parcours créé(s)</p></div>
            <span class="role-panel__symbol"><i class="bi bi-map"></i></span>
        </div>

        @if($parcours->isNotEmpty())
            <div class="table-responsive">
                <table class="table role-table align-middle mb-0">
                    <thead><tr><th>Parcours</th><th>Territoire</th><th>Étapes</th><th>État éditorial</th><th class="text-end">Actions</th></tr></thead>
                    <tbody>
                    @foreach($parcours as $item)
                        <tr>
                            <td><strong>{{ $item->titre }}</strong><small class="d-block text-muted">Modifié {{ $item->updated_at?->diffForHumans() }}</small></td>
                            <td>{{ $item->region->nom_region ?? 'Territoire indisponible' }}</td>
                            <td>{{ $item->etapes_count }}</td>
                            <td>
                                @if($item->statut === 'publie')
                                    <span class="badge rounded-pill text-bg-success">Publié</span>
                                @elseif($item->statut === 'rejete')
                                    <span class="badge rounded-pill text-bg-danger">À corriger · rejeté</span>
                                @else
                                    <span class="badge rounded-pill text-bg-warning">En attente de validation</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('auteur.parcours.edit', $item) }}" class="btn btn-sm btn-outline-secondary" aria-label="Modifier {{ $item->titre }}"><i class="bi bi-pencil-square"></i><span class="d-none d-md-inline ms-1">Modifier</span></a>
                                    <form method="POST" action="{{ route('auteur.parcours.destroy', $item) }}" onsubmit="return confirm('Supprimer ce parcours et toutes ses étapes ?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" type="submit" aria-label="Supprimer {{ $item->titre }}"><i class="bi bi-trash3"></i><span class="d-none d-md-inline ms-1">Supprimer</span></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-3">{{ $parcours->links() }}</div>
        @else
            <div class="role-empty-state">
                <span><i class="bi bi-signpost"></i></span>
                <strong>Votre premier parcours peut commencer ici</strong>
                <p>Reliez plusieurs étapes pour proposer une expérience culturelle cohérente, d’une demi-journée ou d’une journée.</p>
                <a href="{{ route('auteur.parcours.create') }}" class="btn role-button role-button--author"><i class="bi bi-plus-lg"></i> Composer mon premier parcours</a>
            </div>
        @endif
    </section>
</div>
@endsection
