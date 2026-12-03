@extends('admin.layout')

@section('Content')
<div class="container-fluid admin-dashboard finance-admin-page">
    <section class="admin-cultural-hero mb-4" aria-labelledby="finance-title">
        <div class="admin-cultural-hero__copy">
            <span class="admin-cultural-hero__eyebrow"><i class="bi bi-cash-stack"></i> FINANCES DE LA PLATEFORME</span>
            <h1 id="finance-title">Ventes et rémunérations</h1>
            <p>Suivez les encaissements premium, les parts dues aux auteurs, les décisions de modération et les versements saisis.</p>
        </div>
        <div class="admin-cultural-hero__seal"><i class="bi bi-shield-check"></i> Suivi financier</div>
    </section>

    @if($migrationsRequired)
        <div class="alert alert-warning mb-4" role="status">
            <i class="bi bi-exclamation-triangle me-2"></i>
            Le registre des versements ou les coordonnées Mobile Money ne sont pas entièrement installés. L’historique contient des migrations initiales en attente alors que les tables existent déjà : évitez <code>php artisan migrate</code> sans ciblage. Appliquez les migrations financières ciblées 170000, 180000, 190000, puis 210000 dans l’ordre.
        </div>
    @endif

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3"><article class="card admin-stat-card p-3 h-100"><span class="admin-stat-card__icon"><i class="bi bi-receipt"></i></span><h6>Ventes confirmées</h6><strong class="h3 mb-0">{{ number_format($totaux['ventes'], 0, ',', ' ') }}</strong></article></div>
        <div class="col-sm-6 col-xl-3"><article class="card admin-stat-card p-3 h-100"><span class="admin-stat-card__icon"><i class="bi bi-wallet2"></i></span><h6>Total encaissé</h6><strong class="h3 mb-0">{{ number_format($totaux['encaissements'], 0, ',', ' ') }} XOF</strong></article></div>
        <div class="col-sm-6 col-xl-3"><article class="card admin-stat-card p-3 h-100"><span class="admin-stat-card__icon"><i class="bi bi-person-heart"></i></span><h6>Parts auteurs acquises</h6><strong class="h3 mb-0">{{ number_format($totaux['parts_auteur'], 0, ',', ' ') }} XOF</strong><small>{{ config('finance.author_share_percentage', 40) }} % des ventes premium</small></article></div>
        <div class="col-sm-6 col-xl-3"><article class="card admin-stat-card p-3 h-100"><span class="admin-stat-card__icon"><i class="bi bi-send-check"></i></span><h6>Versements enregistrés</h6><strong class="h3 mb-0">{{ number_format($totaux['versements'], 0, ',', ' ') }} XOF</strong></article></div>
    </div>

    <section class="card shadow-sm p-3 p-lg-4 mb-4">
        <div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-3"><div><span class="text-uppercase small fw-bold text-muted">RÉPARTITION DES VENTES</span><h2 class="h4 mb-1">Regroupement par auteur</h2><p class="text-muted mb-0">La part auteur est de 40 % des ventes premium confirmées. Les versements sont mis en file pour la fin du mois à partir de 1 000 XOF.</p></div></div>
        <div class="table-responsive">
            <table class="table align-middle">
                <thead><tr><th>Auteur</th><th>Ventes</th><th>Brut encaissé</th><th>Part auteur</th><th>Déjà versé</th><th>Disponible</th><th>Déclencher FedaPay</th></tr></thead>
                <tbody>
                @forelse($auteurs as $auteur)
                    <tr>
                        <td><strong>{{ $auteur->prenom }} {{ $auteur->nom }}</strong><small class="d-block text-muted">{{ $auteur->email }}</small></td>
                        <td>{{ $auteur->ventes_count }}</td>
                        <td class="text-nowrap">{{ number_format($auteur->ventes_brutes, 0, ',', ' ') }} XOF</td>
                        <td class="text-nowrap">{{ number_format($auteur->part_auteur, 0, ',', ' ') }} XOF</td>
                        <td class="text-nowrap">{{ number_format($auteur->total_verse, 0, ',', ' ') }} XOF</td>
                        <td class="text-nowrap fw-bold">{{ number_format($auteur->solde_a_verser, 0, ',', ' ') }} XOF</td>
                        <td>
                            @if($migrationsRequired)
                                <span class="text-muted small">Migration nécessaire pour enregistrer</span>
                            @elseif($auteur->solde_a_verser > 0)
                                <form action="{{ route('admin.versements.store') }}" method="POST" class="finance-payout-form">
                                    @csrf<input type="hidden" name="id_destinataire" value="{{ $auteur->id_utilisateur }}"><input type="hidden" name="role_destinataire" value="Auteur">
                                    <input class="form-control form-control-sm" name="telephone_destinataire" type="tel" value="{{ $auteur->telephone_mobile_money }}" placeholder="+229 97 00 00 00" autocomplete="tel" pattern="[+0-9 ().-]{8,24}" required aria-label="Téléphone Mobile Money de {{ $auteur->prenom }} {{ $auteur->nom }}">
                                    <select class="form-select form-select-sm" name="mode_fedapay" aria-label="Opérateur Mobile Money" required><option value="mtn_open" @selected($auteur->mode_mobile_money === 'mtn_open')>MTN Bénin</option><option value="moov" @selected($auteur->mode_mobile_money === 'moov')>Moov Bénin</option><option value="sbin" @selected($auteur->mode_mobile_money === 'sbin')>Celtis Bénin</option></select>
                                @if($auteur->solde_a_verser >= 1000)<button class="btn btn-sm btn-success" type="submit"><i class="bi bi-calendar-check"></i> Inscrire {{ number_format(min(500000, floor($auteur->solde_a_verser)), 0, ',', ' ') }} XOF</button>@else<span class="small text-muted">Versement dès 1 000 XOF</span>@endif
                                </form>
                            @else<span class="text-muted small">Aucun solde à verser</span>@endif
                        </td>
                    </tr>
                @empty<tr><td colspan="7" class="text-center text-muted py-4">Aucun auteur enregistré.</td></tr>@endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="card shadow-sm p-3 p-lg-4 mb-4">
        <div class="mb-3"><span class="text-uppercase small fw-bold text-muted">ACTIVITÉ DE MODÉRATION</span><h2 class="h4 mb-1">Décisions et rémunérations</h2><p class="text-muted mb-0">L’administration fixe le montant des modérateurs et l’inscrit à l’échéance mensuelle. Minimum par versement : 1 000 XOF ; FedaPay vérifie ensuite le solde marchand disponible.</p></div>
        <div class="table-responsive">
            <table class="table align-middle">
                <thead><tr><th>Modérateur</th><th>Validés</th><th>Rejetés / à reprendre</th><th>Total versé</th><th>Déclencher FedaPay</th></tr></thead>
                <tbody>
                @forelse($moderateurs as $moderateur)
                    <tr>
                        <td><strong>{{ $moderateur->prenom }} {{ $moderateur->nom }}</strong><small class="d-block text-muted">{{ $moderateur->email }}</small></td>
                        <td>{{ $moderateur->decisions->valides ?? 0 }}</td><td>{{ $moderateur->decisions->rejetes ?? 0 }}</td>
                        <td class="text-nowrap">{{ number_format($moderateur->total_verse, 0, ',', ' ') }} XOF</td>
                        <td>
                            @if($migrationsRequired)
                                <span class="text-muted small">Migration nécessaire pour enregistrer</span>
                            @else
                            <form action="{{ route('admin.versements.store') }}" method="POST" class="finance-payout-form">
                                @csrf<input type="hidden" name="id_destinataire" value="{{ $moderateur->id_utilisateur }}"><input type="hidden" name="role_destinataire" value="Modérateur">
                                <input class="form-control form-control-sm" name="montant" type="number" min="1000" max="500000" step="1" placeholder="Montant XOF (min. 1 000)" required aria-label="Montant à verser à {{ $moderateur->prenom }} {{ $moderateur->nom }}">
                                <input class="form-control form-control-sm" name="telephone_destinataire" type="tel" value="{{ $moderateur->telephone_mobile_money }}" placeholder="+229 97 00 00 00" autocomplete="tel" pattern="[+0-9 ().-]{8,24}" required aria-label="Téléphone Mobile Money de {{ $moderateur->prenom }} {{ $moderateur->nom }}">
                                <select class="form-select form-select-sm" name="mode_fedapay" aria-label="Opérateur Mobile Money" required><option value="mtn_open" @selected($moderateur->mode_mobile_money === 'mtn_open')>MTN Bénin</option><option value="moov" @selected($moderateur->mode_mobile_money === 'moov')>Moov Bénin</option><option value="sbin" @selected($moderateur->mode_mobile_money === 'sbin')>Celtis Bénin</option></select>
                                <button class="btn btn-sm btn-success" type="submit"><i class="bi bi-calendar-check"></i> Inscrire au versement mensuel</button>
                            </form>
                            @endif
                        </td>
                    </tr>
                @empty<tr><td colspan="5" class="text-center text-muted py-4">Aucun modérateur enregistré.</td></tr>@endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="card shadow-sm p-3 p-lg-4">
        <div class="mb-3"><span class="text-uppercase small fw-bold text-muted">JOURNAL DES VERSEMENTS</span><h2 class="h4 mb-0">Échéances et paiements FedaPay</h2><p class="text-muted">Les versements autorisés d’au moins 1 000 XOF sont envoyés à FedaPay en fin de mois. Seuls les versements confirmés sont comptabilisés comme payés.</p></div>
        <div class="table-responsive"><table class="table align-middle mb-0"><thead><tr><th>Date</th><th>Bénéficiaire</th><th>Rôle</th><th>Montant</th><th>Statut</th><th>Mode / référence</th><th>Action</th></tr></thead><tbody>
            @forelse($versementsRecents as $versement)
                <tr><td>{{ ($versement->date_demande ?? $versement->created_at)?->format('d/m/Y H:i') }}</td><td>{{ $versement->destinataire?->prenom }} {{ $versement->destinataire?->nom }}</td><td>{{ $versement->role_destinataire }}</td><td class="fw-bold">{{ number_format($versement->montant, 0, ',', ' ') }} {{ $versement->devise }}</td><td><span class="badge text-bg-{{ $versement->statut === 'sent' ? 'success' : ($versement->statut === 'failed' ? 'danger' : 'warning') }}">{{ ['requested' => ($versement->role_destinataire === 'Modérateur' && !$versement->id_admin ? 'En attente d’approbation' : 'Échéance mensuelle'), 'processing' => 'En cours', 'sent' => 'Payé', 'failed' => 'Échec'][$versement->statut] ?? $versement->statut }}</span>@if($versement->erreur_fedapay)<small class="d-block text-danger">{{ $versement->erreur_fedapay }}</small>@endif</td><td>{{ $versement->methode ?: '—' }}<small class="d-block text-muted">{{ $versement->reference ?: '' }}</small></td><td>
                    @if($versement->statut === 'requested' && $versement->role_destinataire === 'Modérateur' && !$versement->id_admin)
                        <form action="{{ route('admin.versements.approve', $versement) }}" method="POST">@csrf<button class="btn btn-sm btn-outline-success" type="submit">Approuver pour fin de mois</button></form>
                    @elseif($versement->statut === 'requested')
                        <span class="small text-muted">À l’échéance mensuelle</span>
                    @elseif($versement->fedapay_payout_id && $versement->statut !== 'sent')
                        <form action="{{ route('admin.versements.refresh', $versement) }}" method="POST">@csrf<button class="btn btn-sm btn-outline-primary" type="submit">Vérifier le statut</button></form>
                    @elseif($versement->statut === 'failed' && !$versement->fedapay_payout_id)
                        <span class="small text-muted">Nouvel essai à la prochaine échéance mensuelle</span>
                    @else — @endif
                </td></tr>
            @empty<tr><td colspan="7" class="text-center text-muted py-4">Aucune demande ou aucun versement enregistré.</td></tr>@endforelse
        </tbody></table></div>
    </section>
</div>
<style>
.finance-payout-form{display:grid;grid-template-columns:repeat(2,minmax(110px,1fr));gap:6px;min-width:360px}.finance-payout-form button{grid-column:1/-1;justify-self:start}.finance-admin-page .table{font-size:.86rem}.finance-admin-page .card{border:1px solid rgba(13,46,34,.1);border-radius:16px}@media(max-width:768px){.finance-payout-form{min-width:300px}}
</style>
@endsection
