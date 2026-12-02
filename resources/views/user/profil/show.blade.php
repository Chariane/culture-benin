@extends('layouts.app')

@section('title', 'Mon profil — Danxomè')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/profile-page.css') }}?v=20261202e">
@endsection

@section('content')
<main class="profile-page">
    <div class="profile-container">
        <header class="profile-page-heading">
            <div>
                <p class="profile-eyebrow">VOTRE COMPTE</p>
                <h1>Mon profil</h1>
                <p class="profile-page-heading__intro">Gérez vos coordonnées, votre identité et vos préférences de compte.</p>
            </div>
            <a href="{{ route('dashboard') }}" class="profile-back-link"><i class="fas fa-arrow-left" aria-hidden="true"></i> Mon espace lecteur</a>
        </header>

        <section class="profile-identity" aria-label="Résumé du profil">
            <div class="profile-identity__copy">
                <p class="profile-eyebrow profile-eyebrow--light">IDENTITÉ DU COMPTE</p>
                <h2>{{ trim(($user->prenom ?? '') . ' ' . ($user->nom ?? '')) ?: 'Votre profil' }}<span>.</span></h2>
                <p>Ces informations vous permettent de gérer votre compte et de personnaliser votre expérience sur Danxomè.</p>
                @if($user->date_inscription)
                    <span class="profile-member-since"><i class="far fa-calendar-alt" aria-hidden="true"></i> Membre depuis {{ \Illuminate\Support\Carbon::parse($user->date_inscription)->translatedFormat('F Y') }}</span>
                @endif
            </div>
            <div class="profile-photo-block">
                <div class="profile-photo-frame">
                    <img src="{{ $photoUrl }}" alt="Portrait de {{ trim(($user->prenom ?? '') . ' ' . ($user->nom ?? '')) }}" id="profile-photo">
                    <button type="button" class="profile-photo-change" onclick="document.getElementById('photo-input').click()" aria-label="Changer la photo de profil" title="Changer la photo de profil">
                        <i class="fas fa-camera" aria-hidden="true"></i>
                    </button>
                </div>
                <span class="profile-photo-role">{{ $user->role->nom_role ?? 'Membre' }}</span>
                <span class="profile-photo-name">Photo de compte</span>
                <form id="photo-upload-form" action="{{ route('profil.photo') }}" method="POST" enctype="multipart/form-data" class="profile-photo-form">
                    @csrf
                    <input type="file" id="photo-input" name="photo" accept="image/jpeg,image/png,image/gif,image/webp" aria-describedby="photo-help">
                    <span id="photo-help">JPG, PNG, GIF ou WebP · 5 Mo max.</span>
                </form>
            </div>
            <span class="profile-identity__ornament" aria-hidden="true">✳</span>
        </section>

        <div class="profile-layout">
            @include('user.profil.partials.navigation')

            <div class="profile-main-column">
                <section class="profile-card" aria-labelledby="personal-info-title">
                    <header class="profile-card__heading">
                        <div><p class="profile-eyebrow">IDENTITÉ · PRÉFÉRENCES</p><h2 id="personal-info-title">Informations personnelles</h2><p>Ces informations vous aident à personnaliser votre expérience de lecture.</p></div>
                        <span class="profile-card__heading-icon"><i class="far fa-address-card" aria-hidden="true"></i></span>
                    </header>

                    @if(session('success'))
                        <div class="profile-alert profile-alert--success" role="status"><i class="fas fa-check-circle" aria-hidden="true"></i><span>{{ session('success') }}</span></div>
                    @endif
                    @if($errors->any())
                        <div class="profile-alert profile-alert--error" role="alert"><i class="fas fa-exclamation-circle" aria-hidden="true"></i><span>Certains champs nécessitent une correction. Consultez les indications du formulaire.</span></div>
                    @endif
                    @error('photo')
                        <div class="profile-alert profile-alert--error" role="alert"><i class="fas fa-image" aria-hidden="true"></i><span>{{ $message }}</span></div>
                    @enderror

                    <form action="{{ route('profil.update') }}" method="POST" class="profile-form">
                        @csrf
                        @method('PUT')
                        <div class="profile-form-grid">
                            <div class="profile-field">
                                <label for="prenom">Prénom <span>*</span></label>
                                <input id="prenom" name="prenom" type="text" value="{{ old('prenom', $user->prenom) }}" autocomplete="given-name" required aria-describedby="prenom-error">
                                @error('prenom')<small class="profile-field__error" id="prenom-error">{{ $message }}</small>@enderror
                            </div>
                            <div class="profile-field">
                                <label for="nom">Nom <span>*</span></label>
                                <input id="nom" name="nom" type="text" value="{{ old('nom', $user->nom) }}" autocomplete="family-name" required aria-describedby="nom-error">
                                @error('nom')<small class="profile-field__error" id="nom-error">{{ $message }}</small>@enderror
                            </div>
                            <div class="profile-field profile-field--wide">
                                <label for="email">Adresse e-mail <span>*</span></label>
                                <div class="profile-input-icon"><i class="far fa-envelope" aria-hidden="true"></i><input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" autocomplete="email" required aria-describedby="email-help email-error"></div>
                                <small class="profile-field__hint" id="email-help">Utilisée pour vous connecter à votre compte.</small>
                                @error('email')<small class="profile-field__error" id="email-error">{{ $message }}</small>@enderror
                            </div>
                            <div class="profile-field">
                                <label for="date_naissance">Date de naissance</label>
                                <input id="date_naissance" name="date_naissance" type="date" value="{{ old('date_naissance', $user->date_naissance ? \Illuminate\Support\Carbon::parse($user->date_naissance)->format('Y-m-d') : '') }}" autocomplete="bday" aria-describedby="date-naissance-error">
                                @error('date_naissance')<small class="profile-field__error" id="date-naissance-error">{{ $message }}</small>@enderror
                            </div>
                            <div class="profile-field">
                                <label for="sexe">Genre</label>
                                <select id="sexe" name="sexe" aria-describedby="sexe-error">
                                    <option value="">Préférer ne pas préciser</option>
                                    @foreach(['Femme', 'Homme', 'Autre'] as $genre)
                                        <option value="{{ $genre }}" @selected(old('sexe', $user->sexe) === $genre)>{{ $genre }}</option>
                                    @endforeach
                                </select>
                                @error('sexe')<small class="profile-field__error" id="sexe-error">{{ $message }}</small>@enderror
                            </div>
                            <div class="profile-field profile-field--wide">
                                <label for="id_langue">Langue préférée</label>
                                <select id="id_langue" name="id_langue" aria-describedby="langue-error">
                                    <option value="">Choisir une langue</option>
                                    @foreach($langues as $langue)
                                        <option value="{{ $langue->id_langue }}" @selected((string) old('id_langue', $user->id_langue) === (string) $langue->id_langue)>{{ $langue->nom_langue }}</option>
                                    @endforeach
                                </select>
                                @error('id_langue')<small class="profile-field__error" id="langue-error">{{ $message }}</small>@enderror
                            </div>
                        </div>

                        <footer class="profile-form-footer">
                            <span><i class="fas fa-shield-alt" aria-hidden="true"></i> Vos données ne sont jamais affichées publiquement sans votre accord.</span>
                            <button type="submit" class="profile-save-button"><i class="fas fa-check" aria-hidden="true"></i> Enregistrer les changements</button>
                        </footer>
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
    const photoInput = document.getElementById('photo-input');
    const photoForm = document.getElementById('photo-upload-form');
    const photo = document.getElementById('profile-photo');

    photoInput?.addEventListener('change', () => {
        const file = photoInput.files?.[0];
        if (!file) return;
        if (file.size > 5 * 1024 * 1024 || !['image/jpeg', 'image/png', 'image/gif', 'image/webp'].includes(file.type)) {
            photoInput.value = '';
            photoInput.setCustomValidity(file.size > 5 * 1024 * 1024 ? 'La photo ne doit pas dépasser 5 Mo.' : 'Choisissez une image JPG, PNG, GIF ou WebP.');
            photoInput.reportValidity();
            return;
        }
        photoInput.setCustomValidity('');
        photo.src = URL.createObjectURL(file);
        photoForm.submit();
    });

});
</script>
@endpush
