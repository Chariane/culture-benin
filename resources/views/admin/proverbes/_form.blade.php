<form method="POST" action="{{ $action }}">
    @csrf
    @if($method !== 'POST') @method($method) @endif
    <div class="card-body row g-3">
        <div class="col-md-6">
            <label for="id_langue" class="form-label">Langue</label>
            <select id="id_langue" name="id_langue" class="form-select" required>
                <option value="">Choisir une langue</option>
                @foreach($langues as $langue)
                    <option value="{{ $langue->id_langue }}" @selected(old('id_langue', $proverbe->id_langue ?? '') == $langue->id_langue)>{{ $langue->nom_langue }}</option>
                @endforeach
            </select>
            @error('id_langue')<div class="text-danger small">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label for="id_region" class="form-label">Territoire associé (facultatif)</label>
            <select id="id_region" name="id_region" class="form-select">
                <option value="">Aucun territoire</option>
                @foreach($regions as $region)
                    <option value="{{ $region->id_region }}" @selected(old('id_region', $proverbe->id_region ?? '') == $region->id_region)>{{ $region->nom_region }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-12">
            <label for="texte" class="form-label">Texte original</label>
            <textarea id="texte" name="texte" class="form-control" rows="2" required>{{ old('texte', $proverbe->texte ?? '') }}</textarea>
            @error('texte')<div class="text-danger small">{{ $message }}</div>@enderror
        </div>
        <div class="col-12">
            <label for="traduction" class="form-label">Traduction</label>
            <textarea id="traduction" name="traduction" class="form-control" rows="2" required>{{ old('traduction', $proverbe->traduction ?? '') }}</textarea>
            @error('traduction')<div class="text-danger small">{{ $message }}</div>@enderror
        </div>
        <div class="col-12">
            <label for="explication" class="form-label">Explication (facultative)</label>
            <textarea id="explication" name="explication" class="form-control" rows="2">{{ old('explication', $proverbe->explication ?? '') }}</textarea>
        </div>
        <div class="col-md-4">
            <label for="ordre" class="form-label">Ordre d’affichage</label>
            <input id="ordre" type="number" name="ordre" min="0" max="9999" class="form-control" value="{{ old('ordre', $proverbe->ordre ?? 0) }}" required>
        </div>
        <div class="col-md-8 d-flex align-items-end">
            <input type="hidden" name="publie" value="0">
            <div class="form-check mb-2">
                <input id="publie" type="checkbox" name="publie" value="1" class="form-check-input" @checked(old('publie', $proverbe->publie ?? true))>
                <label for="publie" class="form-check-label">Afficher sur la page d’accueil</label>
            </div>
        </div>
    </div>
    <div class="card-footer d-flex gap-2">
        <a href="{{ route('admin.proverbes.index') }}" class="btn btn-secondary">Annuler</a>
        <button type="submit" class="btn btn-success">Enregistrer</button>
    </div>
</form>
