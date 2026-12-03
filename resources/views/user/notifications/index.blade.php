@extends('layouts.app')

@section('title', 'Notifications — Danxomè')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/profile-page.css') }}?v=20261202d">
@endsection

@section('content')
<main class="profile-page">
    <div class="profile-container">
        <header class="profile-page-heading">
            <div><p class="profile-eyebrow">VOTRE ESPACE PERSONNEL</p><h1>Notifications</h1><p class="profile-page-heading__intro">Retrouvez les nouvelles liées à vos lectures et à la vie de Danxomè.</p></div>
            <a href="{{ route('profil.show') }}" class="profile-back-link"><i class="fas fa-arrow-left" aria-hidden="true"></i> Mon profil</a>
        </header>

        <div class="profile-layout">
            @include('user.profil.partials.navigation')

            <div class="profile-main-column">
                <section class="profile-stat-grid profile-notification-stats" aria-label="Résumé des notifications">
                    <article class="profile-stat-card profile-stat-card--gold"><span class="profile-stat-card__icon"><i class="far fa-bell" aria-hidden="true"></i></span><div><strong id="unread-count">{{ $unreadCount }}</strong><span>Non lues</span></div><small>à consulter</small></article>
                    <article class="profile-stat-card profile-stat-card--green"><span class="profile-stat-card__icon"><i class="fas fa-inbox" aria-hidden="true"></i></span><div><strong>{{ $notifications->total() }}</strong><span>Notifications</span></div><small>au total</small></article>
                </section>

                <section class="profile-card profile-notifications-card" aria-labelledby="notifications-title">
                    <header class="profile-card__heading profile-card__heading--compact">
                        <div><p class="profile-eyebrow">RESTER INFORMÉ·E</p><h2 id="notifications-title">Votre fil de notifications</h2><p>Marquez les nouvelles comme lues ou supprimez celles dont vous n’avez plus besoin.</p></div>
                        @if($unreadCount > 0)
                            <button type="button" class="profile-text-button" id="mark-all-read"><i class="fas fa-check-double" aria-hidden="true"></i> Tout marquer comme lu</button>
                        @endif
                    </header>

                    <nav class="profile-tabs" aria-label="Filtrer les notifications">
                        <button type="button" class="profile-tab is-active" data-notification-filter="all">Toutes <span>{{ $notifications->total() }}</span></button>
                        <button type="button" class="profile-tab" data-notification-filter="unread">Non lues</button>
                        <button type="button" class="profile-tab" data-notification-filter="system">Système</button>
                        <button type="button" class="profile-tab" data-notification-filter="social">Social</button>
                    </nav>

                    <div class="profile-notification-list" id="notification-list">
                        @forelse($notifications as $notification)
                            @php
                                $notificationIcon = match ($notification->type_notification) {
                                    'demande_auteur' => 'feather-alt',
                                    'demande_auteur_resultat' => 'user-check',
                                    'system' => 'circle-info',
                                    'social' => 'users',
                                    'content' => 'book-open',
                                    default => 'bell',
                                };
                                $notificationLabel = match ($notification->type_notification) {
                                    'demande_auteur', 'demande_auteur_resultat' => 'Candidature auteur·e',
                                    'system' => 'Système',
                                    'social' => 'Social',
                                    'content' => 'Contenu',
                                    default => 'Mise à jour',
                                };
                            @endphp
                            <article class="profile-notification-item {{ $notification->est_lue ? '' : 'is-unread' }}" data-notification="{{ $notification->id_notification }}" data-notification-type="{{ $notification->type_notification }}" data-notification-read="{{ $notification->est_lue ? 'true' : 'false' }}">
                                <span class="profile-notification-item__icon"><i class="fas fa-{{ $notificationIcon }}" aria-hidden="true"></i></span>
                                <div class="profile-notification-item__body">
                                    <div class="profile-notification-item__meta"><span>{{ $notificationLabel }}</span>@if(!$notification->est_lue)<b>Nouvelle</b>@endif</div>
                                    <h3>{{ $notification->titre }}</h3>
                                    <p>{{ $notification->message }}</p>
                                    <time datetime="{{ optional($notification->date_creation)->toIso8601String() }}">{{ optional($notification->date_creation)->diffForHumans() }}</time>
                                    @if($notification->lien)<a class="profile-notification-item__link" href="{{ $notification->lien }}">Voir le contenu <i class="fas fa-arrow-right" aria-hidden="true"></i></a>@endif
                                </div>
                                <div class="profile-notification-item__actions">
                                    @if(!$notification->est_lue)<button type="button" data-mark-read="{{ $notification->id_notification }}" aria-label="Marquer comme lue" title="Marquer comme lue"><i class="fas fa-check" aria-hidden="true"></i></button>@endif
                                    <button type="button" data-delete-notification="{{ $notification->id_notification }}" aria-label="Supprimer la notification" title="Supprimer"><i class="far fa-trash-alt" aria-hidden="true"></i></button>
                                </div>
                            </article>
                        @empty
                            <div class="profile-history-empty" id="notifications-empty"><i class="far fa-bell-slash" aria-hidden="true"></i><strong>Aucune notification pour le moment</strong><p>Les nouvelles liées à votre compte apparaîtront ici.</p></div>
                        @endforelse
                    </div>
                    <div class="profile-notification-empty-filter" id="filter-empty" hidden><i class="far fa-bell-slash" aria-hidden="true"></i><strong>Aucune notification dans cette catégorie</strong></div>
                    @if($notifications->hasPages())<div class="profile-pagination">{{ $notifications->links() }}</div>@endif
                </section>

                <section class="profile-card" aria-labelledby="notification-preferences-title">
                    <header class="profile-card__heading profile-card__heading--compact">
                        <div><p class="profile-eyebrow">VOS PRÉFÉRENCES</p><h2 id="notification-preferences-title">Choisissez ce que vous recevez</h2><p>Modifiez les catégories et les modes de réception des notifications.</p></div>
                        <span class="profile-card__heading-icon"><i class="fas fa-sliders-h" aria-hidden="true"></i></span>
                    </header>
                    <form id="notification-preferences" class="profile-preference-form">
                        @csrf
                        <fieldset><legend>Types de notifications</legend>
                            @foreach(['new_content' => 'Nouveaux contenus', 'comments' => 'Commentaires', 'likes' => 'Appréciations', 'messages' => 'Messages'] as $key => $label)
                                <label><input type="checkbox" name="{{ $key }}" value="1" {{ ($preferences[$key] ?? true) ? 'checked' : '' }}><span>{{ $label }}</span></label>
                            @endforeach
                        </fieldset>
                        <fieldset><legend>Modes de réception</legend>
                            @foreach(['email_notifications' => 'Notifications par e-mail', 'push_notifications' => 'Notifications push', 'marketing' => 'Communications de Danxomè'] as $key => $label)
                                <label><input type="checkbox" name="{{ $key }}" value="1" {{ ($preferences[$key] ?? ($key !== 'marketing')) ? 'checked' : '' }}><span>{{ $label }}</span></label>
                            @endforeach
                        </fieldset>
                        <footer class="profile-form-footer"><span id="preferences-status" role="status"></span><button class="profile-save-button" type="submit"><i class="fas fa-check" aria-hidden="true"></i> Enregistrer les préférences</button></footer>
                    </form>
                </section>
            </div>
        </div>
    </div>
