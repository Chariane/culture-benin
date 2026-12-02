<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Contenu;
use App\Models\Region;
use App\Models\Utilisateur;

class ShowcaseController extends Controller
{
    public function recit(string $slug)
    {
        $contenu = Contenu::query()
            ->where('slug', $slug)
            ->where('statut', 'Bon')
            ->firstOrFail();

        return redirect()->route('contenus.show', $contenu);
    }

    public function territoire(string $slug)
    {
        $region = Region::where('slug', $slug)->firstOrFail();

        return redirect()->route('regions.show', $region);
    }

    public function auteur(string $slug)
    {
        $auteur = Utilisateur::where('slug', $slug)
            ->whereHas('role', fn ($query) => $query->where('nom', 'Auteur'))
            ->firstOrFail();

        return redirect()->route('auteurs.show', $auteur);
    }
}
