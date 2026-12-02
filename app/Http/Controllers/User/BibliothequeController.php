<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Contenu;
use App\Models\Paiement;
use App\Models\View;
use App\Models\Like;
use App\Models\Commentaire;
use App\Models\Notification;
use App\Models\ObjectifLecture;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BibliothequeController extends Controller
{
    public function index(Request $request)
{
    $user = Auth::user();

    $objectif = ObjectifLecture::firstOrCreate(['id_utilisateur' => $user->id_utilisateur]);
    $currentMonth = View::where('id_utilisateur', $user->id_utilisateur)
        ->where('date', '>=', now()->startOfMonth())
        ->count();
    $currentWeek = View::where('id_utilisateur', $user->id_utilisateur)
        ->where('date', '>=', now()->startOfWeek())
        ->count();

    $stats = [
        'total_views' => View::where('id_utilisateur', $user->id_utilisateur)->count(),
        'total_likes' => Like::where('id_utilisateur', $user->id_utilisateur)->count(),
        'total_comments' => Commentaire::where('id_utilisateur', $user->id_utilisateur)->count(),
        'total_favorites' => $user->favoris()->count(),
    ];

    $continueReading = View::where('id_utilisateur', $user->id_utilisateur)
        ->where('termine', false)
        ->where('progression', '>', 0)
        ->whereHas('contenu', fn ($query) => $query->where('statut', 'Bon'))
        ->with('contenu.auteur', 'contenu.type', 'contenu.medias.typeMedia')
        ->orderBy('derniere_lecture', 'desc')
        ->limit(5)
        ->get();

    $viewActivities = View::where('id_utilisateur', $user->id_utilisateur)
        ->with('contenu')
        ->latest('date')
        ->limit(8)
        ->get()
        ->map(fn ($item) => (object) ['type' => 'view', 'contenu' => $item->contenu, 'date' => $item->date ?? $item->updated_at]);
    $likeActivities = Like::where('id_utilisateur', $user->id_utilisateur)
        ->with('contenu')
        ->latest('created_at')
        ->limit(8)
        ->get()
        ->map(fn ($item) => (object) ['type' => 'like', 'contenu' => $item->contenu, 'date' => $item->created_at ?? $item->date]);
    $commentActivities = Commentaire::where('id_utilisateur', $user->id_utilisateur)
        ->with('contenu')
        ->latest('created_at')
        ->limit(8)
        ->get()
        ->map(fn ($item) => (object) ['type' => 'comment', 'contenu' => $item->contenu, 'date' => $item->created_at ?? $item->date]);
    $recentActivities = $viewActivities->concat($likeActivities)->concat($commentActivities)
        ->filter(fn ($activity) => $activity->contenu)
        ->sortByDesc('date')
        ->take(10)
        ->values();

    $readContentIds = View::where('id_utilisateur', $user->id_utilisateur)->pluck('id_contenu');
    $recommendations = Contenu::where('statut', 'Bon')
        ->whereNotIn('id_contenu', $readContentIds)
        ->with(['type', 'medias.typeMedia'])
        ->orderByDesc('date_creation')
        ->limit(5)
        ->get();
    $notifications = Notification::where('id_utilisateur', $user->id_utilisateur)
        ->orderByDesc('date_creation')
        ->limit(5)
        ->get();
    $goals = [
        'current_month' => $currentMonth,
        'monthly_goal' => $objectif->objectif_mensuel,
        'current_week' => $currentWeek,
        'weekly_goal' => $objectif->objectif_hebdomadaire,
    ];

    return view('user.bibliotheque.index', [
        'stats' => $stats,
        'continueReading' => $continueReading,
        'recentActivities' => $recentActivities,
        'recommendations' => $recommendations,
        'notifications' => $notifications,
        'goals' => $goals,
    ]);
}

    public function updateReadingGoals(Request $request)
    {
        $validated = $request->validate([
            'monthly_goal' => 'required|integer|min:1|max:200',
            'weekly_goal' => 'required|integer|min:1|max:100',
        ]);

        ObjectifLecture::updateOrCreate(
            ['id_utilisateur' => Auth::user()->id_utilisateur],
            [
                'objectif_mensuel' => $validated['monthly_goal'],
                'objectif_hebdomadaire' => $validated['weekly_goal'],
            ]
        );

        return response()->json(['message' => 'Objectifs mis à jour.']);
    }
    
    public function purchasedContents(Request $request)
    {
        return $this->getPurchasedContents($request);
    }
    
    public function savedContents(Request $request)
    {
        return $this->getSavedContents($request);
    }
    
    public function createCollection(Request $request)
    {
        $request->validate([
            'nom_collection' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_privee' => 'sometimes|boolean',
        ]);
        
        $user = Auth::user();
        
        $collection = $user->collections()->create([
            'nom_collection' => $request->nom_collection,
            'description' => $request->description,
            'is_privee' => $request->boolean('is_privee', true),
            'date_creation' => now(),
        ]);
        
        return response()->json([
            'message' => 'Collection créée',
            'collection' => $collection,
        ], 201);
    }
    
    public function addToCollection(Request $request, $collectionId)
    {
        $request->validate([
            'id_contenu' => 'required|exists:contenus,id_contenu',
        ]);
        
        $user = Auth::user();
        $collection = $user->collections()->findOrFail($collectionId);
        
        // Vérifier si l'utilisateur a accès au contenu
        $contenu = Contenu::findOrFail($request->id_contenu);
        
        // Pour les contenus premium, vérifier l'achat
        if ($contenu->premium && ! $this->hasPurchased($contenu->id_contenu, $user)) {
            return response()->json(['error' => 'Vous devez acheter ce contenu premium pour l\'ajouter à votre collection'], 403);
        }
        
        // Ajouter le contenu à la collection
        if (!$collection->contenus()->where('id_contenu', $contenu->id_contenu)->exists()) {
            $collection->contenus()->attach($contenu->id_contenu);
        }
        
        return response()->json(['message' => 'Contenu ajouté à la collection']);
    }
    
    public function removeFromCollection(Request $request, $collectionId)
    {
        $request->validate([
            'id_contenu' => 'required|exists:contenus,id_contenu',
        ]);
        
        $user = Auth::user();
        $collection = $user->collections()->findOrFail($collectionId);
        
        $collection->contenus()->detach($request->id_contenu);
        
        return response()->json(['message' => 'Contenu retiré de la collection']);
    }
    
    public function updateCollection(Request $request, $collectionId)
    {
        $request->validate([
            'nom_collection' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'is_privee' => 'sometimes|boolean',
        ]);
        
        $user = Auth::user();
        $collection = $user->collections()->findOrFail($collectionId);
        
        $collection->update(array_merge($request->only(['nom_collection', 'description', 'is_privee']), [
            'date_modification' => now(),
        ]));
        
        return response()->json([
            'message' => 'Collection mise à jour',
            'collection' => $collection,
        ]);
    }
    
    public function deleteCollection($collectionId)
    {
        $user = Auth::user();
        $collection = $user->collections()->findOrFail($collectionId);
        
        $collection->delete();
        
        return response()->json(['message' => 'Collection supprimée']);
    }
    
    public function getCollection($collectionId)
    {
        $user = Auth::user();
        $collection = $user->collections()
            ->with('contenus')
            ->findOrFail($collectionId);
            
        return response()->json($collection);
    }
    
    public function organizeShelves(Request $request)
    {
        // Logique pour organiser les étagères
        // À implémenter selon vos besoins
        
        return response()->json(['message' => 'Organisation des étagères enregistrée']);
    }
    
    private function getPurchasedContents(Request $request)
    {
        $user = Auth::user();
        
        $query = Paiement::where('id_lecteur', $user->id_utilisateur)
            ->where('statut', 'success')
            ->with('contenu');
            
        if ($request->has('sort')) {
            $query->orderBy('date_paiement', $request->sort);
        } else {
            $query->orderBy('date_paiement', 'desc');
        }
        
        return $query->paginate($request->get('per_page', 20));
    }
    
    private function getSavedContents(Request $request)
    {
        $user = Auth::user();
        
        // Récupérer les contenus sauvegardés (favoris)
        // Adaptez selon votre structure
        $query = $user->favoris()->with(['auteur', 'type', 'medias.typeMedia']);
        
        if ($request->has('sort')) {
            $query->orderByPivot('date_ajout', $request->sort === 'asc' ? 'asc' : 'desc');
        } else {
            $query->orderByPivot('date_ajout', 'desc');
        }
        
        return $query->paginate(min(48, max(1, (int) $request->get('per_page', 20))));
    }
    
    private function getCollections($user)
    {
        // Récupérer les collections de l'utilisateur
        // Vous devrez créer un modèle Collection
        return $user->collections()->withCount('contenus')->get();
    }
    
    private function hasPurchased($contenuId, $user)
    {
        return Paiement::where('id_contenu', $contenuId)
            ->where('id_lecteur', $user->id_utilisateur)
            ->where('statut', 'success')
            ->exists();
    }
}
