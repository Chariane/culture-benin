<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Contenu;
use App\Models\Langue;
use App\Models\Region;
use App\Models\Utilisateur;

class DashboardController extends Controller
{
    public function index()
    {
        $totalContenus = Contenu::count();
        $enAttente = Contenu::where('statut', 'En attente')->count();
        $publies = Contenu::where('statut', 'Bon')->count();
        $auteurs = Utilisateur::whereHas('role', fn ($query) => $query->where('nom', 'Auteur'))->count();
        $regionsCouvertes = Contenu::whereNotNull('id_region')->distinct()->count('id_region');
        $totalRegions = Region::count();
        $totalLangues = Langue::count();

        $contenusParStatut = Contenu::query()
            ->select('statut')
            ->selectRaw('COUNT(*) as total')
            ->groupBy('statut')
            ->pluck('total', 'statut');

        $derniersContenus = Contenu::with(['auteur', 'region', 'type'])
            ->latest('date_creation')
            ->take(6)
            ->get();

        return view('manager.dashboard', compact(
            'totalContenus',
            'enAttente',
            'publies',
            'auteurs',
            'regionsCouvertes',
            'totalRegions',
            'totalLangues',
            'contenusParStatut',
            'derniersContenus'
        ));
    }
}
