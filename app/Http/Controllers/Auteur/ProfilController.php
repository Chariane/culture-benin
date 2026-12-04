<?php

namespace App\Http\Controllers\Auteur;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use App\Models\Langue;

class ProfilController extends Controller
{
    public function edit()
    {
        $user = Auth::user();
        $languageTableReady = Schema::hasTable('auteur_langues');
        $selectedLanguages = $languageTableReady
            ? $user->languesAuteur->pluck('id_langue')->map(fn ($id) => (int) $id)->all()
            : [];
        return view('auteur.profil.edit', [
            'user' => $user,
            'languesDisponibles' => Langue::orderBy('nom_langue')->get(),
            'languesSelectionnees' => $selectedLanguages,
            'languageTableReady' => $languageTableReady,
        ]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'biographie' => ['nullable', 'string', 'max:500'],
            'telephone_contact' => ['nullable', 'string', 'max:40'],
            'langues' => ['nullable', 'array'],
            'langues.*' => ['integer', 'distinct', 'exists:langues,id_langue'],
        ]);

        $validated['telephone_contact'] = filled($validated['telephone_contact'] ?? null)
            ? trim($validated['telephone_contact'])
            : null;

        $languageIds = $validated['langues'] ?? [];
        unset($validated['langues']);
        Auth::user()->update($validated);
        if (Schema::hasTable('auteur_langues')) {
            Auth::user()->languesAuteur()->sync($languageIds);
        }

        return redirect()->route('auteur.profil.edit')
            ->with('success', 'Votre profil auteur a été mis à jour.');
    }
}
