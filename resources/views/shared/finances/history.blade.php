@extends($layout)

@section($section)
<div class="role-page finance-history-page">
    @if(session('success'))<div class="alert alert-success" role="status">{{ session('success') }}</div>@endif
    @if(session('error'))<div class="alert alert-danger" role="alert">{{ session('error') }}</div>@endif
    @if($migrationsRequired)
        <div class="alert alert-warning" role="status"><i class="bi bi-exclamation-triangle me-2"></i>Les ventes sont estimées depuis les achats confirmés. L’historique des versements sera disponible après l’application des migrations par l’administration.</div>
    @endif
    <section class="role-panel finance-history-hero">
        <div><span class="role-eyebrow">SUIVI DE RÉMUNÉRATION</span><h1>{{ $title }}</h1><p>Consultez les montants enregistrés et les versements transmis par l’administration.</p></div>
    </section>

    @if($role === 'Auteur')
        <section class="role-metrics finance-history-metrics" aria-label="Récapitulatif des ventes">
            <article class="role-metric role-metric--green"><span class="role-metric__icon"><i class="bi bi-receipt"></i></span><div><span>Ventes brutes</span><strong>{{ number_format($grossSales, 0, ',', ' ') }}</strong><small>XOF encaissés</small></div></article>
            <article class="role-metric role-metric--gold"><span class="role-metric__icon"><i class="bi bi-percent"></i></span><div><span>Votre part cumulée</span><strong>{{ number_format($totalEarned, 0, ',', ' ') }}</strong><small>XOF attribués</small></div></article>
            <article class="role-metric role-metric--clay"><span class="role-metric__icon"><i class="bi bi-hourglass-split"></i></span><div><span>Reste à verser</span><strong>{{ number_format($balance, 0, ',', ' ') }}</strong><small>XOF disponibles</small></div></article>
        </section>

        <section class="role-panel mt-4">
            <div class="role-panel__heading"><div><span class="role-eyebrow">TRANSACTIONS CONFIRMÉES</span><h2>Ventes de contenus premium</h2></div></div>
            <div class="table-responsive"><table class="table role-table finance-history-table"><thead><tr><th>Date</th><th>Contenu vendu</th><th>Prix payé</th><th>Votre part</th><th>Statut</th></tr></thead><tbody>
                @forelse($sales as $sale)
                    <tr><td>{{ $sale->date_paiement?->format('d/m/Y H:i') }}</td><td>{{ $sale->contenu?->titre ?? 'Contenu supprimé' }}</td><td>{{ number_format($sale->montant, 0, ',', ' ') }} XOF</td><td class="fw-bold">{{ number_format($sale->part_auteur ?? 0, 0, ',', ' ') }} XOF</td><td><span class="badge text-bg-success">Confirmée</span></td></tr>
                @empty<tr><td colspan="5" class="text-center py-4">Aucune vente premium confirmée pour le moment.</td></tr>@endforelse
            </tbody></table></div>
            @if($sales->hasPages())<div class="pt-3">{{ $sales->links() }}</div>@endif
        </section>
    @endif

    <section class="role-panel mt-4">
        <div class="role-panel__heading"><div><span class="role-eyebrow">VERSEMENTS ADMINISTRATIFS</span><h2>Historique des paiements reçus</h2><p>Total enregistré : <strong>{{ number_format($totalVerse, 0, ',', ' ') }} XOF</strong></p></div></div>
        <div class="table-responsive"><table class="table role-table finance-history-table"><thead><tr><th>Date</th><th>Montant</th><th>Statut</th><th>Mode</th><th>Référence FedaPay</th><th>Note</th></tr></thead><tbody>
            @forelse($versements as $versement)
                <tr><td>{{ ($versement->date_versement ?? $versement->date_demande ?? $versement->created_at)?->format('d/m/Y H:i') }}</td><td class="fw-bold">{{ number_format($versement->montant, 0, ',', ' ') }} {{ $versement->devise }}</td><td><span class="badge text-bg-{{ $versement->statut === 'sent' ? 'success' : ($versement->statut === 'failed' ? 'danger' : 'warning') }}">{{ ['requested' => 'En attente de l’administration', 'processing' => 'Traitement FedaPay', 'sent' => 'Payé', 'failed' => 'Échec'][ $versement->statut ] ?? $versement->statut }}</span></td><td>{{ $versement->methode ?: '—' }}</td><td>{{ $versement->reference ?: '—' }}</td><td>{{ $versement->erreur_fedapay ?: ($versement->note ?: '—') }}</td></tr>
            @empty<tr><td colspan="6" class="text-center py-4">Aucune demande de versement n’a encore été enregistrée.</td></tr>@endforelse
        </tbody></table></div>
        @if($versements->hasPages())<div class="pt-3">{{ $versements->links() }}</div>@endif
    </section>

    @if(!$migrationsRequired)
        <section class="role-panel mt-4">
            <div class="role-panel__heading"><div><span class="role-eyebrow">VERSEMENT MOBILE MONEY</span><h2>Enregistrer mes coordonnées de versement</h2><p>Les versements approuvés sont traités à la fin de chaque mois lorsque le montant atteint 1 000 XOF. Pour les auteurs, la part disponible se cumule jusqu’à ce seuil.</p></div></div>
            @if($pendingAmount > 0)
                <div class="alert alert-warning">Un versement de {{ number_format($pendingAmount, 0, ',', ' ') }} XOF est déjà inscrit à une échéance ou en cours de traitement.</div>
            @else
                <form action="{{ $role === 'Auteur' ? route('auteur.revenus.request') : route('moderateur.versements.request') }}" method="POST" class="row g-3 align-items-end">
                    @csrf
                    @if($role === 'Auteur')
                        <div class="col-12"><p class="mb-0">Montant demandé : <strong>{{ number_format(min(500000, floor($balance)), 0, ',', ' ') }} XOF</strong> (solde disponible calculé automatiquement selon votre part de 40 % ; maximum FedaPay par transfert : 500 000 XOF).</p></div>
                    @else
                        <div class="col-md-4"><label for="payout-amount" class="form-label">Montant souhaité (XOF)</label><input id="payout-amount" name="montant" class="form-control" type="number" min="1000" max="500000" step="1" required></div>
                    @endif
                    <div class="col-md-4"><label for="payout-phone" class="form-label">Téléphone Mobile Money</label><input id="payout-phone" name="telephone_destinataire" value="{{ old('telephone_destinataire', auth()->user()->telephone_mobile_money) }}" class="form-control" type="tel" placeholder="+229 97 00 00 00" autocomplete="tel" pattern="[+0-9 ().-]{8,24}" required></div>
                    <div class="col-md-3"><label for="payout-mode" class="form-label">Opérateur</label><select id="payout-mode" name="mode_fedapay" class="form-select" required><option value="mtn_open" @selected(old('mode_fedapay', auth()->user()->mode_mobile_money) === 'mtn_open')>MTN Bénin</option><option value="moov" @selected(old('mode_fedapay', auth()->user()->mode_mobile_money) === 'moov')>Moov Bénin</option><option value="sbin" @selected(old('mode_fedapay', auth()->user()->mode_mobile_money) === 'sbin')>Celtis Bénin</option></select></div>
                    <div class="col-md-3"><button class="btn btn-success" type="submit">{{ $role === 'Auteur' ? 'Enregistrer mes coordonnées' : 'Transmettre ma demande' }}</button></div>
                    @error('montant')<div class="col-12 text-danger">{{ $message }}</div>@enderror
                    @error('telephone_destinataire')<div class="col-12 text-danger">{{ $message }}</div>@enderror
                    @error('mode_fedapay')<div class="col-12 text-danger">{{ $message }}</div>@enderror
                </form>
            @endif
        </section>
    @endif
