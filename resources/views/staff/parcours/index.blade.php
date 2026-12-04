@extends($routePrefix === 'admin' ? 'admin.layout' : 'moderateur.layout')

@if($routePrefix === 'admin')
@section('Content')
@else
@section('content')
@endif
<div class="role-page">
    <header class="role-page-heading">
        <div><span class="role-eyebrow"><i class="bi bi-signpost-split"></i> DÉCOUVERTE DES TERRITOIRES</span><h1>Parcours culturels</h1><p>Composez des visites éditoriales, reliez des récits au terrain et publiez des repères vérifiés.</p></div>
        @if($schemaReady)<a href="{{ route($routePrefix . '.parcours.create') }}" class="btn {{ $routePrefix === 'admin' ? 'btn-primary' : 'role-button role-button--moderator' }}"><i class="bi bi-plus-lg"></i> Créer un parcours</a>@endif
    </header>

    @if($errors->any())<div class="alert alert-danger" role="alert">Le parcours n’a pas été enregistré. Vérifiez les champs signalés.</div>@endif
    @if(!$schemaReady)<div class="alert alert-warning" role="status">Les tables des parcours culturels ne sont pas encore installées. Appliquez la migration <code>2026_12_03_230000_create_cultural_itineraries_tables</code> pour activer cette section.</div>@endif
    <section class="role-panel">
        <div class="role-panel__heading"><div><span class="role-eyebrow">ÉDITION TERRITORIALE</span><h2>Itinéraires et journées</h2><p>Les brouillons sont privés. Seuls les parcours publiés apparaissent aux visiteurs.</p></div><span class="author-application-state author-application-state--approved">{{ $schemaReady ? $parcours->total() : 0 }} parcours</span></div>
        <div class="role-table-wrap">
            <table class="table role-table align-middle">
                <thead><tr><th>Parcours</th><th>Territoire</th><th>Proposé par</th><th>Étapes</th><th>Durée</th><th>État</th><th class="text-end">Actions</th></tr></thead>
                <tbody>
                    @forelse($parcours as $item)
                        <tr>
                            <td><strong>{{ $item->titre }}</strong><small class="d-block text-muted">{{ $item->accroche ?: Str::limit($item->description, 90) }}</small></td>
                            <td>{{ $item->region->nom_region }}</td>
                            <td>{{ $item->createur ? trim(($item->createur->prenom ?? '') . ' ' . ($item->createur->nom ?? '')) : 'Équipe éditoriale' }}</td>
                            <td>{{ $item->etapes_count }}</td>
                            <td>{{ $item->duree_label }}</td>
                            <td><span class="author-application-state author-application-state--{{ $item->statut === 'publie' ? 'approved' : ($item->statut === 'rejete' ? 'rejected' : 'pending') }}">{{ $item->statut === 'publie' ? 'Publié' : ($item->statut === 'rejete' ? 'Rejeté · à corriger' : ($item->createur ? 'À examiner' : 'Brouillon')) }}</span></td>
                            <td class="text-end text-nowrap"><a href="{{ route($routePrefix . '.parcours.edit', $item) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil-square"></i> Modifier</a>
                                <form action="{{ route($routePrefix . '.parcours.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer ce parcours et toutes ses étapes ?')">@csrf @method('DELETE')<button type="submit" class="btn btn-sm btn-outline-danger" aria-label="Supprimer {{ $item->titre }}"><i class="bi bi-trash"></i></button></form>
                            </td>
                        </tr>
                    @empty
                        @if(!$schemaReady)
                            <tr><td colspan="7" class="text-center text-muted py-4">La liste sera disponible après l’installation des tables de parcours.</td></tr>
                        @else
                        <tr><td colspan="7"><div class="cb-journey-empty"><i class="bi bi-map"></i><h2>Aucun parcours créé</h2><p>Commencez par choisir un territoire, puis construisez les étapes de la visite. Vous pourrez garder le parcours en brouillon avant sa publication.</p><a href="{{ route($routePrefix . '.parcours.create') }}" class="btn {{ $routePrefix === 'admin' ? 'btn-primary' : 'role-button role-button--moderator' }} mt-3"><i class="bi bi-plus-lg"></i> Créer le premier parcours</a></div></td></tr>
                        @endif
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($schemaReady && $parcours->hasPages())<div class="pt-3">{{ $parcours->links() }}</div>@endif
    </section>
</div>
@endsection
