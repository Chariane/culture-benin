@extends('layouts.app')

@section('title', 'Historique des paiements - Danxomè')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/payment-history.css') }}?v=20261203b">
@endsection

@section('content')
<main class="payment-history">
    <div class="payment-history__inner">
    <nav class="payment-history__breadcrumb" aria-label="Fil d’Ariane">
        <a href="{{ route('home') }}"><i class="fas fa-house" aria-hidden="true"></i> Accueil</a>
        <i class="fas fa-chevron-right" aria-hidden="true"></i>
        <a href="{{ route('dashboard') }}">Mon espace lecteur</a>
        <i class="fas fa-chevron-right" aria-hidden="true"></i>
        <span aria-current="page">Historique des paiements</span>
    </nav>

    <header class="payment-history__intro">
        <div>
            <span class="payment-history__eyebrow">VOTRE BIBLIOTHÈQUE PREMIUM</span>
            <h1>Historique des paiements</h1>
            <p>Retrouvez vos achats, leur statut et les reçus associés.</p>
        </div>
        <a class="payment-history__back" href="{{ route('bibliotheque.index') }}">
            <i class="fas fa-book-open" aria-hidden="true"></i> Ma bibliothèque
        </a>
    </header>

    <section class="payment-history__stats" aria-label="Résumé de vos achats">
        <article class="payment-history__stat payment-history__stat--gold">
            <span class="payment-history__stat-icon"><i class="fas fa-coins" aria-hidden="true"></i></span>
            <div><span>Dépenses confirmées</span><strong>{{ number_format($totalDepense, 0, ',', ' ') }} <small>XOF</small></strong></div>
        </article>
        <article class="payment-history__stat payment-history__stat--green">
            <span class="payment-history__stat-icon"><i class="fas fa-circle-check" aria-hidden="true"></i></span>
            <div><span>Achats réussis</span><strong>{{ $nombreAchats }}</strong></div>
        </article>
        <article class="payment-history__stat payment-history__stat--blue">
            <span class="payment-history__stat-icon"><i class="fas fa-bookmark" aria-hidden="true"></i></span>
            <div><span>Contenus débloqués</span><strong>{{ $nombreAchats }}</strong></div>
        </article>
    </section>

    <section class="payment-history__panel" aria-labelledby="payment-history-list-title">
        <div class="payment-history__panel-heading">
            <div><span class="payment-history__eyebrow">VOS TRANSACTIONS</span><h2 id="payment-history-list-title">Achats récents</h2></div>
            <span class="payment-history__count">{{ $purchases->total() }} achat{{ $purchases->total() > 1 ? 's' : '' }}</span>
        </div>

        @if($purchases->count() > 0)
            <div class="payment-history__list">
                @foreach($purchases as $paiement)
                    @php
                        $contenu = $paiement->contenu;
                        $media = $contenu?->medias?->first();
                        $statusLabels = ['success' => 'Payé', 'pending' => 'En attente', 'failed' => 'Échoué'];
                    @endphp
                    <article class="payment-history__item">
                        <div class="payment-history__date">
                            <span>{{ $paiement->date_paiement?->format('d/m/Y') ?? 'Date inconnue' }}</span>
                            @if($paiement->date_paiement)<small>{{ $paiement->date_paiement->format('H:i') }}</small>@endif
                        </div>

                        <div class="payment-history__content">
                            <a class="payment-history__cover" href="{{ $contenu ? route('contenus.show', $contenu) : route('paiement.history') }}" aria-label="Ouvrir {{ $contenu?->titre ?? 'le contenu' }}">
                                @if($media)
                                    <img src="{{ $media->url }}" alt="" loading="lazy">
                                @else
                                    <i class="fas fa-book-open" aria-hidden="true"></i>
                                @endif
                            </a>
                            <div class="payment-history__content-copy">
                                <a class="payment-history__title" href="{{ $contenu ? route('contenus.show', $contenu) : route('paiement.history') }}">{{ $contenu?->titre ?? 'Contenu indisponible' }}</a>
                                <span>{{ $contenu?->type?->nom_contenu ?? 'Contenu premium' }}</span>
                            </div>
                        </div>

                        <div class="payment-history__amount">
                            <strong>{{ number_format($paiement->montant, 0, ',', ' ') }} <small>XOF</small></strong>
                            <span>{{ $paiement->methode_paiement ?: 'Paiement en ligne' }}</span>
                        </div>

                        <span class="payment-history__status payment-history__status--{{ $paiement->statut }}">
                            <i class="fas {{ $paiement->statut === 'success' ? 'fa-check' : ($paiement->statut === 'pending' ? 'fa-clock' : 'fa-xmark') }}" aria-hidden="true"></i>
                            {{ $statusLabels[$paiement->statut] ?? ucfirst($paiement->statut) }}
                        </span>

                        <div class="payment-history__actions">
                            <a href="{{ route('paiement.receipt', $paiement->id_paiement) }}" class="payment-history__action payment-history__action--quiet">
                                <i class="fas fa-receipt" aria-hidden="true"></i><span>Reçu</span>
                            </a>
                            @if($contenu && $paiement->statut === 'success')
                                <a href="{{ route('contenus.show', $contenu) }}" class="payment-history__action payment-history__action--primary">
                                    <i class="fas fa-book-open" aria-hidden="true"></i><span>Lire</span>
                                </a>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>

            @if($purchases->hasPages())
                <div class="payment-history__pagination">{{ $purchases->links() }}</div>
            @endif
        @else
            <div class="payment-history__empty">
                <span class="payment-history__empty-icon"><i class="fas fa-receipt" aria-hidden="true"></i></span>
                <h3>Votre historique est encore vide</h3>
                <p>Vos achats premium et leurs reçus apparaîtront ici.</p>
                <a class="payment-history__action payment-history__action--primary" href="{{ route('contenus.index') }}"><i class="fas fa-compass" aria-hidden="true"></i> Découvrir les récits</a>
            </div>
        @endif
    </section>
    </div>
</main>
@endsection
