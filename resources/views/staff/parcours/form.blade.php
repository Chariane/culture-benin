@extends($routePrefix === 'admin' ? 'admin.layout' : 'moderateur.layout')

@if($routePrefix === 'admin')
@section('Content')
@else
@section('content')
@endif
<div class="role-page">
    <header class="role-page-heading">
        <div><span class="role-eyebrow"><i class="bi bi-signpost-split"></i> VISITE ÉDITORIALE</span><h1>{{ $isEditing ? 'Modifier le parcours' : 'Composer un parcours' }}</h1><p>Organisez la journée en étapes claires, avec des horaires indicatifs, des lieux et des repères vérifiables.</p></div>
        <a href="{{ route($routePrefix . '.parcours.index') }}" class="role-back-link"><i class="bi bi-arrow-left"></i> Tous les parcours</a>
    </header>

    @if($errors->any())
        <div class="alert alert-danger" role="alert"><strong>Quelques champs sont à corriger.</strong><ul class="mb-0 mt-2">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif

    <form method="POST" action="{{ $isEditing ? route($routePrefix . '.parcours.update', $parcour) : route($routePrefix . '.parcours.store') }}" class="cb-staff-itinerary-form">
        @csrf
        @if($isEditing) @method('PUT') @endif

        <section class="role-panel mb-4">
            <div class="role-panel__heading"><div><span class="role-eyebrow">01 · LE FIL CONDUCTEUR</span><h2>Présenter la journée</h2><p>Donnez envie de partir et précisez ce que le visiteur va vivre.</p></div></div>
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label" for="id_region">Territoire <span class="text-danger">*</span></label><select class="form-select @error('id_region') is-invalid @enderror" name="id_region" id="id_region" required><option value="">Choisir un territoire</option>@foreach($regions as $region)<option value="{{ $region->id_region }}" @selected(old('id_region', $parcour->id_region) == $region->id_region)>{{ $region->nom_region }}</option>@endforeach</select>@error('id_region')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                <div class="col-md-6"><label class="form-label" for="titre">Titre du parcours <span class="text-danger">*</span></label><input class="form-control" id="titre" name="titre" maxlength="180" value="{{ old('titre', $parcour->titre) }}" placeholder="Ex. Une journée au fil des mémoires de Ouidah" required></div>
                <div class="col-12"><label class="form-label" for="accroche">Phrase d’introduction</label><input class="form-control" id="accroche" name="accroche" maxlength="280" value="{{ old('accroche', $parcour->accroche) }}" placeholder="Une phrase pour présenter l’esprit de cette découverte."></div>
                <div class="col-12"><label class="form-label" for="description">Présentation du parcours <span class="text-danger">*</span></label><textarea class="form-control" id="description" name="description" rows="4" minlength="40" maxlength="5000" required placeholder="Expliquez le fil de la visite, les thèmes abordés et le public auquel elle s’adresse.">{{ old('description', $parcour->description) }}</textarea><div class="form-text">Présentez le contexte et le sens de l’itinéraire. Minimum 40 caractères.</div></div>
                <div class="col-md-4"><label class="form-label" for="duree_minutes">Durée indicative (minutes) <span class="text-danger">*</span></label><input class="form-control" type="number" min="30" max="1440" step="15" id="duree_minutes" name="duree_minutes" value="{{ old('duree_minutes', $parcour->duree_minutes ?: 480) }}" required><div class="form-text">480 minutes correspondent à une journée.</div></div>
                <div class="col-md-8"><label class="form-label" for="point_depart">Point de départ (facultatif)</label><input class="form-control" id="point_depart" name="point_depart" maxlength="180" value="{{ old('point_depart', $parcour->point_depart) }}" placeholder="Adresse ou point de rendez-vous à confirmer"></div>
                <div class="col-12"><label class="form-label" for="conseils_pratiques">Conseils pratiques (facultatif)</label><textarea class="form-control" id="conseils_pratiques" name="conseils_pratiques" rows="3" maxlength="5000" placeholder="Accès, équipement, contact ou précaution utile. Indiquez ce qui est confirmé et ce qui doit être vérifié avant la visite.">{{ old('conseils_pratiques', $parcour->conseils_pratiques) }}</textarea></div>
            </div>
        </section>

        <section class="role-panel mb-4">
            <div class="role-panel__heading"><div><span class="role-eyebrow">02 · LA SUITE DES ARRÊTS</span><h2>Composer les étapes</h2><p>L’ordre des lignes est l’ordre de visite. Les horaires restent indicatifs et les coordonnées de carte sont facultatives.</p></div><button type="button" class="btn btn-outline-success" data-add-stop><i class="bi bi-plus-lg"></i> Ajouter une étape</button></div>
            @php
                $blankStep = ['categorie' => 'visite', 'titre' => '', 'lieu' => '', 'heure_debut' => '', 'duree_minutes' => 60, 'adresse' => '', 'description' => '', 'latitude' => '', 'longitude' => '', 'url_carte' => '', 'id_contenu' => ''];
                $steps = old('etapes', $isEditing ? $parcour->etapes->map(fn ($step) => $step->toArray())->all() : [$blankStep]);
                if (empty($steps)) $steps = [$blankStep];
            @endphp
            <div class="cb-staff-stops" data-stops-list>
                @foreach($steps as $index => $step)
                    @include('staff.parcours._step', ['step' => $step, 'index' => $index, 'contenus' => $contenus])
                @endforeach
            </div>
            <template data-stop-template>
                @include('staff.parcours._step', ['step' => $blankStep, 'index' => '__INDEX__', 'contenus' => $contenus])
            </template>
        </section>

        <section class="role-panel mb-4">
            <div class="role-panel__heading"><div><span class="role-eyebrow">03 · VÉRIFICATION ÉDITORIALE</span><h2>Décision éditoriale</h2><p>Un parcours publié devient accessible aux visiteurs. Un refus est communiqué à l’auteur, qui pourra corriger puis soumettre à nouveau.</p></div></div>
            <label class="form-label" for="statut">État du parcours</label>
            <select class="form-select" id="statut" name="statut" required>
                <option value="brouillon" @selected(old('statut', $parcour->statut ?: 'brouillon') === 'brouillon')>En attente d’examen</option>
                <option value="publie" @selected(old('statut', $parcour->statut ?: 'brouillon') === 'publie')>Valider et publier</option>
                <option value="rejete" @selected(old('statut', $parcour->statut ?: 'brouillon') === 'rejete')>Rejeter · corrections requises</option>
            </select>
        </section>

        <div class="d-flex flex-wrap justify-content-end gap-2 pb-4"><a href="{{ route($routePrefix . '.parcours.index') }}" class="btn btn-outline-secondary">Annuler</a><button type="submit" class="btn {{ $routePrefix === 'admin' ? 'btn-primary' : 'role-button role-button--moderator' }}"><i class="bi bi-check2-circle"></i> {{ $isEditing ? 'Enregistrer les modifications' : 'Enregistrer le parcours' }}</button></div>
    </form>
