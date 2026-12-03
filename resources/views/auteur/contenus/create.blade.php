@extends('auteur.layout')

@section('title', 'Écrire un récit — Danxomè')

@section('Content')
<div class="culture-form-page">
    <header class="culture-form-heading">
        <div class="culture-form-heading__copy">
            <span class="culture-form-heading__eyebrow"><i class="bi bi-feather" aria-hidden="true"></i> ATELIER D’AUTEUR · NOUVELLE CONTRIBUTION</span>
            <h1>Donner forme à un récit</h1>
            <p>Partagez une mémoire, une pratique ou un savoir. Les champs marqués d’un astérisque sont nécessaires pour envoyer votre contribution.</p>
        </div>
        <a href="{{ route('auteur.contenus.index') }}" class="culture-form-back"><i class="bi bi-arrow-left" aria-hidden="true"></i> Mes récits</a>
    </header>

    <section class="culture-form-card">
        <div class="culture-form-card__intro"><span class="culture-form-card__icon"><i class="bi bi-journal-richtext" aria-hidden="true"></i></span><div><strong>Un récit, une voix, un territoire</strong><span>Votre brouillon sera transmis à l’équipe éditoriale pour relecture avant publication.</span></div></div>
        <div class="culture-form-card__body">
            <form action="{{ route('auteur.contenus.store') }}" method="POST" id="createForm" data-submit-feedback>
                @csrf
                <section class="culture-form-section" aria-labelledby="story-section-title">
                    <h2 class="culture-form-section__title" id="story-section-title"><span>01</span> Le cœur du récit</h2>
                    <div class="mb-3">
                        <label for="titre" class="form-label">Titre du récit <span class="text-danger">*</span></label>
                        <input id="titre" type="text" name="titre" class="form-control @error('titre') is-invalid @enderror" value="{{ old('titre') }}" maxlength="255" placeholder="Ex. La fête des ignames à Savalou" autocomplete="off" required aria-describedby="titre-help @error('titre') titre-error @enderror">
                        <div class="form-text" id="titre-help">Choisissez un titre précis qui donne envie de découvrir votre histoire.</div>
                        @error('titre')<div class="invalid-feedback" id="titre-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-1">
                        <label for="texte" class="form-label">Votre récit <span class="text-danger">*</span></label>
                        <textarea id="texte" name="texte" class="form-control @error('texte') is-invalid @enderror" rows="9" placeholder="Racontez le contexte, les personnes, les gestes ou les paroles qui donnent vie à ce récit…" required aria-describedby="texte-help texte-count @error('texte') texte-error @enderror">{{ old('texte') }}</textarea>
                        <div class="culture-character-count" id="texte-count" data-character-count="texte"><span id="texte-help">Vous pourrez enrichir ce récit avec des images, un enregistrement ou une vidéo.</span><span><b data-character-value>0</b> caractères</span></div>
                        @error('texte')<div class="invalid-feedback d-block" id="texte-error">{{ $message }}</div>@enderror
                    </div>
                </section>

                <section class="culture-form-section" aria-labelledby="context-section-title">
                    <h2 class="culture-form-section__title" id="context-section-title"><span>02</span> Contexte et transmission</h2>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="id_type_contenu" class="form-label">Genre du récit <span class="text-muted fw-normal">(facultatif)</span></label>
                            <select id="id_type_contenu" name="id_type_contenu" class="form-select @error('id_type_contenu') is-invalid @enderror">
                                <option value="">Choisir un genre</option>
                                @foreach($types as $type)<option value="{{ $type->id_type_contenu }}" @selected(old('id_type_contenu') == $type->id_type_contenu)>{{ $type->nom_contenu }}</option>@endforeach
                            </select>
                            @error('id_type_contenu')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label for="id_region" class="form-label">Région concernée <span class="text-muted fw-normal">(facultatif)</span></label>
                            <select id="id_region" name="id_region" class="form-select @error('id_region') is-invalid @enderror">
                                <option value="">Choisir une région</option>
                                @foreach($regions as $region)<option value="{{ $region->id_region }}" @selected(old('id_region') == $region->id_region)>{{ $region->nom_region }}</option>@endforeach
                            </select>
                            @error('id_region')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label for="id_langue" class="form-label">Langue du récit <span class="text-muted fw-normal">(facultatif)</span></label>
                            <select id="id_langue" name="id_langue" class="form-select @error('id_langue') is-invalid @enderror">
                                <option value="">Non précisée</option>
                                @foreach($langues as $langue)<option value="{{ $langue->id_langue }}" @selected(old('id_langue') == $langue->id_langue)>{{ $langue->nom_langue }}</option>@endforeach
                            </select>
                            @error('id_langue')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label for="parent_id" class="form-label">Récit d’origine <span class="text-muted fw-normal">(facultatif)</span></label>
                            <select id="parent_id" name="parent_id" class="form-select @error('parent_id') is-invalid @enderror">
                                <option value="">Aucun lien</option>
                                @foreach($contenusOrigine as $c)<option value="{{ $c->id_contenu }}" @selected(old('parent_id') == $c->id_contenu)>{{ $c->titre }}</option>@endforeach
                            </select>
                            @error('parent_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </section>

                <section class="culture-form-section" aria-labelledby="access-section-title">
                    <h2 class="culture-form-section__title" id="access-section-title"><span>03</span> Accès au contenu</h2>
                    <div class="row g-3 align-items-start">
                        <div class="col-md-6">
                            <label for="premiumSelect" class="form-label">Mode d’accès</label>
                            <select name="premium" id="premiumSelect" class="form-select @error('premium') is-invalid @enderror" aria-describedby="premium-help">
                                <option value="0" @selected(old('premium', '0') == '0')>Libre — gratuit pour tous</option>
                                <option value="1" @selected(old('premium') == '1')>Premium — accès payant</option>
                            </select>
                            <div class="form-text" id="premium-help">Pour un contenu premium, saisissez un montant numérique d’au moins 50 FCFA. Un contenu libre n’a pas de prix.</div>
                            @error('premium')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6" id="prixGroup" @if(old('premium') != '1') hidden @endif>
                            <label for="prixInput" class="form-label">Prix indicatif (FCFA) <span class="text-danger">*</span></label>
                            <div class="input-group"><input type="number" min="50" max="1000000" step="1" name="prix" id="prixInput" class="form-control @error('prix') is-invalid @enderror" value="{{ old('prix') }}" placeholder="Ex. 1 500"><span class="input-group-text">FCFA</span></div>
                            @error('prix')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </section>

                <div class="culture-form-actions">
                    <a href="{{ route('auteur.contenus.index') }}" class="btn btn-outline-secondary"><i class="bi bi-x-lg" aria-hidden="true"></i> Annuler</a>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-send" aria-hidden="true"></i> Envoyer en relecture</button>
                </div>
            </form>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const select = document.getElementById('premiumSelect');
    const group = document.getElementById('prixGroup');
    const input = document.getElementById('prixInput');
    if (!select || !group || !input) return;
    const sync = () => {
        const premium = select.value === '1';
        group.hidden = !premium;
        input.required = premium;
        if (!premium) input.value = '';
    };
    select.addEventListener('change', sync);
    sync();
});
</script>
@endpush
