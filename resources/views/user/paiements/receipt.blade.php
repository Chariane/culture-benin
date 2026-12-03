@extends('layouts.app')

@section('title', 'Merci pour votre achat - Danxomè')

@section('content')
<main class="cb-public-section reader-receipt-page py-10 sm:py-16">
    <div class="cb-container">
        <article class="reader-receipt">
            <div class="reader-receipt__seal"><i class="fas fa-check" aria-hidden="true"></i></div>
            <p class="cb-eyebrow">TRANSACTION CONFIRMÉE · DANXOMÈ</p>
            <h1 class="cb-serif">Merci pour votre confiance<span>.</span></h1>
            <p class="reader-receipt__intro">Votre achat soutient la transmission des récits et des savoirs culturels du Bénin. Le contenu est maintenant disponible dans votre espace lecteur.</p>

            <section class="reader-receipt__content" aria-label="Contenu acheté">
                <div class="reader-receipt__icon"><i class="fas fa-book-open" aria-hidden="true"></i></div>
                <div><span>VOTRE NOUVELLE LECTURE</span><h2>{{ $paiement->contenu->titre }}</h2><p>Par {{ $paiement->contenu->auteur->prenom ?? '' }} {{ $paiement->contenu->auteur->nom ?? 'Auteur Danxomè' }}</p></div>
            </section>

            <dl class="reader-receipt__details">
                <div><dt>Montant payé</dt><dd>{{ number_format($paiement->montant, 0, ',', ' ') }} XOF</dd></div>
                <div><dt>Date de confirmation</dt><dd>{{ $paiement->date_paiement?->format('d/m/Y à H:i') ?? '—' }}</dd></div>
                <div><dt>Mode de paiement</dt><dd>{{ ucfirst($paiement->methode_paiement ?? 'Paiement sécurisé') }}</dd></div>
                <div><dt>Référence de transaction</dt><dd>{{ $paiement->id_transaction ?: 'CB-' . str_pad((string) $paiement->id_paiement, 8, '0', STR_PAD_LEFT) }}</dd></div>
            </dl>

            <div class="reader-receipt__actions">
                <a href="{{ route('contenus.show', $paiement->contenu) }}" class="cb-btn cb-btn--primary"><i class="fas fa-book-open" aria-hidden="true"></i> Lire maintenant</a>
                <a href="{{ route('paiement.history') }}" class="cb-btn cb-btn--ghost"><i class="fas fa-layer-group" aria-hidden="true"></i> Voir mes achats</a>
            </div>
            <p class="reader-receipt__footnote"><i class="fas fa-lock" aria-hidden="true"></i> Ce reçu est conservé dans votre espace lecteur.</p>
        </article>
    </div>
</main>

<style>
.reader-receipt{max-width:800px;margin:0 auto;padding:clamp(26px,5vw,56px);border:1px solid var(--cb-line-strong);border-radius:28px;background:var(--cb-surface);box-shadow:var(--cb-shadow-md);text-align:center}.reader-receipt__seal{display:grid;place-items:center;width:66px;height:66px;margin:0 auto 20px;border-radius:22px;color:#fff;background:var(--cb-forest);box-shadow:0 8px 22px rgba(13,46,34,.2);font-size:1.5rem}.reader-receipt > .cb-eyebrow{color:var(--cb-gold);font-weight:800}.reader-receipt h1{margin:10px 0;color:var(--cb-ink);font-size:clamp(2rem,5vw,3.4rem);line-height:1.08}.reader-receipt h1 span{color:var(--cb-clay)}.reader-receipt__intro{max-width:590px;margin:0 auto;color:var(--cb-muted);line-height:1.75}.reader-receipt__content{display:flex;align-items:center;gap:18px;margin:30px 0;padding:20px;border:1px solid var(--cb-line);border-radius:18px;background:var(--cb-paper);text-align:left}.reader-receipt__icon{display:grid;place-items:center;flex:0 0 54px;width:54px;height:54px;border-radius:16px;color:var(--cb-forest);background:var(--cb-surface-alt);font-size:1.3rem}.reader-receipt__content span{font-size:.68rem;font-weight:800;letter-spacing:.08em;color:var(--cb-gold)}.reader-receipt__content h2{margin:5px 0;color:var(--cb-ink);font-family:var(--cb-font-serif);font-size:1.4rem}.reader-receipt__content p{margin:0;color:var(--cb-muted);font-size:.85rem}.reader-receipt__details{display:grid;grid-template-columns:1fr 1fr;margin:0;padding:18px 0;border-top:1px solid var(--cb-line);border-bottom:1px solid var(--cb-line);text-align:left}.reader-receipt__details div{padding:12px 14px}.reader-receipt__details dt{color:var(--cb-muted);font-size:.75rem}.reader-receipt__details dd{margin:5px 0 0;color:var(--cb-ink);font-size:.87rem;font-weight:700;overflow-wrap:anywhere}.reader-receipt__actions{display:flex;justify-content:center;flex-wrap:wrap;gap:12px;margin-top:28px}.reader-receipt__footnote{margin:22px 0 0;color:var(--cb-muted);font-size:.76rem}.reader-receipt__footnote i{margin-right:5px;color:var(--cb-forest)}@media(max-width:560px){.reader-receipt__details{grid-template-columns:1fr}.reader-receipt__content{align-items:flex-start;padding:16px}}
</style>
@endsection
