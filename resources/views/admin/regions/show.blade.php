@extends('admin.layout')

@section('Content')
<div class="container">

    <div class="card shadow-sm border-0">

        <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><i class="bi bi-geo"></i> Détails de la région</h5>
        </div>

        <div class="card-body">
            <div class="row g-3 mb-4">
                <div class="col-sm-4"><div class="rounded border p-3 h-100"><span class="small text-muted d-block">Contenus publiés</span><strong class="fs-4">{{ $region->contenus_count }}</strong></div></div>
                <div class="col-sm-4"><div class="rounded border p-3 h-100"><span class="small text-muted d-block">Langues associées</span><strong class="fs-4">{{ $region->langues->count() }}</strong></div></div>
                <div class="col-sm-4"><div class="rounded border p-3 h-100"><span class="small text-muted d-block">Parcours créés</span><strong class="fs-4">{{ $parcours->count() }}</strong></div></div>
            </div>
            @if($region->image_couverture)
                <img src="{{ asset('storage/' . $region->image_couverture) }}" alt="Couverture de {{ $region->nom_region }}" class="img-fluid rounded-3 mb-4" style="width:100%;max-height:360px;object-fit:cover">
            @endif
            <table class="table table-bordered">
                <tr><th>Nom</th><td>{{ $region->nom_region }}</td></tr>
                <tr><th>Description</th><td>{{ $region->description }}</td></tr>
                <tr><th>Chef-lieu</th><td>{{ $region->chef_lieu ?: '—' }}</td></tr>
                <tr><th>Portrait culturel et historique</th><td style="white-space:pre-line">{{ $region->presentation_culturelle ?: '—' }}</td></tr>
                <tr><th>Repères géographiques</th><td style="white-space:pre-line">{{ $region->repere_geographique ?: '—' }}</td></tr>
                <tr><th>Population</th><td>{{ $region->population ? number_format($region->population, 0, ',', ' ') . ($region->annee_population ? ' habitants (' . $region->annee_population . ')' : ' habitants') : '—' }}</td></tr>
                <tr><th>Superficie</th><td>{{ $region->superficie ? number_format((float) $region->superficie, 2, ',', ' ') . ' km²' : '—' }}</td></tr>
                <tr><th>Localisation</th><td>{{ $region->localisation }}</td></tr>
                <tr><th>Source des repères chiffrés</th><td>{{ $region->source_donnees ?: '—' }}</td></tr>
                <tr><th>Coordonnées</th><td>{{ $region->latitude ?? '—' }}, {{ $region->longitude ?? '—' }}
                    @if(!is_null($region->latitude) && !is_null($region->longitude))
                        <a class="ms-2" href="https://www.google.com/maps/search/?api=1&amp;query={{ urlencode($region->latitude . ',' . $region->longitude) }}" target="_blank" rel="noopener">Voir la carte</a>
                    @endif
                </td></tr>
                <tr><th>Création</th><td>{{ $region->created_at }}</td></tr>
            </table>

            <div class="row g-4 mt-1">
                <section class="col-lg-6">
                    <h2 class="h6 fw-bold">Langues rattachées</h2>
                    @forelse($region->langues as $langue)
                        <span class="badge text-bg-light border me-1 mb-1">{{ $langue->nom_langue }}</span>
                    @empty
                        <p class="small text-muted">Aucune langue associée pour le moment.</p>
                    @endforelse
                </section>
                <section class="col-lg-6">
                    <h2 class="h6 fw-bold">Parcours culturels</h2>
                    @forelse($parcours as $item)
                        <div class="d-flex justify-content-between gap-2 border-bottom py-2"><span>{{ $item->titre }} <small class="text-muted">· {{ $item->etapes_count }} étapes</small></span><span class="badge {{ $item->statut === 'publie' ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $item->statut === 'publie' ? 'Publié' : 'Brouillon' }}</span></div>
                    @empty
                        <p class="small text-muted">Aucun parcours lié à ce territoire pour le moment.</p>
                    @endforelse
                </section>
            </div>
        </div>

        <div class="card-footer text-end">
            <a href="{{ route('admin.regions.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Retour
            </a>

            <a href="{{ route('admin.regions.edit', $region->id_region) }}" class="btn btn-warning">
                <i class="bi bi-pencil"></i> Modifier
            </a>
            <a href="{{ route('regions.show', $region) }}" target="_blank" rel="noopener" class="btn btn-primary">
                <i class="bi bi-box-arrow-up-right"></i> Voir la fiche publique
            </a>
        </div>

    </div>

</div>
@endsection
