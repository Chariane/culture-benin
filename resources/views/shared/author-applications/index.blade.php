@php
    $routePrefix = auth()->user()->role->nom === 'Modérateur' ? 'moderateur.demandes-auteur' : 'admin.demandes-auteur';
    $statusLabels = ['pending' => 'À examiner', 'approved' => 'Acceptées', 'rejected' => 'Rejetées'];
@endphp

<div class="{{ auth()->user()->role->nom === 'Modérateur' ? 'role-page' : 'container-fluid py-2' }}">
    @if(auth()->user()->role->nom === 'Modérateur')
        <div class="role-page-heading"><div><span class="role-eyebrow"><i class="bi bi-feather"></i> COMMUNAUTÉ DANXOMÈ</span><h1>Demandes d’auteur·e</h1><p>Découvrez les parcours et les voix qui souhaitent contribuer à la revue.</p></div><span class="author-application-state author-application-state--pending">{{ $counts['pending'] }} en attente</span></div>
    @else
        <div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-4"><div><div class="text-uppercase small fw-bold text-secondary mb-2">COMMUNAUTÉ · CONTRIBUTIONS</div><h1 class="h2 mb-1">Demandes d’auteur·e</h1><p class="text-secondary mb-0">Examinez les dossiers et accompagnez les nouvelles voix de Danxomè.</p></div><span class="badge text-bg-warning">{{ $counts['pending'] }} en attente</span></div>
    @endif

    <nav class="author-application-tabs" aria-label="Filtrer les demandes">
        @foreach($statusLabels as $key => $label)
            <a href="{{ route($routePrefix . '.index', ['status' => $key]) }}" class="{{ $status === $key ? 'is-active' : '' }}">{{ $label }} <span>{{ $counts[$key] }}</span></a>
        @endforeach
    </nav>

    <section class="{{ auth()->user()->role->nom === 'Modérateur' ? 'role-panel' : 'card shadow-sm border-0' }}">
        @if(auth()->user()->role->nom === 'Modérateur')<div class="role-panel__heading mb-3"><div><span class="role-eyebrow">{{ $statusLabels[$status] }}</span><h3>Dossiers récents</h3></div></div>@endif
        <div class="table-responsive">
            <table class="table align-middle mb-0 {{ auth()->user()->role->nom === 'Modérateur' ? 'role-table' : 'table-hover' }}">
                <thead><tr><th>Candidat·e</th><th>Domaines</th><th>Activité</th><th>Reçue le</th><th>Statut</th><th><span class="visually-hidden">Action</span></th></tr></thead>
                <tbody>
                    @forelse($applications as $application)
                        <tr>
                            <td><strong>{{ $application->utilisateur->prenom }} {{ $application->utilisateur->nom }}</strong><small class="d-block text-secondary">{{ $application->email_contact }}</small></td>
                            <td>{{ implode(', ', array_map(fn ($domain) => str_replace('_', ' ', $domain), $application->domaines ?? [])) }}</td>
                            <td>{{ $application->profession ?: '—' }}</td>
                            <td>{{ $application->created_at->format('d/m/Y') }}</td>
                            <td><span class="author-application-state author-application-state--{{ $application->statut }}">{{ $statusLabels[$application->statut] }}</span></td>
                            <td class="text-end"><a class="btn btn-sm {{ auth()->user()->role->nom === 'Modérateur' ? 'btn-outline-success' : 'btn-outline-primary' }}" href="{{ route($routePrefix . '.show', $application) }}">Examiner <i class="bi bi-arrow-right"></i></a></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center py-5 text-secondary">Aucune demande dans cette catégorie.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $applications->links() }}</div>
    </section>
</div>
