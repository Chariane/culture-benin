<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\NotificationPreference;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class NotificationController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        $notifications = $user->notifications()
            ->orderByDesc('date_creation')
            ->paginate(20);
        $unreadCount = $user->notifications()->where('est_lue', false)->count();
        $storedPreferences = NotificationPreference::firstOrCreate(['id_utilisateur' => $user->id_utilisateur]);
        $preferences = [
            'new_content' => $storedPreferences->nouveaux_contenus,
            'comments' => $storedPreferences->commentaires,
            'likes' => $storedPreferences->likes,
            'messages' => $storedPreferences->messages,
            'marketing' => $storedPreferences->marketing,
            'email_notifications' => $storedPreferences->notifications_email,
            'push_notifications' => $storedPreferences->notifications_push,
        ];

        return view('user.notifications.index', compact('notifications', 'unreadCount', 'preferences'));
    }
    
    public function unreadCount()
    {
        $user = Auth::user();
        
        $count = $user->notifications()->where('est_lue', false)->count();
        
        return response()->json(['count' => $count]);
    }

    public function unread()
    {
        return response()->json(Auth::user()->notifications()
            ->where('est_lue', false)
            ->orderByDesc('date_creation')
            ->get());
    }
    
    public function markAsRead($id)
    {
        $user = Auth::user();
        
        $notification = $user->notifications()->where('id_notification', $id)->first();
        
        if ($notification) {
            $notification->marquerCommeLue();
            return response()->json(['success' => true, 'message' => 'Notification marquée comme lue']);
        }
        
        return response()->json(['error' => 'Notification non trouvée'], 404);
    }
    
    public function markAllAsRead()
    {
        $user = Auth::user();
        
        $user->notifications()->where('est_lue', false)->update(['est_lue' => true, 'date_lecture' => now()]);
        
        return response()->json(['success' => true, 'message' => 'Toutes les notifications marquées comme lues']);
    }
    
    public function delete($id)
    {
        $user = Auth::user();
        
        $user->notifications()->where('id_notification', $id)->delete();
        
        return response()->json(['success' => true, 'message' => 'Notification supprimée']);
    }
    
    public function clearAll()
    {
        $user = Auth::user();
        
        $user->notifications()->delete();
        
        return response()->json(['success' => true, 'message' => 'Toutes les notifications supprimées']);
    }
    
    public function preferences()
    {
        $user = Auth::user();
        
        // Récupérer les préférences de notification
        $preferences = NotificationPreference::firstOrCreate(['id_utilisateur' => $user->id_utilisateur]);

        return response()->json($preferences);
    }
    
    public function updatePreferences(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'new_content' => 'boolean',
            'comments' => 'boolean',
            'likes' => 'boolean',
            'messages' => 'boolean',
            'marketing' => 'boolean',
            'email_notifications' => 'boolean',
            'push_notifications' => 'boolean',
        ]);
        
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        
        $user = Auth::user();
        
        $mapping = [
            'new_content' => 'nouveaux_contenus',
            'comments' => 'commentaires',
            'likes' => 'likes',
            'messages' => 'messages',
            'marketing' => 'marketing',
            'email_notifications' => 'notifications_email',
            'push_notifications' => 'notifications_push',
        ];
        $values = [];
        foreach ($mapping as $input => $column) {
            $values[$column] = $request->boolean($input);
        }
        $preferences = NotificationPreference::updateOrCreate(
            ['id_utilisateur' => $user->id_utilisateur],
            $values + ['date_modification' => now()]
        );
        
        return response()->json([
            'message' => 'Préférences de notification mises à jour',
            'success' => true,
            'preferences' => $preferences,
        ]);
    }
}
