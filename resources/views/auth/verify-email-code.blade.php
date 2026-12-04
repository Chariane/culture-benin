@extends('layouts.app')

@section('title', 'Vérifier mon adresse e-mail')

@section('content')
<main class="min-h-[70vh] bg-[var(--cb-page)] px-4 py-12 text-[var(--cb-ink)]">
    <section class="mx-auto max-w-xl rounded-3xl border border-[var(--cb-line)] bg-[var(--cb-surface)] p-8 shadow-xl">
        <p class="mb-3 text-xs font-bold uppercase tracking-[.2em] text-[var(--cb-terracotta)]">Sécurité du compte</p>
        <h1 class="text-3xl font-bold">Vérifiez votre adresse e-mail</h1>
        <p class="mt-3 text-[var(--cb-muted)]">Nous avons envoyé un code à six chiffres à <strong>{{ $email }}</strong>. Il expire dans 10 minutes.</p>

        @if (session('status'))
            <p class="mt-5 rounded-xl bg-emerald-50 p-3 text-emerald-800">{{ session('status') }}</p>
        @endif
        @if ($errors->any())
            <div class="mt-5 rounded-xl bg-red-50 p-3 text-red-800">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('verification.code.verify') }}" class="mt-7 space-y-5">
            @csrf
            <label class="block text-sm font-semibold" for="code">Code de vérification</label>
            <input id="code" name="code" type="text" inputmode="numeric" autocomplete="one-time-code" pattern="[0-9]{6}" maxlength="6" required autofocus
                class="w-full rounded-xl border border-[var(--cb-line)] bg-transparent px-4 py-3 text-center text-2xl tracking-[.5em]" aria-describedby="code-help">
            <p id="code-help" class="text-xs text-[var(--cb-muted)]">Ne communiquez ce code à personne.</p>
            <button class="auth-verification-primary" type="submit">
                <span>Vérifier et activer mon compte</span>
                <i class="fas fa-arrow-right" aria-hidden="true"></i>
            </button>
        </form>

        <form method="POST" action="{{ route('verification.code.resend') }}" class="auth-verification-resend-wrap">
            @csrf
            <button class="auth-verification-resend" type="submit">
                <i class="fas fa-envelope-open-text" aria-hidden="true"></i>
                <span>Renvoyer un code</span>
            </button>
        </form>
    </section>
</main>
@endsection
