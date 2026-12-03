@php
    $routePrefix = auth()->user()->role->nom === 'Modérateur' ? 'moderateur.demandes-auteur' : 'admin.demandes-auteur';
    $domainLabels = [
        'histoire' => 'Histoire et mémoires', 'arts_artisanat' => 'Arts, artisanat et pratiques culturelles',
        'langues_oralite' => 'Langues, oralité et littérature', 'patrimoine' => 'Patrimoine matériel et immatériel',
        'photographie_video' => 'Photographie, audio et vidéo', 'recherche_enseignement' => 'Recherche et enseignement',
        'actualites_societe' => 'Actualités et vie de société', 'autre' => 'Autre domaine culturel',
    ];
@endphp

<div class="{{ auth()->user()->role->nom === 'Modérateur' ? 'role-page' : 'container-fluid py-2' }}">
    <a href="{{ route($routePrefix . '.index', ['status' => $application->statut]) }}" class="btn btn-link px-0 mb-3"><i class="bi bi-arrow-left"></i> Retour aux demandes</a>
    @if(auth()->user()->role->nom === 'Modérateur')
        <div class="role-page-heading"><div><span class="role-eyebrow"><i class="bi bi-feather"></i> DOSSIER CANDIDAT·E</span><h1>{{ $application->utilisateur->prenom }} {{ $application->utilisateur->nom }}</h1><p>Demande reçue le {{ $application->created_at->format('d/m/Y à H:i') }} · {{ $application->email_contact }}</p></div><span class="author-application-state author-application-state--{{ $application->statut }}">{{ ['pending' => 'À examiner', 'approved' => 'Acceptée', 'rejected' => 'Rejetée'][$application->statut] }}</span></div>
    @else
        <div class="mb-4"><div class="text-uppercase small fw-bold text-secondary mb-2">DOSSIER CANDIDAT·E</div><h1 class="h2">{{ $application->utilisateur->prenom }} {{ $application->utilisateur->nom }}</h1><p class="text-secondary">Demande reçue le {{ $application->created_at->format('d/m/Y à H:i') }} · {{ $application->email_contact }}</p></div>
    @endif

    <div class="author-application-detail-grid">
        <div class="{{ auth()->user()->role->nom === 'Modérateur' ? 'role-panel' : 'card shadow-sm border-0 p-4' }}">
            <h2 class="h5">Présentation</h2><p class="author-application-prose">{{ $application->presentation }}</p>
            <h2 class="h5 mt-4">Motivation et projet éditorial</h2><p class="author-application-prose">{{ $application->motivation }}</p>
            <h2 class="h5 mt-4">Expériences et projets antérieurs</h2><p class="author-application-prose">{{ $application->experience ?: 'Aucun élément renseigné.' }}</p>
            @if($application->liens_portfolio)
                <h2 class="h5 mt-4">Portfolio et travaux</h2><ul class="author-application-links">@foreach($application->liens_portfolio as $link)<li><a href="{{ $link }}" target="_blank" rel="noopener noreferrer">{{ $link }} <i class="bi bi-box-arrow-up-right"></i></a></li>@endforeach</ul>
            @endif
        </div>

        <aside class="{{ auth()->user()->role->nom === 'Modérateur' ? 'role-panel' : 'card shadow-sm border-0 p-4' }}">
            <h2 class="h5">Repères</h2>
            <dl class="author-application-facts">
                <dt>E-mail de réponse</dt><dd><a href="mailto:{{ $application->email_contact }}">{{ $application->email_contact }}</a></dd>
                <dt>Téléphone</dt><dd>{{ $application->telephone ?: 'Non renseigné' }}</dd>
                <dt>Ville / territoire</dt><dd>{{ $application->ville ?: 'Non renseigné' }}</dd>
                <dt>Activité</dt><dd>{{ $application->profession ?: 'Non renseignée' }}</dd>
                <dt>Domaines choisis</dt><dd>{{ implode(', ', array_map(fn ($domain) => $domainLabels[$domain] ?? $domain, $application->domaines ?? [])) }}</dd>
            </dl>
            @if($application->statut === 'pending')
                <hr>
                <h2 class="h5">Décision</h2>
                <p class="small text-secondary">En cas de rejet, un motif constructif est obligatoire et sera transmis au candidat ou à la candidate.</p>
                <form action="{{ route($routePrefix . '.decide', $application) }}" method="POST" id="author-application-decision-form">
                    @csrf
                    @method('PATCH')
                    <div class="mb-3"><label class="form-label" for="decision">Votre décision</label><select class="form-select" id="decision" name="decision" required><option value="">Choisir…</option><option value="approved" @selected(old('decision') === 'approved')>Accepter et attribuer le rôle Auteur</option><option value="rejected" @selected(old('decision') === 'rejected')>Rejeter la demande</option></select></div>
                    <div class="mb-3" id="decision-reason-wrap"><label class="form-label" for="motif_decision">Motif communiqué au candidat·e <span class="text-danger">*</span></label><textarea class="form-control" id="motif_decision" name="motif_decision" rows="5" minlength="20" maxlength="2000" placeholder="Expliquez les éléments à renforcer et, si possible, les prochaines étapes.">{{ old('motif_decision') }}</textarea><small class="form-text">À renseigner en cas de rejet.</small>@error('motif_decision')<small class="text-danger d-block">{{ $message }}</small>@enderror</div>
                    @error('decision')<small class="text-danger d-block mb-2">{{ $message }}</small>@enderror
                    <button class="btn {{ auth()->user()->role->nom === 'Modérateur' ? 'btn-success' : 'btn-primary' }} w-100" type="submit"><i class="bi bi-send"></i> Enregistrer et notifier</button>
                </form>
            @else
                <hr><div class="small text-secondary">Décidée le {{ $application->date_decision?->format('d/m/Y à H:i') }}@if($application->decideur) par {{ $application->decideur->prenom }} {{ $application->decideur->nom }}@endif</div>
                @if($application->motif_decision)<p class="mt-2 mb-0">{{ $application->motif_decision }}</p>@endif
                <form action="{{ route($routePrefix . '.email.resend', $application) }}" method="POST" class="mt-3">
                    @csrf
                    <button type="submit" class="btn btn-outline-secondary btn-sm"><i class="bi bi-envelope-arrow-up"></i> Renvoyer le courriel de décision</button>
                </form>
            @endif
        </aside>
    </div>
</div>

@if($application->statut === 'pending')
    @push('scripts')
    <script>
        (() => {
            const decision = document.getElementById('decision');
            const reasonWrap = document.getElementById('decision-reason-wrap');
            const reason = document.getElementById('motif_decision');
            const update = () => {
                const rejected = decision?.value === 'rejected';
                reasonWrap.hidden = !rejected;
                reason.required = rejected;
            };
            decision?.addEventListener('change', update);
            update();
        })();
    </script>
    @endpush
@endif
