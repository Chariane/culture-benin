<?php

namespace App\Http\Controllers\Moderateur;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Contenu;
use App\Models\DecisionModeration;
use App\Services\EditorialReviewMessenger;
use Illuminate\Support\Facades\Schema;
use Yajra\DataTables\Facades\DataTables;
use Carbon\Carbon;

class ContenuController extends Controller
{
    /**
     * DataTable: contenus en attente
     */
    public function enAttenteData(Request $request)
    {
        $query = Contenu::where('statut', 'En attente')
            ->with(['auteur', 'type']);

        return DataTables::of($query)
            ->addColumn('auteur', fn($c) => $c->auteur->nom ?? '—')
            ->addColumn('type', fn($c) => $c->type->nom_contenu ?? '—')
            ->addColumn('actions', function($c) {
                $url = route('moderateur.contenus.show', $c->id_contenu);
                return '<a class="role-table-action" href="' . e($url) . '">Lire le récit <i class="bi bi-arrow-up-right"></i></a>';
            })
            ->rawColumns(['actions'])
            ->make(true);
    }

    /** Affiche la file complète des contenus en attente. */
    public function indexEnAttente()
    {
        $en_attente = Contenu::where('statut', 'En attente')->count();

        return view('moderateur.contenus.index', compact('en_attente'));
    }

    /**
     * DataTable: contenus validés par ce modérateur (archive)
     */
    public function validesData()
    {
        $userId = Auth::id();

        $query = Contenu::where('statut', 'Bon')
            ->where('id_moderateur', $userId)
            ->with('auteur');

        return DataTables::of($query)
            ->addColumn('auteur', fn($c) => $c->auteur->nom ?? '—')
            ->editColumn('date_validation', fn($c) => Carbon::parse($c->date_validation)->format('Y-m-d H:i'))
            ->make(true);
    }

    /**
     * DataTable: contenus médiocres par ce modérateur (archive)
     */
    public function mediocresData()
    {
        $userId = Auth::id();

        $query = Contenu::where('statut', 'Médiocre')
            ->where('id_moderateur', $userId)
            ->with('auteur');

        return DataTables::of($query)
            ->addColumn('auteur', fn($c) => $c->auteur->nom ?? '—')
            ->editColumn('date_validation', fn($c) => Carbon::parse($c->date_validation)->format('Y-m-d H:i'))
            ->make(true);
    }

    /**
     * Show single contenu (used by modal via AJAX; you can also use server render)
     */
    public function show(Contenu $contenu)
    {
        $contenu->load(['auteur', 'type', 'region', 'langue', 'medias']);

        // On peut autoriser via middleware IsModerateur; ici juste retourner la vue
        // renvoyer JSON ou view selon usage. Pour simplicité, renvoyons JSON si AJAX.
        if(request()->ajax()) {
            return response()->json($contenu);
        }
        return view('moderateur.contenus.show', compact('contenu'));
    }

    /**
     * Change statut (Bon / Médiocre) — action AJAX
     */
    public function changeStatut(Request $request, Contenu $contenu, EditorialReviewMessenger $messenger)
    {
        $request->validate([
            'statut' => 'required|in:Bon,Médiocre',
        ]);

        $statut = $request->input('statut');
        $ancienStatut = $contenu->statut;

        $contenu->statut = $statut;
        $contenu->id_moderateur = Auth::id();
        $contenu->date_validation = now();
        $contenu->save();

        $authorEmailSent = true;
        if ($ancienStatut === 'En attente' && in_array($statut, ['Bon', 'Médiocre'], true) && $contenu->id_auteur) {
            $authorEmailSent = $messenger->notifyContentDecision($contenu->fresh());
        }

        if (Schema::hasTable('decisions_moderation')) {
            DecisionModeration::create([
                'id_contenu' => $contenu->id_contenu,
                'id_moderateur' => Auth::user()->id_utilisateur,
                'statut_precedent' => $ancienStatut,
                'statut_decision' => $statut,
                'date_decision' => now(),
            ]);
        }

        // recalculer stats à renvoyer au client
        $en_attente = Contenu::where('statut', 'En attente')->count();
        $valides = Schema::hasTable('decisions_moderation')
            ? DecisionModeration::where('id_moderateur', Auth::id())->where('statut_decision', 'Bon')->count()
            : Contenu::where('id_moderateur', Auth::id())->where('statut', 'Bon')->count();
        $rejetes = Schema::hasTable('decisions_moderation')
            ? DecisionModeration::where('id_moderateur', Auth::id())->where('statut_decision', 'Médiocre')->count()
            : Contenu::where('id_moderateur', Auth::id())->where('statut', 'Médiocre')->count();

        $response = [
            'success' => true,
            'message' => "Contenu mis à jour en '{$statut}'." . (! $authorEmailSent ? ' Notification créée, mais le courriel de l’auteur n’a pas pu être remis.' : ''),
            'stats' => [
                'en_attente' => $en_attente,
                'valides' => $valides,
                'rejetes' => $rejetes,
            ]
        ];

        if (! $request->expectsJson()) {
            return redirect()->route('moderateur.dashboard')->with('success', $response['message']);
        }

        return response()->json($response);
    }
}
