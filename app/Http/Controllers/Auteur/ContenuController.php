<?php

namespace App\Http\Controllers\Auteur;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Contenu;
use App\Models\TypeContenu;
use App\Models\Region;
use App\Models\Langue;
use App\Services\EditorialReviewMessenger;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Yajra\DataTables\Facades\DataTables;
use Carbon\Carbon;

class ContenuController extends Controller
{
    public function index()
    {
        return view('auteur.contenus.index');
    }

    public function datatable()
    {
        $query = Contenu::where('id_auteur', Auth::id())
            ->with([
                'type', 'region', 'langue',
                'parent' => fn ($parentQuery) => $parentQuery->where('id_auteur', Auth::id()),
            ]);

        return DataTables::of($query)
            ->editColumn('texte', fn ($contenu) =>
                \Illuminate\Support\Str::limit(strip_tags($contenu->texte), 120)
            )
            ->addColumn('origine', fn ($contenu) => $contenu->parent->titre ?? '—')
            ->addColumn('region', fn ($contenu) => $contenu->region->nom_region ?? '—')
            ->addColumn('langue', fn ($contenu) => $contenu->langue->nom_langue ?? '—')
            ->addColumn('premium', fn ($contenu) => $contenu->premium
                ? '<span class="author-status author-status--pending">Premium</span>'
                : '<span class="author-status author-status--published">Libre</span>'
            )
            ->addColumn('prix', fn ($contenu) => $contenu->premium ? ($contenu->prix . " F") : '—')
            ->addColumn('statut', function ($contenu) {
                [$class, $label] = match ($contenu->statut) {
                    'Bon' => ['published', 'Publié'],
                    'Médiocre' => ['revision', 'À reprendre'],
                    default => ['pending', 'En relecture'],
                };

                return '<span class="author-status author-status--' . $class . '">' . e($label) . '</span>';
            })
            ->addColumn('date_creation', fn ($contenu) => $contenu->date_creation)
            ->addColumn('actions', fn ($contenu) =>
                view('auteur.contenus.actions', compact('contenu'))->render()
            )
            ->rawColumns(['actions', 'statut', 'premium'])
            ->make(true);
    }

    public function create()
    {
        return view('auteur.contenus.create', [
            'regions' => Region::all(),
            'langues' => Langue::all(),
            'types' => TypeContenu::all(),
            'contenusOrigine' => Contenu::where('id_auteur', Auth::id())->orderBy('titre')->get(),
        ]);
    }

    public function store(Request $request, EditorialReviewMessenger $messenger)
    {
        $request->validate([
            'titre' => 'required|max:255',
            'texte' => 'required',
            'id_type_contenu' => 'nullable|exists:type_contenus,id_type_contenu',
            'id_region' => 'nullable|exists:regions,id_region',
            'id_langue' => 'nullable|exists:langues,id_langue',
            'parent_id' => ['nullable', 'integer', Rule::exists('contenus', 'id_contenu')->where(fn ($query) => $query->where('id_auteur', Auth::id()))],
            'premium' => 'required|boolean',
            'prix' => 'exclude_unless:premium,1|required|numeric|min:50|max:1000000',
        ], [
            'prix.required' => 'Indiquez un prix pour un contenu premium.',
            'prix.numeric' => 'Le prix doit être un nombre en FCFA.',
            'prix.min' => 'Le prix minimum d’un contenu premium est de 50 FCFA.',
            'prix.max' => 'Le prix ne peut pas dépasser 1 000 000 FCFA.',
        ], [
            'prix' => 'prix indicatif',
        ]);

        $now = Carbon::now()->toDateString();

        $contenu = Contenu::create([
            'titre' => $request->titre,
            'slug' => Contenu::slugForTitle($request->titre),
            'texte' => $request->texte,
            'statut' => 'En attente',
            'id_type_contenu' => $request->id_type_contenu,
            'id_region' => $request->id_region,
            'id_langue' => $request->id_langue,
            'parent_id' => $request->parent_id,
            'premium' => $request->premium,
            'prix' => $request->premium ? $request->prix : null,
            'id_auteur' => Auth::id(),
            'id_moderateur' => null,
            'date_creation' => $now,
            'date_validation' => null,
        ]);

        $emailsSent = $messenger->notifyReviewersAboutContent($contenu);

        return redirect()->route('auteur.contenus.index')
            ->with($emailsSent ? 'success' : 'warning', $emailsSent
                ? 'Votre contenu a été transmis. Les administrateurs et modérateurs ont été avertis par notification et par courriel.'
                : 'Votre contenu est transmis et visible dans les notifications de l’équipe, mais au moins un courriel n’a pas pu être remis.');
    }

