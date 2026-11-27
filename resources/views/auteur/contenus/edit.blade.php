@extends('auteur.layout')

@section('title', 'Modifier un récit — Culture Bénin')

@section('Content')
<div class="culture-form-page">
    <header class="culture-form-heading">
        <div class="culture-form-heading__copy"><span class="culture-form-heading__eyebrow"><i class="bi bi-pencil-square" aria-hidden="true"></i> ATELIER D’AUTEUR · MODIFICATION</span><h1>Faire évoluer votre récit</h1><p>Vos changements seront relus par l’équipe éditoriale avant la prochaine publication.</p></div>
        <a href="{{ route('auteur.contenus.index') }}" class="culture-form-back"><i class="bi bi-arrow-left" aria-hidden="true"></i> Mes récits</a>
    </header>
    <section class="culture-form-card">
        <div class="culture-form-card__intro"><span class="culture-form-card__icon"><i class="bi bi-journal-richtext" aria-hidden="true"></i></span><div><strong>{{ $contenu->titre }}</strong><span>Les champs marqués d’un astérisque sont nécessaires. Les modifications renverront le récit en relecture.</span></div></div>
        <div class="culture-form-card__body">
            <form action="{{ route('auteur.contenus.update', $contenu->id_contenu) }}" method="POST" data-submit-feedback>
                @csrf
                @method('PUT')
                <section class="culture-form-section" aria-labelledby="story-section-title"><h2 class="culture-form-section__title" id="story-section-title"><span>01</span> Le cœur du récit</h2>
                    <div class="mb-3"><label for="titre" class="form-label">Titre du récit <span class="text-danger">*</span></label><input id="titre" type="text" name="titre" maxlength="255" class="form-control @error('titre') is-invalid @enderror" value="{{ old('titre', $contenu->titre) }}" required aria-describedby="titre-help"> <div class="form-text" id="titre-help">Un titre clair permet aux lecteurs de trouver votre récit.</div>@error('titre')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                    <div><label for="texte" class="form-label">Votre récit <span class="text-danger">*</span></label><textarea id="texte" name="texte" class="form-control @error('texte') is-invalid @enderror" rows="9" required aria-describedby="texte-count">{{ old('texte', $contenu->texte) }}</textarea><div class="culture-character-count" id="texte-count" data-character-count="texte"><span>Une précision, un contexte ou une source peut enrichir la transmission.</span><span><b data-character-value>0</b> caractères</span></div>@error('texte')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror</div>
                </section>
                <section class="culture-form-section" aria-labelledby="context-section-title"><h2 class="culture-form-section__title" id="context-section-title"><span>02</span> Contexte et transmission</h2>
                    <div class="row g-3">
                        <div class="col-md-6"><label for="id_type_contenu" class="form-label">Genre du récit <span class="text-muted fw-normal">(facultatif)</span></label><select id="id_type_contenu" name="id_type_contenu" class="form-select @error('id_type_contenu') is-invalid @enderror"><option value="">Choisir un genre</option>@foreach($types as $type)<option value="{{ $type->id_type_contenu }}" @selected(old('id_type_contenu', $contenu->id_type_contenu) == $type->id_type_contenu)>{{ $type->nom_contenu }}</option>@endforeach</select>@error('id_type_contenu')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                        <div class="col-md-6"><label for="id_region" class="form-label">Région concernée <span class="text-muted fw-normal">(facultatif)</span></label><select id="id_region" name="id_region" class="form-select @error('id_region') is-invalid @enderror"><option value="">Non précisée</option>@foreach($regions as $region)<option value="{{ $region->id_region }}" @selected(old('id_region', $contenu->id_region) == $region->id_region)>{{ $region->nom_region }}</option>@endforeach</select>@error('id_region')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                        <div class="col-md-6"><label for="id_langue" class="form-label">Langue du récit <span class="text-muted fw-normal">(facultatif)</span></label><select id="id_langue" name="id_langue" class="form-select @error('id_langue') is-invalid @enderror"><option value="">Non précisée</option>@foreach($langues as $langue)<option value="{{ $langue->id_langue }}" @selected(old('id_langue', $contenu->id_langue) == $langue->id_langue)>{{ $langue->nom_langue }}</option>@endforeach</select>@error('id_langue')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                        <div class="col-md-6"><label for="parent_id" class="form-label">Récit d’origine <span class="text-muted fw-normal">(facultatif)</span></label><select id="parent_id" name="parent_id" class="form-select @error('parent_id') is-invalid @enderror"><option value="">Aucun lien</option>@foreach($contenusOrigine as $c)<option value="{{ $c->id_contenu }}" @selected(old('parent_id', $contenu->parent_id) == $c->id_contenu)>{{ $c->titre }}</option>@endforeach</select>@error('parent_id')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                    </div>
                </section>
                <section class="culture-form-section" aria-labelledby="access-section-title"><h2 class="culture-form-section__title" id="access-section-title"><span>03</span> Accès au contenu</h2>
                    <div class="row g-3 align-items-start"><div class="col-md-6"><label for="premiumSelect" class="form-label">Mode d’accès</label><select name="premium" id="premiumSelect" class="form-select @error('premium') is-invalid @enderror"><option value="0" @selected(old('premium', $contenu->premium ? '1' : '0') == '0')>Libre — gratuit pour tous</option><option value="1" @selected(old('premium', $contenu->premium ? '1' : '0') == '1')>Premium — accès payant</option></select>@error('premium')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                        <div class="col-md-6" id="prixGroup" @if(old('premium', $contenu->premium ? '1' : '0') != '1') hidden @endif><label for="prixInput" class="form-label">Prix indicatif (FCFA) <span class="text-danger">*</span></label><div class="input-group"><input type="number" min="0" max="100" step="1" name="prix" id="prixInput" class="form-control @error('prix') is-invalid @enderror" value="{{ old('prix', $contenu->prix) }}"><span class="input-group-text">FCFA</span></div>@error('prix')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror</div></div>
                </section>
                @if($contenu->statut === 'Bon')<div class="alert alert-warning d-flex gap-2 align-items-start" role="note"><i class="bi bi-info-circle mt-1" aria-hidden="true"></i><span>Après modification, le récit repassera en relecture avant sa prochaine publication.</span></div>@endif
                <div class="culture-form-actions"><a href="{{ route('auteur.contenus.index') }}" class="btn btn-outline-secondary"><i class="bi bi-x-lg" aria-hidden="true"></i> Annuler</a><button type="submit" class="btn btn-primary"><i class="bi bi-check2" aria-hidden="true"></i> Enregistrer les changements</button></div>
            </form>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const select = document.getElementById('premiumSelect'); const group = document.getElementById('prixGroup'); const input = document.getElementById('prixInput');
    if (!select || !group || !input) return;
    const sync = () => { const premium = select.value === '1'; group.hidden = !premium; input.required = premium; if (!premium) input.value = ''; };
    select.addEventListener('change', sync); sync();
});
</script>
@endpush
