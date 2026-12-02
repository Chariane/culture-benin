@extends('auteur.layout')

@section('title', 'Mon profil auteur — Danxomè')

@section('Content')
<div class="role-page author-page author-profile-page">
    <header class="author-page-heading">
        <div class="author-page-heading__copy">
            <span class="role-eyebrow author-profile-eyebrow">VOTRE IDENTITÉ ÉDITORIALE</span>
            <h1>Mon profil auteur</h1>
            <p>Présentez votre parcours et le regard que vous portez sur les récits et les cultures du Bénin.</p>
        </div>
        <a href="{{ route('auteur.dashboard') }}" class="role-back-link"><i class="bi bi-arrow-left"></i> Retour à l’atelier</a>
    </header>

    <section class="role-panel author-bio-panel" aria-labelledby="author-bio-title">
        <div class="role-panel__heading">
            <div><span class="role-eyebrow">PRÉSENTATION</span><h2 id="author-bio-title">Quelques mots sur vous <span>(facultatif)</span></h2><p>Quelques lignes suffisent pour aider les lecteurs à mieux connaître votre démarche.</p></div>
            <span class="role-panel__symbol"><i class="bi bi-feather"></i></span>
        </div>

        <form action="{{ route('auteur.profil.update') }}" method="POST" class="author-bio-form">
            @csrf
            @method('PUT')
            <label for="biographie" class="form-label">Votre présentation</label>
            <textarea id="biographie" name="biographie" class="form-control" rows="7" maxlength="500" placeholder="Parlez de vos sujets de prédilection, de votre région ou de ce qui vous inspire…" aria-describedby="biographie-help biographie-error">{{ old('biographie', $user->biographie) }}</textarea>
            <div class="author-bio-form__meta"><small id="biographie-help">500 caractères maximum.</small><small><span id="biographie-count">{{ mb_strlen((string) old('biographie', $user->biographie ?? '')) }}</span>/500</small></div>
            @error('biographie')<div class="author-bio-form__error" id="biographie-error">{{ $message }}</div>@enderror

            <div class="author-bio-form__footer">
                <p><i class="bi bi-info-circle"></i> Vous pouvez modifier cette présentation à tout moment.</p>
                <button type="submit" class="btn role-button role-button--author"><i class="bi bi-check2"></i> Enregistrer ma présentation</button>
            </div>
        </form>
    </section>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const biography = document.getElementById('biographie');
    const count = document.getElementById('biographie-count');
    biography?.addEventListener('input', () => { if (count) count.textContent = biography.value.length; });
});
</script>
@endpush
