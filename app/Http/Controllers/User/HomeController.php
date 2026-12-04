<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Contenu;
use App\Models\Commentaire;
use App\Models\Like;
use App\Models\Region;
use App\Models\TypeContenu;
use App\Models\Utilisateur;
use App\Models\View;
use App\Models\Proverbe;
use App\Models\Media;
use App\Models\Paiement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        // Récupérer les types de contenu pour le layout
        $typesContenus = TypeContenu::orderBy('nom_contenu')->get();

        // Contenus récents
        $recentContents = Contenu::where('statut', 'Bon')
            ->with(['auteur', 'type', 'region', 'medias'])
            ->withCount('views')
            ->orderBy('date_creation', 'desc')
            ->limit(6)
            ->get();

        // À la une : publication validée la plus récente qui possède au moins un média.
        $featuredContent = Contenu::where('statut', 'Bon')
            ->whereHas('medias')
            ->with(['auteur', 'type', 'region', 'medias'])
            ->withCount('views')
            ->orderBy('date_creation', 'desc')
            ->first();

        // Contenus populaires (par vues)
        $contenusPopulaires = Contenu::where('statut', 'Bon')
            ->with(['auteur', 'type', 'medias'])
            ->withCount('views')
            ->orderBy('views_count', 'desc')
            ->limit(3)
            ->get();

        // Régions populaires - SOLUTION CORRIGÉE
        $popularRegions = Region::withCount(['contenus' => fn ($query) => $query->where('statut', 'Bon')])
            ->whereHas('contenus', fn ($query) => $query->where('statut', 'Bon'))
            ->orderBy('contenus_count', 'desc')
            ->limit(6)
            ->get();

        $proverbes = Proverbe::with(['langue', 'region'])
            ->where('publie', true)
            ->orderBy('ordre')
            ->limit(3)
            ->get();

        $heroVideos = Media::videos()
            ->whereHas('contenu', fn ($query) => $query->where('statut', 'Bon'))
            ->with(['contenu.medias'])
            ->orderByDesc('id_media')
            ->limit(24)
            ->get();

        // Prefer a native video file: it fills the hero cleanly without YouTube
        // player chrome or embedded side bars. Keep YouTube as a fallback.
        $heroVideo = $heroVideos->first(fn ($media) => !$media->youtube_embed_url)
            ?? $heroVideos->first();

        // Statistiques
        $stats = [
            'contenus' => Contenu::where('statut', 'Bon')->count(),
            'regions' => Region::count(),
            'auteurs' => Utilisateur::whereHas('role', fn ($query) => $query->where('nom', 'Auteur'))->count(),
            'utilisateurs' => Utilisateur::count(),
        ];

        // Si l'utilisateur est connecté, récupérer ses favoris
        $favorisIds = [];
        if (Auth::check()) {
            $user = Auth::user();
            $favorisIds = \App\Models\Favori::where('id_utilisateur', $user->id_utilisateur)
                ->pluck('id_contenu')
                ->toArray();

            // Ajouter la propriété is_favorite aux contenus récents
            $recentContents->each(function ($contenu) use ($favorisIds) {
                $contenu->is_favorite = in_array($contenu->id_contenu, $favorisIds);
            });

            // Ajouter la propriété is_favorite aux contenus populaires
            $contenusPopulaires->each(function ($contenu) use ($favorisIds) {
                $contenu->is_favorite = in_array($contenu->id_contenu, $favorisIds);
            });
        } else {
            // Si non connecté, tous les favoris sont false
            $recentContents->each(function ($contenu) {
                $contenu->is_favorite = false;
            });

            $contenusPopulaires->each(function ($contenu) {
                $contenu->is_favorite = false;
            });
        }

        return view('user.home', compact(
            'typesContenus',
            'recentContents',
            'featuredContent',
            'contenusPopulaires',
            'popularRegions',
            'proverbes',
            'heroVideo',
            'stats'
        ));
    }

    public function dashboard()
    {
        $user = auth()->user();
        $stats = [
            'favoris' => $user->favoris()->count(),
            'lectures' => $user->views()->count(),
            'commentaires' => $user->commentaires()->count(),
        ];

        $lectures = View::with('contenu')
            ->where('id_utilisateur', $user->id_utilisateur)
            ->orderByDesc('date')
            ->take(4)
            ->get()
            ->map(fn ($item) => [
                'type' => 'lecture',
                'titre' => $item->contenu->titre ?? 'Récit consulté',
                'id_contenu' => $item->id_contenu,
                'date' => $item->date ?? $item->created_at,
            ]);

        $commentaires = Commentaire::with('contenu')
            ->where('id_utilisateur', $user->id_utilisateur)
            ->latest('created_at')
            ->take(4)
            ->get()
            ->map(fn ($item) => [
                'type' => 'commentaire',
                'titre' => $item->contenu->titre ?? 'Récit commenté',
                'id_contenu' => $item->id_contenu,
                'date' => $item->created_at ?? $item->date,
            ]);

        $likes = Like::with('contenu')
            ->where('id_utilisateur', $user->id_utilisateur)
            ->latest('created_at')
            ->take(4)
            ->get()
            ->map(fn ($item) => [
                'type' => 'favori',
                'titre' => $item->contenu->titre ?? 'Récit apprécié',
                'id_contenu' => $item->id_contenu,
                'date' => $item->created_at ?? $item->date,
            ]);

        $recentActivity = $lectures->concat($commentaires)->concat($likes)
            ->sortByDesc(fn ($item) => $item['date'])
            ->take(6)
            ->values();

        $purchases = Paiement::with(['contenu.auteur', 'contenu.medias'])
            ->where('id_lecteur', $user->id_utilisateur)
            ->where('statut', 'success')
            ->latest('date_paiement')
            ->limit(4)
            ->get();

        return view('user.dashboard', compact('user', 'recentActivity', 'stats', 'purchases'));
    }
}