</main>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
    const list = document.getElementById('notification-list');
    const initialNotificationMarkup = list.innerHTML;
    const emptyFilter = document.getElementById('filter-empty');
    const unreadCount = document.getElementById('unread-count');
    let showingUnreadFeed = false;

    const updateUnreadCount = () => {
        fetch('/api/notifications/unread-count').then(response => response.json()).then(data => {
            unreadCount.textContent = data.count;
            const markAll = document.getElementById('mark-all-read');
            if (markAll) markAll.hidden = data.count === 0;
        });
    };

    const applyFilter = (filter) => {
        let visible = 0;
        list.querySelectorAll('[data-notification]').forEach(item => {
            const matches = filter === 'all'
                || (filter === 'unread' && item.dataset.notificationRead === 'false')
                || (filter === 'system' && item.dataset.notificationType.startsWith('demande_auteur'))
                || item.dataset.notificationType === filter;
            item.hidden = !matches;
            if (matches) visible++;
        });
        emptyFilter.hidden = visible > 0 || filter === 'all';
    };

    const loadUnreadFeed = async () => {
        const response = await fetch('/api/notifications/unread');
        if (!response.ok) return;
        const notifications = await response.json();
        list.replaceChildren();
        showingUnreadFeed = true;
        notifications.forEach(notification => {
            const item = document.createElement('article');
            item.className = 'profile-notification-item is-unread';
            item.dataset.notification = notification.id_notification;
            item.dataset.notificationType = notification.type_notification;
            item.dataset.notificationRead = 'false';
            const icon = document.createElement('span');
            icon.className = 'profile-notification-item__icon';
            const iconElement = document.createElement('i');
            iconElement.className = `fas fa-${notification.type_notification === 'demande_auteur' ? 'feather-alt' : notification.type_notification === 'demande_auteur_resultat' ? 'user-check' : notification.type_notification === 'social' ? 'users' : notification.type_notification === 'content' ? 'book-open' : notification.type_notification === 'system' ? 'circle-info' : 'bell'}`;
            iconElement.setAttribute('aria-hidden', 'true');
            icon.append(iconElement);
            const body = document.createElement('div');
            body.className = 'profile-notification-item__body';
            const meta = document.createElement('div');
            meta.className = 'profile-notification-item__meta';
            const type = document.createElement('span');
            type.textContent = notification.type_notification?.startsWith('demande_auteur') ? 'Candidature auteur·e' : notification.type_notification || 'Mise à jour';
            const label = document.createElement('b');
            label.textContent = 'Nouvelle';
            meta.append(type, label);
            const title = document.createElement('h3');
            title.textContent = notification.titre || 'Notification';
            const message = document.createElement('p');
            message.textContent = notification.message || '';
            const time = document.createElement('time');
            time.textContent = 'Non lue';
            body.append(meta, title, message, time);
            if (notification.lien) {
                const link = document.createElement('a');
                link.className = 'profile-notification-item__link';
                link.href = notification.lien;
                link.textContent = 'Examiner la demande';
                body.append(link);
            }
            const actions = document.createElement('div');
            actions.className = 'profile-notification-item__actions';
            const mark = document.createElement('button');
            mark.type = 'button';
            mark.dataset.markRead = notification.id_notification;
            mark.setAttribute('aria-label', 'Marquer comme lue');
            mark.innerHTML = '<i class="fas fa-check" aria-hidden="true"></i>';
            const remove = document.createElement('button');
            remove.type = 'button';
            remove.dataset.deleteNotification = notification.id_notification;
            remove.setAttribute('aria-label', 'Supprimer la notification');
            remove.innerHTML = '<i class="far fa-trash-alt" aria-hidden="true"></i>';
            actions.append(mark, remove);
            item.append(icon, body, actions);
            list.append(item);
        });
        emptyFilter.hidden = notifications.length > 0;
    };

    document.querySelectorAll('[data-notification-filter]').forEach(button => button.addEventListener('click', () => {
        document.querySelectorAll('[data-notification-filter]').forEach(tab => tab.classList.toggle('is-active', tab === button));
        const filter = button.dataset.notificationFilter;
        if (filter === 'unread') {
            loadUnreadFeed();
            return;
        }
        if (showingUnreadFeed) {
            list.innerHTML = initialNotificationMarkup;
            showingUnreadFeed = false;
        }
        applyFilter(filter);
    }));

    list.addEventListener('click', async event => {
        const markButton = event.target.closest('[data-mark-read]');
        const deleteButton = event.target.closest('[data-delete-notification]');
        if (markButton) {
            const id = markButton.dataset.markRead;
            const response = await fetch(`/api/notifications/${id}/read`, { method: 'PUT', headers: { 'X-CSRF-TOKEN': csrf } });
            if (response.ok) {
                const item = list.querySelector(`[data-notification="${id}"]`);
                item.dataset.notificationRead = 'true';
                item.classList.remove('is-unread');
                item.querySelector('.profile-notification-item__meta b')?.remove();
                markButton.remove();
                if (showingUnreadFeed) {
                    item.remove();
                    emptyFilter.hidden = list.children.length > 0;
                }
                updateUnreadCount();
            }
        }
        if (deleteButton && confirm('Supprimer cette notification ?')) {
            const id = deleteButton.dataset.deleteNotification;
            const response = await fetch(`/api/notifications/${id}`, { method: 'DELETE', headers: { 'X-CSRF-TOKEN': csrf } });
            if (response.ok) {
                list.querySelector(`[data-notification="${id}"]`)?.remove();
                updateUnreadCount();
                applyFilter(document.querySelector('[data-notification-filter].is-active')?.dataset.notificationFilter || 'all');
            }
        }
    });

    document.getElementById('mark-all-read')?.addEventListener('click', async () => {
        const response = await fetch('/api/notifications/mark-all-read', { method: 'POST', headers: { 'X-CSRF-TOKEN': csrf } });
        if (!response.ok) return;
        list.querySelectorAll('[data-notification-read="false"]').forEach(item => {
            item.dataset.notificationRead = 'true';
            item.classList.remove('is-unread');
            item.querySelector('.profile-notification-item__meta b')?.remove();
            item.querySelector('[data-mark-read]')?.remove();
        });
        if (showingUnreadFeed) {
            list.replaceChildren();
            emptyFilter.hidden = false;
        }
        updateUnreadCount();
    });

    document.getElementById('notification-preferences')?.addEventListener('submit', async event => {
        event.preventDefault();
        const form = event.currentTarget;
        const formData = new FormData(form);
        form.querySelectorAll('input[type="checkbox"]').forEach(input => { if (!input.checked) formData.set(input.name, '0'); });
        const response = await fetch('/api/notifications/preferences', { method: 'POST', headers: { 'X-CSRF-TOKEN': csrf }, body: formData });
        const status = document.getElementById('preferences-status');
        status.textContent = response.ok ? 'Préférences enregistrées.' : 'Impossible d’enregistrer les préférences. Réessayez.';
        status.className = response.ok ? 'profile-form-status is-success' : 'profile-form-status is-error';
    });
});
</script>
@endpush
