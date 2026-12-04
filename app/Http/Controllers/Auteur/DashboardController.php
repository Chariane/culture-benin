<?php

namespace App\Http\Controllers\Auteur;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Contenu;
use App\Models\Commentaire;
use App\Models\Media;
use App\Models\Paiement;
use App\Models\Versement;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // === STATISTIQUES CONTENUS ===
        $bons = Contenu::where('id_auteur', $user->id_utilisateur)
                        ->where('statut', 'Bon')
                        ->count();

        $mediocres = Contenu::where('id_auteur', $user->id_utilisateur)
                             ->where('statut', 'Médiocre')
                             ->count();

        $attentes = Contenu::where('id_auteur', $user->id_utilisateur)
                            ->where('statut', 'En attente')
                            ->count();


        // === COMMENTAIRES SUR LES CONTENUS DE L'AUTEUR ===
        $commentairesContenus = Commentaire::with(['utilisateur', 'contenu'])
            ->whereHas('contenu', function ($query) use ($user) {
                $query->where('id_auteur', $user->id_utilisateur);
            })
            ->latest()
            ->take(5)
            ->get();

        // === COMMENTAIRES SUR LES MÉDIAS DES CONTENUS DE L'AUTEUR ===
        // Liste des médias appartenant à l'auteur
        $mediaIds = Media::whereHas('contenu', function ($q) use ($user) {
                $q->where('id_auteur', $user->id_utilisateur);
            })
            ->pluck('id_media');

        // Commentaires liés à ces médias
        $commentairesMedias = Commentaire::with(['utilisateur', 'contenu'])
            ->whereIn('id_contenu', function ($q) use ($mediaIds) {
                $q->select('id_contenu')
                  ->from('medias')
                  ->whereIn('id_media', $mediaIds);
            })
            ->latest()
            ->take(5)
            ->get();

        $hasAuthorLedger = Schema::hasColumn('paiements', 'id_auteur') && Schema::hasColumn('paiements', 'part_auteur');
        $hasPayoutTable = Schema::hasTable('versements');
        $migrationsRequired = !$hasAuthorLedger || !$hasPayoutTable;
        $salesQuery = Paiement::query()->where('statut', 'success');
        if ($hasAuthorLedger) {
            $salesQuery->where('id_auteur', $user->id_utilisateur);
        } else {
            $salesQuery->whereHas('contenu', fn ($query) => $query->where('id_auteur', $user->id_utilisateur)->where('premium', true));
        }
        $ventesPremium = (clone $salesQuery)->with('contenu')->latest('date_paiement')->take(5)->get();
        $percentage = max(0, min(100, (float) config('finance.author_share_percentage', 40)));
        $totalVentesBrutes = (float) (clone $salesQuery)->sum('montant');
        $revenuAuteur = $hasAuthorLedger
            ? (float) (clone $salesQuery)->sum('part_auteur')
            : round($totalVentesBrutes * $percentage / 100, 2);
        if (!$hasAuthorLedger) {
            $ventesPremium->each(fn ($sale) => $sale->part_auteur = round((float) $sale->montant * $percentage / 100, 2));
        }
        $totalVerse = $hasPayoutTable
            ? (float) Versement::where('id_destinataire', $user->id_utilisateur)->where('role_destinataire', 'Auteur')->where('statut', 'sent')->sum('montant')
            : 0;
        $finance = [
            'ventes' => (clone $salesQuery)->count(),
            'brut' => $totalVentesBrutes,
            'revenu' => $revenuAuteur,
            'verse' => $totalVerse,
            'solde' => max(0, $revenuAuteur - $totalVerse),
            'pourcentage' => $percentage,
        ];

        return view('auteur.dashboard', compact(
            'bons',
            'mediocres',
            'attentes',
            'commentairesContenus',
            'commentairesMedias',
            'ventesPremium',
            'finance',
            'migrationsRequired'
        ));
    }
}