</div>
@endsection

@push('scripts')
<script>
(() => {
    const list = document.querySelector('[data-stops-list]');
    const template = document.querySelector('[data-stop-template]');
    const add = document.querySelector('[data-add-stop]');
    if (!list || !template || !add) return;

    const bindRemove = (scope = list) => scope.querySelectorAll('[data-remove-stop]').forEach((button) => {
        if (button.dataset.bound) return;
        button.dataset.bound = '1';
        button.addEventListener('click', () => {
            const rows = list.querySelectorAll('[data-stop]');
            if (rows.length <= 1) {
                rows[0].querySelectorAll('input, textarea').forEach((input) => { if (input.type !== 'hidden') input.value = ''; });
                rows[0].querySelectorAll('select').forEach((select) => select.selectedIndex = 0);
                return;
            }
            button.closest('[data-stop]')?.remove();
            renumber();
        });
    });

    const renumber = () => list.querySelectorAll('[data-stop]').forEach((row, index) => {
        const label = row.querySelector('[data-stop-number]');
        if (label) label.textContent = String(index + 1).padStart(2, '0');
    });

    add.addEventListener('click', () => {
        const index = list.querySelectorAll('[data-stop]').length;
        list.insertAdjacentHTML('beforeend', template.innerHTML.replaceAll('__INDEX__', String(index)));
        bindRemove(list.lastElementChild);
        renumber();
    });

    bindRemove();
})();
</script>
<script>
(() => {
    const regionSelect = document.getElementById('id_region');
    const filterContentChoices = () => document.querySelectorAll('[data-linked-content]').forEach((select) => {
        const regionId = regionSelect?.value;
        [...select.options].forEach((option) => {
            if (!option.dataset.regionId) return;
            option.hidden = Boolean(regionId && option.dataset.regionId !== regionId && option.value !== select.value);
        });
    });
    regionSelect?.addEventListener('change', filterContentChoices);
    filterContentChoices();
})();
</script>
@endpush
