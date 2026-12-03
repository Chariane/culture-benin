<?php

namespace App\Http\Controllers\Moderateur;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Contenu;
use App\Models\Versement;
use App\Models\DecisionModeration;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        // Statistiques
        $en_attente = Contenu::where('statut', 'En attente')->count();

        // contenus que CE modérateur a marqué
        $hasDecisionTable = Schema::hasTable('decisions_moderation');
        $hasPayoutTable = Schema::hasTable('versements');
        $valides = $hasDecisionTable
            ? DecisionModeration::where('statut_decision', 'Bon')->where('id_moderateur', $userId)->count()
            : Contenu::where('statut', 'Bon')->where('id_moderateur', $userId)->count();

        $rejetes = $hasDecisionTable
            ? DecisionModeration::where('statut_decision', 'Médiocre')->where('id_moderateur', $userId)->count()
            : Contenu::where('statut', 'Médiocre')->where('id_moderateur', $userId)->count();

        $totalVerse = $hasPayoutTable ? (float) Versement::where('id_destinataire', $userId)->where('role_destinataire', 'Modérateur')->sum('montant') : 0;
        $versementsRecents = $hasPayoutTable
            ? Versement::where('id_destinataire', $userId)->where('role_destinataire', 'Modérateur')->latest('date_versement')->limit(5)->get()
            : collect();
        $migrationsRequired = !$hasDecisionTable || !$hasPayoutTable;

        return view('moderateur.dashboard', compact(
            'en_attente',
            'valides',
            'rejetes',
            'totalVerse',
            'versementsRecents',
            'migrationsRequired'
        ));
    }
}
