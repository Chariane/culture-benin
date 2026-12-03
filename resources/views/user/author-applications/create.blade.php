@extends('layouts.app')

@section('title', 'Devenir auteur·e — Danxomè')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/profile-page.css') }}?v=20261203c">
<link rel="stylesheet" href="{{ asset('css/author-applications.css') }}?v=20261203b">
@endsection

@section('content')
@php $selectedDomains = old('domaines', $application?->domaines ?? []); @endphp
<main class="profile-page">
    <div class="profile-container">
        <header class="profile-page-heading">
            <div>
                <p class="profile-eyebrow">CONTRIBUER À DANXOMÈ</p>
                <h1>Devenir auteur·e</h1>
                <p class="profile-page-heading__intro">Présentez votre regard et les histoires que vous souhaitez transmettre.</p>
            </div>
            <a href="{{ route('profil.show') }}" class="profile-back-link"><i class="fas fa-arrow-left" aria-hidden="true"></i> Mon profil</a>
        </header>

        <div class="profile-layout">
            @include('user.profil.partials.navigation')

            <div class="profile-main-column">
                @if(session('success'))<div class="profile-alert profile-alert--success" role="status"><i class="fas fa-check-circle" aria-hidden="true"></i><span>{{ session('success') }}</span></div>@endif
                @if(session('warning'))<div class="profile-alert profile-alert--error" role="alert"><i class="fas fa-exclamation-circle" aria-hidden="true"></i><span>{{ session('warning') }}</span></div>@endif
                @if($errors->has('application'))<div class="profile-alert profile-alert--error" role="alert"><i class="fas fa-exclamation-circle" aria-hidden="true"></i><span>{{ $errors->first('application') }}</span></div>@endif

                @if($application && $application->statut === 'rejected')
                    <section class="profile-card profile-application-result profile-application-result--rejected">
                        <p class="profile-eyebrow">RETOUR DE L’ÉQUIPE</p>
                        <h2>Votre précédente demande n’a pas été retenue</h2>
                        @if($application->motif_decision)<p>{{ $application->motif_decision }}</p>@endif
                        <small>Vous pouvez enrichir votre dossier et déposer une nouvelle demande ci-dessous.</small>
                    </section>
                @endif

                <section class="profile-author-benefits" aria-labelledby="author-benefits-title">
                    <div class="profile-author-benefits__heading">
                        <p class="profile-eyebrow">REJOINDRE L’ATELIER D’AUTEUR</p>
                        <h2 id="author-benefits-title">Une place pour vos voix et vos savoirs</h2>
                        <p>Devenir auteur·e, c’est contribuer à une mémoire vivante et bénéficier d’un espace pour faire grandir vos projets.</p>
                    </div>
                    <div class="profile-author-benefits__grid">
                        <article class="profile-author-benefit">
                            <span><i class="fas fa-feather-alt" aria-hidden="true"></i></span>
                            <h3>Publier et transmettre</h3>
                            <p>Proposez des récits et des actualités sur les cultures du Bénin. Chaque contribution est relue avant publication.</p>
                        </article>
                        <article class="profile-author-benefit">
                            <span><i class="fas fa-book-open" aria-hidden="true"></i></span>
                            <h3>Un espace à vous</h3>
                            <p>Retrouvez vos textes, vos médias, les retours éditoriaux et le suivi de vos publications dans votre atelier auteur.</p>
                        </article>
                        <article class="profile-author-benefit">
                            <span><i class="fas fa-globe-africa" aria-hidden="true"></i></span>
                            <h3>Être découvert·e</h3>
                            <p>Présentez votre parcours et vos domaines de contribution aux lecteurs qui explorent les auteurs et les territoires.</p>
                        </article>
                        <article class="profile-author-benefit profile-author-benefit--revenue">
                            <span><i class="fas fa-coins" aria-hidden="true"></i></span>
                            <h3>Une part sur les ventes premium</h3>
                            <p>Les achats premium confirmés ouvrent droit à une part auteur de <strong>40&nbsp;%</strong>. Les montants sont cumulés et les versements sont prévus en fin de mois à partir de <strong>1&nbsp;000&nbsp;XOF</strong>, sous réserve que le service de paiement soit configuré et disponible.</p>
                        </article>
                    </div>
                    <p class="profile-author-benefits__note"><i class="fas fa-info-circle" aria-hidden="true"></i> La demande est examinée par l’équipe Danxomè. L’acceptation n’est pas automatique et les publications restent soumises à la validation éditoriale.</p>
                </section>

                <section class="profile-card" aria-labelledby="application-form-title">
                    <header class="profile-card__heading">
                        <div><p class="profile-eyebrow">DOSSIER DE CANDIDATURE</p><h2 id="application-form-title">Parlez-nous de votre projet</h2><p>Les champs marqués d’un astérisque sont nécessaires à l’examen de votre demande.</p></div>
                        <span class="profile-card__heading-icon"><i class="fas fa-feather-alt" aria-hidden="true"></i></span>
                    </header>

                    <form action="{{ route('auteur.demande.store') }}" method="POST" class="profile-form">
                        @csrf
                        <div class="profile-form-grid">
                            <div class="profile-field">
                                <label for="application_name">Nom et prénom</label>
                                <input id="application_name" type="text" value="{{ $user->prenom }} {{ $user->nom }}" readonly>
                                <small class="profile-field__hint">Repris de votre compte Danxomè.</small>
                            </div>
                            <div class="profile-field">
                                <label for="email_contact">Adresse e-mail de réponse <span>*</span></label>
                                <input id="email_contact" type="email" name="email_contact" value="{{ old('email_contact', $application?->email_contact ?? $user->email) }}" autocomplete="email" required>
                                @error('email_contact')<small class="profile-field__error">{{ $message }}</small>@enderror
                            </div>
                            <div class="profile-field">
                                <label for="telephone">Téléphone (facultatif)</label>
                                <input id="telephone" type="tel" name="telephone" value="{{ old('telephone', $application?->telephone) }}" autocomplete="tel" placeholder="Ex. +229 …">
                                @error('telephone')<small class="profile-field__error">{{ $message }}</small>@enderror
                            </div>
                            <div class="profile-field">
                                <label for="ville">Ville ou territoire d’attache (facultatif)</label>
                                <input id="ville" type="text" name="ville" value="{{ old('ville', $application?->ville) }}" placeholder="Ex. Abomey, Porto-Novo…">
                                @error('ville')<small class="profile-field__error">{{ $message }}</small>@enderror
                            </div>
                            <div class="profile-field profile-field--wide">
                                <label for="profession">Activité ou discipline (facultatif)</label>
                                <input id="profession" type="text" name="profession" value="{{ old('profession', $application?->profession) }}" placeholder="Ex. conteuse, historien, photographe, artisan…">
                                @error('profession')<small class="profile-field__error">{{ $message }}</small>@enderror
                            </div>

                            <fieldset class="profile-author-domains profile-field--wide">
                                <legend>Vos domaines de contribution <span>*</span></legend>
                                <p>Sélectionnez un à cinq domaines dans lesquels vous souhaitez partager des contenus.</p>
                                <div class="profile-author-domains__grid">
                                    @foreach($domains as $key => $label)
                                        <label><input type="checkbox" name="domaines[]" value="{{ $key }}" @checked(is_array($selectedDomains) && in_array($key, $selectedDomains, true))><span>{{ $label }}</span></label>
                                    @endforeach
                                </div>
                                @error('domaines')<small class="profile-field__error">{{ $message }}</small>@enderror
                                @error('domaines.*')<small class="profile-field__error">{{ $message }}</small>@enderror
                            </fieldset>

                            <div class="profile-field profile-field--wide">
                                <label for="presentation">Quelques mots sur vous et votre lien avec les cultures du Bénin <span>*</span></label>
                                <textarea id="presentation" name="presentation" rows="5" minlength="80" maxlength="3000" required placeholder="Votre parcours, vos ancrages, les savoirs ou pratiques que vous connaissez…">{{ old('presentation', $application?->presentation) }}</textarea>
                                <small class="profile-field__hint">80 caractères minimum. Évitez de partager des informations confidentielles.</small>
                                @error('presentation')<small class="profile-field__error">{{ $message }}</small>@enderror
                            </div>
                            <div class="profile-field profile-field--wide">
                                <label for="motivation">Pourquoi souhaitez-vous contribuer à Danxomè ? <span>*</span></label>
                                <textarea id="motivation" name="motivation" rows="5" minlength="100" maxlength="3000" required placeholder="Quels récits souhaitez-vous transmettre ? À quels publics ? Quelle approche éditoriale envisagez-vous ?">{{ old('motivation', $application?->motivation) }}</textarea>
                                <small class="profile-field__hint">100 caractères minimum. Précisez les sujets et formats que vous aimeriez proposer.</small>
                                @error('motivation')<small class="profile-field__error">{{ $message }}</small>@enderror
                            </div>
                            <div class="profile-field profile-field--wide">
                                <label for="experience">Expérience ou exemples de projets (facultatif)</label>
                                <textarea id="experience" name="experience" rows="4" maxlength="3000" placeholder="Publications, collectes, expositions, projets associatifs ou expériences de terrain…">{{ old('experience', $application?->experience) }}</textarea>
                                @error('experience')<small class="profile-field__error">{{ $message }}</small>@enderror
                            </div>
                            <div class="profile-field profile-field--wide">
                                <label>Liens vers un portfolio ou des travaux (facultatif)</label>
                                <div class="profile-author-links">
                                    @for($i = 0; $i < 3; $i++)
                                        <input type="url" name="liens_portfolio[]" value="{{ old("liens_portfolio.$i", data_get($application?->liens_portfolio, $i)) }}" placeholder="https://…" aria-label="Lien vers un travail ou portfolio {{ $i + 1 }}">
                                    @endfor
                                </div>
                                <small class="profile-field__hint">Un site, un article, une galerie, une chaîne audio/vidéo ou un réseau professionnel.</small>
                                @error('liens_portfolio.*')<small class="profile-field__error">{{ $message }}</small>@enderror
                            </div>
                            <div class="profile-field profile-field--wide">
                                <label class="profile-author-consent"><input type="checkbox" name="consentement" value="1" @checked(old('consentement')) required><span>Je confirme que les informations de ce dossier sont exactes et j’accepte que l’équipe Danxomè les utilise pour examiner ma demande. <b>*</b></span></label>
                                @error('consentement')<small class="profile-field__error">{{ $message }}</small>@enderror
                            </div>
                        </div>
                        <footer class="profile-form-footer">
                            <span><i class="fas fa-envelope" aria-hidden="true"></i> La réponse sera envoyée à cette adresse et dans vos notifications Danxomè.</span>
                            <button type="submit" class="profile-save-button"><i class="fas fa-paper-plane" aria-hidden="true"></i> Envoyer ma demande</button>
                        </footer>
                    </form>
                </section>
            </div>
        </div>
    </div>
</main>
@endsection
