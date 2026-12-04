@extends('layouts.app')

@section('title', 'Sécurité du compte — Danxomè')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/profile-page.css') }}?v=20261203b">
@endsection

@section('content')
<main class="profile-page">
    <div class="profile-container">
        <header class="profile-page-heading">
            <div>
                <p class="profile-eyebrow">VOTRE ESPACE PERSONNEL</p>
                <h1>Sécurité du compte</h1>
                <p class="profile-page-heading__intro">Gérez votre mot de passe et protégez l’accès à votre compte Danxomè.</p>
            </div>
            <a href="{{ route('profil.show') }}" class="profile-back-link"><i class="fas fa-arrow-left" aria-hidden="true"></i> Mon profil</a>
        </header>

        <div class="profile-layout">
            @include('user.profil.partials.navigation')

            <div class="profile-main-column">
                <section class="profile-card" aria-labelledby="password-title">
                    <header class="profile-card__heading">
                        <div><p class="profile-eyebrow">PROTECTION DU COMPTE</p><h2 id="password-title">Changer le mot de passe</h2><p>Choisissez un mot de passe que vous n’utilisez pas ailleurs.</p></div>
                        <span class="profile-card__heading-icon"><i class="fas fa-shield-alt" aria-hidden="true"></i></span>
                    </header>

                    @if(session('success'))
                        <div class="profile-alert profile-alert--success" role="status"><i class="fas fa-check-circle" aria-hidden="true"></i><span>{{ session('success') }}</span></div>
                    @endif
                    @if(session('error'))
                        <div class="profile-alert profile-alert--error" role="alert"><i class="fas fa-exclamation-circle" aria-hidden="true"></i><span>{{ session('error') }}</span></div>
                    @endif
                    @if($errors->any())
                        <div class="profile-alert profile-alert--error" role="alert"><i class="fas fa-exclamation-circle" aria-hidden="true"></i><span>Vérifiez les champs indiqués ci-dessous.</span></div>
                    @endif

                    <form action="{{ route('profil.password') }}" method="POST" class="profile-form" id="password-form">
                        @csrf
                        @method('PUT')
                        <div class="profile-form-grid">
                            <div class="profile-field profile-field--wide">
                                <label for="current_password">Mot de passe actuel <span>*</span></label>
                                <input type="password" id="current_password" name="current_password" autocomplete="current-password" required aria-describedby="current-password-error">
                                @error('current_password')<small class="profile-field__error" id="current-password-error">{{ $message }}</small>@enderror
                            </div>
                            <div class="profile-field">
                                <label for="new_password">Nouveau mot de passe <span>*</span></label>
                                <input type="password" id="new_password" name="new_password" autocomplete="new-password" minlength="10" required aria-describedby="new-password-help new-password-error">
                                <small class="profile-field__hint" id="new-password-help">Au moins 10 caractères, avec des lettres et des chiffres.</small>
                                @error('new_password')<small class="profile-field__error" id="new-password-error">{{ $message }}</small>@enderror
                            </div>
                            <div class="profile-field">
                                <label for="new_password_confirmation">Confirmer le nouveau mot de passe <span>*</span></label>
                                <input type="password" id="new_password_confirmation" name="new_password_confirmation" autocomplete="new-password" minlength="10" required>
                            </div>
                        </div>
                        <footer class="profile-form-footer">
                            <span><i class="fas fa-lock" aria-hidden="true"></i> Votre mot de passe est stocké de manière sécurisée.</span>
                            <button type="submit" class="profile-save-button"><i class="fas fa-check" aria-hidden="true"></i> Mettre à jour le mot de passe</button>
                        </footer>
                    </form>
                </section>

                <section class="profile-card profile-two-factor-card" aria-labelledby="two-factor-title">
                    <header class="profile-card__heading">
                        <div>
                            <p class="profile-eyebrow">SECONDE BARRIÈRE</p>
                            <h2 id="two-factor-title">Double authentification</h2>
                            <p>Protégez votre compte avec un code temporaire généré par une application d’authentification.</p>
                        </div>
                        <span class="profile-card__heading-icon"><i class="fas fa-mobile-alt" aria-hidden="true"></i></span>
                    </header>

                    @if($user->google2fa_secret)
                        <div class="profile-two-factor-status profile-two-factor-status--enabled">
                            <i class="fas fa-shield-alt" aria-hidden="true"></i>
                            <div><strong>Protection activée</strong><span>Un code sera demandé à chaque nouvelle connexion.</span></div>
                        </div>

                        <form action="{{ route('profil.2fa.disable') }}" method="POST" class="profile-form profile-two-factor-form">
                            @csrf
                            <p class="profile-two-factor-instruction">Pour désactiver cette protection, confirmez votre mot de passe et saisissez le code actuel de votre application.</p>
                            <div class="profile-form-grid">
                                <div class="profile-field">
                                    <label for="disable_2fa_password">Mot de passe actuel <span>*</span></label>
                                    <input type="password" id="disable_2fa_password" name="current_password" autocomplete="current-password" required>
                                    @error('current_password')<small class="profile-field__error">{{ $message }}</small>@enderror
                                </div>
                                <div class="profile-field">
                                    <label for="disable_2fa_code">Code d’authentification <span>*</span></label>
                                    <input type="text" id="disable_2fa_code" name="code" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" autocomplete="one-time-code" placeholder="000000" required>
                                    @error('code')<small class="profile-field__error">{{ $message }}</small>@enderror
                                </div>
                            </div>
                            <footer class="profile-form-footer">
                                <span><i class="fas fa-info-circle" aria-hidden="true"></i> La vérification évite toute désactivation par un tiers.</span>
                                <button type="submit" class="profile-save-button profile-save-button--danger"><i class="fas fa-unlock-alt" aria-hidden="true"></i> Désactiver la double authentification</button>
                            </footer>
                        </form>
                    @elseif($pendingSecret && $twoFactorQrCode)
                        <div class="profile-two-factor-status profile-two-factor-status--pending">
                            <i class="fas fa-qrcode" aria-hidden="true"></i>
                            <div><strong>Configuration en attente</strong><span>Scannez ce QR code, puis confirmez avec le code à six chiffres.</span></div>
                        </div>

                        <div class="profile-two-factor-setup">
                            <img src="{{ $twoFactorQrCode }}" alt="QR code pour configurer la double authentification" width="190" height="190">
                            <div><strong>Clé de configuration</strong><code>{{ $pendingSecret }}</code><small>Si le scan ne fonctionne pas, saisissez cette clé manuellement dans votre application.</small></div>
                        </div>

                        <form action="{{ route('profil.2fa.confirm') }}" method="POST" class="profile-form profile-two-factor-form">
                            @csrf
                            <div class="profile-field profile-two-factor-code-field">
                                <label for="enable_2fa_code">Code affiché par l’application <span>*</span></label>
                                <input type="text" id="enable_2fa_code" name="code" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" autocomplete="one-time-code" placeholder="000000" required>
                                @error('code')<small class="profile-field__error">{{ $message }}</small>@enderror
                            </div>
                            <footer class="profile-form-footer">
                                <span><i class="fas fa-lock" aria-hidden="true"></i> L’activation ne sera effective qu’après validation du code.</span>
                                <button type="submit" class="profile-save-button"><i class="fas fa-check" aria-hidden="true"></i> Confirmer l’activation</button>
                            </footer>
                        </form>
                    @else
                        <div class="profile-two-factor-status profile-two-factor-status--disabled">
                            <i class="fas fa-shield-alt" aria-hidden="true"></i>
                            <div><strong>Protection désactivée</strong><span>Seul votre mot de passe est demandé à la connexion.</span></div>
                        </div>

                        <form action="{{ route('profil.2fa.enable') }}" method="POST" class="profile-form profile-two-factor-form">
                            @csrf
                            <div class="profile-field profile-two-factor-code-field">
                                <label for="enable_2fa_password">Confirmez votre mot de passe pour commencer <span>*</span></label>
                                <input type="password" id="enable_2fa_password" name="current_password" autocomplete="current-password" required>
                                @error('current_password')<small class="profile-field__error">{{ $message }}</small>@enderror
                            </div>
                            <footer class="profile-form-footer">
                                <span><i class="fas fa-mobile-alt" aria-hidden="true"></i> Une application comme Google Authenticator ou Microsoft Authenticator est nécessaire.</span>
                                <button type="submit" class="profile-save-button"><i class="fas fa-qrcode" aria-hidden="true"></i> Configurer la double authentification</button>
                            </footer>
                        </form>
                    @endif
                </section>

                <section class="profile-card profile-session-card" aria-labelledby="session-title">
                    <header class="profile-card__heading profile-card__heading--compact">
                        <div><p class="profile-eyebrow">CONNEXION</p><h2 id="session-title">Session actuelle</h2><p>Vous êtes connecté à Danxomè sur cet appareil.</p></div>
                        <span class="profile-session-status"><i></i> Active</span>
                    </header>
                    <div class="profile-session-row"><span><i class="fas fa-clock" aria-hidden="true"></i></span><div><strong>Session en cours</strong><small>Pour votre sécurité, déconnectez-vous après avoir utilisé un appareil partagé.</small></div></div>
                </section>
            </div>
        </div>
    </div>
</main>
@endsection

@push('scripts')
<script>
document.getElementById('password-form')?.addEventListener('submit', function (event) {
    const password = document.getElementById('new_password');
    const confirmation = document.getElementById('new_password_confirmation');
    if (password.value !== confirmation.value) {
        event.preventDefault();
        confirmation.setCustomValidity('Les mots de passe ne correspondent pas.');
        confirmation.reportValidity();
    } else {
        confirmation.setCustomValidity('');
    }
});
document.getElementById('new_password_confirmation')?.addEventListener('input', event => event.currentTarget.setCustomValidity(''));
</script>
@endpush