    public function show(Contenu $contenu)
{
    $this->authorizeAuteur($contenu);

    $contenu->load(['type', 'region', 'langue', 'commentaires.utilisateur']);
    return view('auteur.contenus.show', compact('contenu'));
}

    public function edit(Contenu $contenu)
    {
        $this->authorizeAuteur($contenu);

        return view('auteur.contenus.edit', [
            'contenu' => $contenu,
            'regions' => Region::all(),
            'langues' => Langue::all(),
            'types' => TypeContenu::all(),
            'contenusOrigine' => Contenu::where('id_auteur', Auth::id())
                ->where('id_contenu', '!=', $contenu->id_contenu)
                ->orderBy('titre')->get(),
        ]);
    }

    public function update(Request $request, Contenu $contenu, EditorialReviewMessenger $messenger)
    {
        $this->authorizeAuteur($contenu);

        $request->validate([
            'titre' => 'required|max:255',
            'texte' => 'required',
            'id_type_contenu' => 'nullable|exists:type_contenus,id_type_contenu',
            'id_region' => 'nullable|exists:regions,id_region',
            'id_langue' => 'nullable|exists:langues,id_langue',
            'parent_id' => ['nullable', 'integer', Rule::exists('contenus', 'id_contenu')
                ->where(fn ($query) => $query->where('id_auteur', Auth::id())
                    ->where('id_contenu', '!=', $contenu->id_contenu))],
            'premium' => 'required|boolean',
            'prix' => 'exclude_unless:premium,1|required|numeric|min:50|max:1000000',
        ], [
            'prix.required' => 'Indiquez un prix pour un contenu premium.',
            'prix.numeric' => 'Le prix doit être un nombre en FCFA.',
            'prix.min' => 'Le prix minimum d’un contenu premium est de 50 FCFA.',
            'prix.max' => 'Le prix ne peut pas dépasser 1 000 000 FCFA.',
        ], [
            'prix' => 'prix indicatif',
        ]);

        $contenu->update([
            'titre' => $request->titre,
            'slug' => Contenu::slugForTitle($request->titre, $contenu->id_contenu),
            'texte' => $request->texte,
            'id_type_contenu' => $request->id_type_contenu,
            'id_region' => $request->id_region,
            'id_langue' => $request->id_langue,
            'parent_id' => $request->parent_id,
            'premium' => $request->premium,
            'prix' => $request->premium ? $request->prix : null,
            'statut' => 'En attente',
            'id_moderateur' => null,
            'date_validation' => null,
        ]);
        $emailsSent = $messenger->notifyReviewersAboutContent($contenu->fresh());

        return redirect()->route('auteur.contenus.index')
            ->with($emailsSent ? 'success' : 'warning', $emailsSent
                ? 'Les modifications ont été soumises à une nouvelle validation. L’équipe a été avertie par notification et par courriel.'
                : 'Les modifications sont en attente de validation et visibles dans les notifications de l’équipe, mais au moins un courriel n’a pas pu être remis.');
    }

    public function destroy(Contenu $contenu)
    {
        $this->authorizeAuteur($contenu);
        $contenu->delete();

        return redirect()->route('auteur.contenus.index')
            ->with('success', 'Contenu supprimé');
    }

    private function authorizeAuteur($contenu)
    {
        if ((int) $contenu->id_auteur !== (int) Auth::id()) {
            abort(404);
        }
    }
}
