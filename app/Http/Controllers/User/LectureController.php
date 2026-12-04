<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Contenu;
use App\Models\View;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class LectureController extends Controller
{
    public function read($id)
    {
        $user = Auth::user();
        $content = Contenu::where('statut', 'Bon')
            ->with(['medias', 'langue'])
            ->findOrFail($id);
            
        // Vérifier l'accès premium si nécessaire
        if ($content->premium && !$this->hasPremiumAccess($content->id_contenu, $user)) {
            return response()->json(['error' => 'Accès refusé. Contenu premium.'], 403);
        }
        
        // Marquer comme en cours de lecture
        $this->markAsReading($content->id_contenu, $user);
        
        return response()->json([
            'content' => $content,
            'media_urls' => $this->getMediaUrls($content->medias),
            'reading_progress' => $this->getReadingProgress($content->id_contenu, $user),
        ]);
    }
    
    public function markAsCompleted(Request $request, $id)
    {
        $user = Auth::user();
        $content = Contenu::where('statut', 'Bon')->findOrFail($id);

        if ($content->premium && ! $this->hasPremiumAccess($content->id_contenu, $user)) {
            return response()->json(['message' => 'Achetez ce contenu premium avant de le marquer comme lu.'], 403);
        }
        
        View::updateOrCreate(
            [
                'id_utilisateur' => $user->id_utilisateur,
                'id_contenu' => $id,
            ],
            [
                'date' => now(),
                'progression' => 100,
                'termine' => true,
                'derniere_lecture' => now(),
            ]
        );
        
        return response()->json([
            'message' => 'Contenu marqué comme lu. Il est maintenant dans votre bibliothèque.',
            'completed' => true,
        ]);
    }
    
    public function history()
    {
        $user = Auth::user();
        
        $history = View::where('id_utilisateur', $user->id_utilisateur)
            ->with('contenu')
            ->orderBy('date', 'desc')
            ->paginate(20);
            
        return response()->json($history);
    }
    
    public function continueReading()
    {
        $user = Auth::user();
        
        $inProgress = View::where('id_utilisateur', $user->id_utilisateur)
            ->where('termine', false)
            ->where('progression', '>', 0)
            ->with('contenu')
            ->orderByDesc('derniere_lecture')
            ->take(5)
            ->get();
            
        return response()->json($inProgress);
    }
    
    private function hasPremiumAccess($contenuId, $user)
    {
        if (!$user) return false;
        
        return \App\Models\Paiement::where('id_contenu', $contenuId)
            ->where('id_lecteur', $user->id_utilisateur)
            ->where('statut', 'success')
            ->exists();
    }
    
    private function markAsReading($contenuId, $user)
    {
        if (!$user) return;
        
        View::updateOrCreate(
            [
                'id_utilisateur' => $user->id_utilisateur,
                'id_contenu' => $contenuId,
            ],
            [
                'date' => now(),
                'derniere_lecture' => now(),
            ]
        );
    }
    
    private function getMediaUrls($medias)
    {
        $urls = [];
        foreach ($medias as $media) {
            $urls[] = [
                'type' => $media->type_label ?? 'unknown',
                'url' => $media->url,
                'id' => $media->id_media,
            ];
        }
        return $urls;
    }
    
    private function getReadingProgress($contenuId, $user)
    {
        if (!$user) return 0;
        
        $view = View::where('id_utilisateur', $user->id_utilisateur)
            ->where('id_contenu', $contenuId)
            ->first();
            
        return $view ? ($view->progression ?? 0) : 0;
    }
}