</div>
<style>
.finance-history-hero{margin-bottom:22px}.finance-history-hero h1{margin:8px 0;color:var(--role-ink,#17251d);font-size:clamp(1.8rem,4vw,2.6rem);font-weight:800}.finance-history-hero p{margin:0;color:var(--role-muted,#71786f)}.finance-history-page .role-panel{overflow:hidden}.finance-history-page .table{min-width:680px;margin-bottom:0}
body.role-workspace .finance-history-page .finance-history-table{--bs-table-color:var(--role-ink);--bs-table-bg:var(--role-panel);--bs-table-striped-color:var(--role-ink);--bs-table-striped-bg:var(--role-row-alt);--bs-table-hover-color:var(--role-ink);--bs-table-hover-bg:var(--role-row-hover);color:var(--role-ink)}
body.role-workspace .finance-history-page .finance-history-table thead th{background:var(--role-panel-muted)!important;color:var(--role-muted)!important;border-color:var(--role-line)!important}
body.role-workspace .finance-history-page .finance-history-table tbody tr>*{background:var(--role-panel)!important;color:var(--role-ink)!important;border-color:var(--role-line)!important;box-shadow:none!important}
body.role-workspace .finance-history-page .finance-history-table tbody tr:nth-child(even)>*{background:var(--role-row-alt)!important}
body.role-workspace .finance-history-page .finance-history-table tbody tr:hover>*{background:var(--role-row-hover)!important;color:var(--role-ink)!important}
body.role-workspace .finance-history-page .finance-history-table tbody .text-muted,body.role-workspace .finance-history-page .finance-history-table tbody small{color:var(--role-muted)!important}
</style>
@endsection
