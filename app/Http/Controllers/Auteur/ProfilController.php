<?php

namespace App\Http\Controllers\Auteur;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfilController extends Controller
{
    public function edit()
    {
        return view('auteur.profil.edit', ['user' => Auth::user()]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'biographie' => ['nullable', 'string', 'max:500'],
        ]);

        Auth::user()->update($validated);

        return redirect()->route('auteur.profil.edit')
            ->with('success', 'Votre présentation a été mise à jour.');
    }
}
