@extends('layouts.app')

@section('title', 'Mon activité — Danxomè')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/profile-page.css') }}?v=20261202b">
@endsection

@section('content')
<main class="profile-page">
    <div class="profile-container">
        <header class="profile-page-heading">
            <div><p class="profile-eyebrow">VOTRE ESPACE PERSONNEL</p><h1>Mon activité</h1><p class="profile-page-heading__intro">Retrouvez les lectures, échanges et achats liés à votre parcours sur Danxomè.</p></div>
            <a href="{{ route('profil.show') }}" class="profile-back-link"><i class="fas fa-arrow-left" aria-hidden="true"></i> Mon profil</a>
        </header>

        <div class="profile-layout">
            @include('user.profil.partials.navigation')

            <div class="profile-main-column">
                <section class="profile-card profile-history-card" aria-labelledby="history-title">
                    <header class="profile-card__heading profile-card__heading--compact">
                        <div><p class="profile-eyebrow">VOTRE PARCOURS</p><h2 id="history-title">Historique personnel</h2><p>Choisissez une catégorie pour parcourir votre activité.</p></div>
                        <span class="profile-card__heading-icon"><i class="fas fa-history" aria-hidden="true"></i></span>
                    </header>

                    <nav class="profile-tabs" aria-label="Catégories d’activité" role="tablist">
                        <button class="profile-tab is-active" id="tab-views" type="button" role="tab" aria-selected="true" aria-controls="panel-views" data-profile-tab="views"><i class="far fa-eye" aria-hidden="true"></i> Lectures <span>{{ $views->total() }}</span></button>
                        <button class="profile-tab" id="tab-comments" type="button" role="tab" aria-selected="false" aria-controls="panel-comments" data-profile-tab="comments"><i class="far fa-comment-dots" aria-hidden="true"></i> Commentaires <span>{{ $comments->total() }}</span></button>
                        <button class="profile-tab" id="tab-likes" type="button" role="tab" aria-selected="false" aria-controls="panel-likes" data-profile-tab="likes"><i class="far fa-heart" aria-hidden="true"></i> Appréciations <span>{{ $likes->total() }}</span></button>
                        <button class="profile-tab" id="tab-purchases" type="button" role="tab" aria-selected="false" aria-controls="panel-purchases" data-profile-tab="purchases"><i class="fas fa-book-open" aria-hidden="true"></i> Achats <span>{{ $purchases->total() }}</span></button>
                    </nav>

                    <div class="profile-history-panel" id="panel-views" role="tabpanel" aria-labelledby="tab-views">
                        @forelse($views as $view)
                            <article class="profile-activity-item profile-history-item">
                                <span class="profile-activity-item__icon"><i class="far fa-eye" aria-hidden="true"></i></span>
                                <div class="profile-activity-item__copy"><span>Lecture</span><strong>{{ $view->contenu->titre ?? 'Contenu supprimé' }}</strong></div>
                                <time>{{ optional($view->date)->diffForHumans() }}</time>
                                @if($view->contenu)<a href="{{ route('contenus.show', $view->contenu) }}" aria-label="Ouvrir {{ $view->contenu->titre }}"><i class="fas fa-arrow-right" aria-hidden="true"></i></a>@endif
                            </article>
                        @empty
                            <div class="profile-history-empty"><i class="fas fa-book-open" aria-hidden="true"></i><strong>Aucune lecture pour le moment</strong><p>Les contenus que vous consultez apparaîtront ici.</p><a href="{{ route('contenus.index') }}">Explorer les récits <i class="fas fa-arrow-right" aria-hidden="true"></i></a></div>
                        @endforelse
                        {{ $views->links() }}
                    </div>

                    <div class="profile-history-panel" id="panel-comments" role="tabpanel" aria-labelledby="tab-comments" hidden>
                        @forelse($comments as $comment)
                            <article class="profile-activity-item profile-history-item profile-history-item--comment">
                                <span class="profile-activity-item__icon"><i class="far fa-comment-dots" aria-hidden="true"></i></span>
                                <div class="profile-activity-item__copy"><span>Commentaire · {{ optional($comment->date)->diffForHumans() }}</span><strong>{{ $comment->contenu->titre ?? 'Contenu supprimé' }}</strong><p>{{ \Illuminate\Support\Str::limit($comment->texte, 180) }}</p></div>
                                @if($comment->contenu)<a href="{{ route('contenus.show', $comment->contenu) }}" aria-label="Ouvrir {{ $comment->contenu->titre }}"><i class="fas fa-arrow-right" aria-hidden="true"></i></a>@endif
                            </article>
                        @empty
                            <div class="profile-history-empty"><i class="far fa-comment-dots" aria-hidden="true"></i><strong>Aucun commentaire pour le moment</strong><p>Vos échanges avec les auteurs seront rassemblés ici.</p></div>
                        @endforelse
                        {{ $comments->links() }}
                    </div>

                    <div class="profile-history-panel" id="panel-likes" role="tabpanel" aria-labelledby="tab-likes" hidden>
                        @forelse($likes as $like)
                            <article class="profile-activity-item profile-history-item profile-history-item--liked">
                                <span class="profile-activity-item__icon"><i class="fas fa-heart" aria-hidden="true"></i></span>
                                <div class="profile-activity-item__copy"><span>Vous avez apprécié · {{ optional($like->date)->diffForHumans() }}</span><strong>{{ $like->contenu->titre ?? 'Contenu supprimé' }}</strong></div>
                                @if($like->contenu)<a href="{{ route('contenus.show', $like->contenu) }}" aria-label="Ouvrir {{ $like->contenu->titre }}"><i class="fas fa-arrow-right" aria-hidden="true"></i></a>@endif
                            </article>
                        @empty
                            <div class="profile-history-empty"><i class="far fa-heart" aria-hidden="true"></i><strong>Aucune appréciation pour le moment</strong><p>Les récits que vous aimez seront rassemblés ici.</p><a href="{{ route('contenus.index') }}">Découvrir les récits <i class="fas fa-arrow-right" aria-hidden="true"></i></a></div>
                        @endforelse
                        {{ $likes->links() }}
                    </div>

                    <div class="profile-history-panel" id="panel-purchases" role="tabpanel" aria-labelledby="tab-purchases" hidden>
                        @forelse($purchases as $purchase)
                            <article class="profile-activity-item profile-history-item profile-history-item--purchase">
                                <span class="profile-activity-item__icon"><i class="fas fa-book-open" aria-hidden="true"></i></span>
                                <div class="profile-activity-item__copy"><span>Achat · {{ optional($purchase->date_paiement)->diffForHumans() }}</span><strong>{{ $purchase->contenu->titre ?? 'Contenu supprimé' }}</strong><p>{{ number_format($purchase->montant, 0, ',', ' ') }} FCFA</p></div>
                                @if($purchase->contenu)<a href="{{ route('contenus.show', $purchase->contenu) }}" aria-label="Ouvrir {{ $purchase->contenu->titre }}"><i class="fas fa-arrow-right" aria-hidden="true"></i></a>@endif
                            </article>
                        @empty
                            <div class="profile-history-empty"><i class="fas fa-book-open" aria-hidden="true"></i><strong>Aucun achat pour le moment</strong><p>Vos contenus premium achetés apparaîtront dans cette liste.</p></div>
                        @endforelse
                        {{ $purchases->links() }}
                    </div>
                </section>
            </div>
        </div>
    </div>
</main>
@endsection

@push('scripts')
<script>
document.querySelectorAll('[data-profile-tab]').forEach(button => {
    button.addEventListener('click', () => {
        document.querySelectorAll('[data-profile-tab]').forEach(tab => {
            tab.classList.toggle('is-active', tab === button);
            tab.setAttribute('aria-selected', String(tab === button));
        });
        document.querySelectorAll('.profile-history-panel').forEach(panel => {
            panel.hidden = panel.id !== `panel-${button.dataset.profileTab}`;
        });
    });
});
</script>
@endpush
