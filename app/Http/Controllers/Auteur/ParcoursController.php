<?php

namespace App\Http\Controllers\Auteur;

use App\Http\Controllers\Controller;
use App\Models\Contenu;
use App\Models\ParcoursCulturel;
use App\Models\Region;
use App\Services\EditorialReviewMessenger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ParcoursController extends Controller
{
    public function index(Request $request)
    {
        abort_unless($this->schemaReady(), 503, 'La migration des parcours culturels doit être appliquée.');

        $parcours = ParcoursCulturel::where('id_createur', $request->user()->id_utilisateur)
            ->with('region')
            ->withCount('etapes')
            ->orderByDesc('updated_at')
            ->paginate(12);

        return view('auteur.parcours.index', compact('parcours'));
    }

    public function create()
    {
        abort_unless($this->schemaReady(), 503, 'La migration des parcours culturels doit être appliquée.');

        $parcour = new ParcoursCulturel(['duree_minutes' => 480]);
        $parcour->setRelation('etapes', collect());
        $regions = Region::orderBy('nom_region')->get();
        $contenus = $this->authorContents(auth()->id());
        $isEditing = false;

        return view('auteur.parcours.form', compact('parcour', 'regions', 'contenus', 'isEditing'));
    }

    public function store(Request $request, EditorialReviewMessenger $messenger)
    {
        abort_unless($this->schemaReady(), 503, 'La migration des parcours culturels doit être appliquée.');
        $validated = $this->validateParcours($request);
        $this->ensureLinkedContentsBelongToAuthorAndRegion($validated, $request->user()->id_utilisateur);

        $parcour = DB::transaction(function () use ($validated, $request) {
            $parcour = ParcoursCulturel::create([
                ...$validated['parcours'],
                'id_createur' => $request->user()->id_utilisateur,
                'slug' => ParcoursCulturel::slugForTitle($validated['parcours']['titre']),
                'statut' => 'brouillon',
                'date_publication' => null,
            ]);
            $this->storeEtapes($parcour, $validated['etapes']);

            return $parcour;
        });

        $emailsSent = $messenger->notifyReviewersAboutItinerary($parcour);

        return redirect()->route('auteur.parcours.index')->with($emailsSent ? 'success' : 'warning', $emailsSent
            ? 'Votre parcours a été transmis à l’équipe, qui a été avertie par notification et par courriel.'
            : 'Votre parcours est transmis et visible dans les notifications de l’équipe, mais au moins un courriel n’a pas pu être remis.');
    }

    public function edit(string $parcour)
    {
        $parcour = $this->ownedParcours($parcour);
        $parcour->load('etapes');
        $regions = Region::orderBy('nom_region')->get();
        $contenus = $this->authorContents(auth()->id());
        $isEditing = true;

        return view('auteur.parcours.form', compact('parcour', 'regions', 'contenus', 'isEditing'));
    }

    public function update(Request $request, string $parcour, EditorialReviewMessenger $messenger)
    {
        $parcour = $this->ownedParcours($parcour);
        $validated = $this->validateParcours($request);
        $this->ensureLinkedContentsBelongToAuthorAndRegion($validated, $request->user()->id_utilisateur);

        DB::transaction(function () use ($validated, $parcour) {
            $parcour->fill($validated['parcours']);
            if ($parcour->isDirty('titre')) {
                $parcour->slug = ParcoursCulturel::slugForTitle($parcour->titre, $parcour->id_parcours);
            }
            // Toute modification repasse par la revue avant de redevenir publique.
            $parcour->statut = 'brouillon';
            $parcour->date_publication = null;
            $parcour->save();
            $parcour->etapes()->delete();
            $this->storeEtapes($parcour, $validated['etapes']);
        });

        $emailsSent = $messenger->notifyReviewersAboutItinerary($parcour->fresh());

        return redirect()->route('auteur.parcours.index')->with($emailsSent ? 'success' : 'warning', $emailsSent
            ? 'Votre parcours modifié a été soumis à une nouvelle validation. L’équipe a été avertie par notification et par courriel.'
            : 'Votre parcours modifié est en attente de validation et visible dans les notifications de l’équipe, mais au moins un courriel n’a pas pu être remis.');
    }

    public function destroy(string $parcour)
    {
        $this->ownedParcours($parcour)->delete();

        return redirect()->route('auteur.parcours.index')->with('success', 'Votre parcours a été supprimé.');
    }

    private function ownedParcours(string $slug): ParcoursCulturel
    {
        return ParcoursCulturel::where('id_createur', auth()->user()->id_utilisateur)
            ->where('slug', $slug)
            ->firstOrFail();
    }

    private function authorContents(int $authorId)
    {
        return Contenu::where('id_auteur', $authorId)
            ->where('statut', 'Bon')
            ->orderBy('titre')
            ->get(['id_contenu', 'id_region', 'titre']);
    }

    private function validateParcours(Request $request): array
    {
        $validated = $request->validate([
            'id_region' => ['required', 'integer', 'exists:regions,id_region'],
            'titre' => ['required', 'string', 'max:180'],
            'accroche' => ['nullable', 'string', 'max:280'],
            'description' => ['required', 'string', 'min:40', 'max:5000'],
            'duree_minutes' => ['required', 'integer', 'min:30', 'max:1440'],
            'point_depart' => ['nullable', 'string', 'max:180'],
            'conseils_pratiques' => ['nullable', 'string', 'max:5000'],
            'etapes' => ['required', 'array', 'min:1', 'max:30'],
            'etapes.*.categorie' => ['required', Rule::in(['visite', 'rencontre', 'activite', 'repas', 'pause'])],
            'etapes.*.titre' => ['required', 'string', 'max:180'],
            'etapes.*.lieu' => ['required', 'string', 'max:180'],
            'etapes.*.heure_debut' => ['nullable', 'date_format:H:i'],
            'etapes.*.duree_minutes' => ['required', 'integer', 'min:10', 'max:720'],
            'etapes.*.adresse' => ['nullable', 'string', 'max:255'],
            'etapes.*.description' => ['required', 'string', 'min:20', 'max:3000'],
            'etapes.*.latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'etapes.*.longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'etapes.*.url_carte' => ['nullable', 'url', 'max:2000'],
            'etapes.*.id_contenu' => ['nullable', 'integer', Rule::exists('contenus', 'id_contenu')->where('id_auteur', $request->user()->id_utilisateur)],
        ], [
            'description.min' => 'Présentez le parcours en au moins 40 caractères.',
            'etapes.min' => 'Ajoutez au moins une étape au parcours.',
            'etapes.*.description.min' => 'Décrivez chaque étape en au moins 20 caractères.',
        ]);

        $validated['parcours'] = collect($validated)->except('etapes')->all();

        return $validated;
    }

    private function ensureLinkedContentsBelongToAuthorAndRegion(array $validated, int $authorId): void
    {
        foreach ($validated['etapes'] as $index => $etape) {
            if (empty($etape['id_contenu'])) {
                continue;
            }

            $matches = Contenu::where('id_contenu', $etape['id_contenu'])
                ->where('id_auteur', $authorId)
                ->where('id_region', $validated['parcours']['id_region'])
                ->where('statut', 'Bon')
                ->exists();

            if (!$matches) {
                throw ValidationException::withMessages([
                    "etapes.$index.id_contenu" => 'Associez uniquement un de vos contenus publiés dans le territoire choisi.',
                ]);
            }
        }
    }

    private function storeEtapes(ParcoursCulturel $parcour, array $etapes): void
    {
        foreach (array_values($etapes) as $index => $etape) {
            $parcour->etapes()->create([...$etape, 'ordre' => $index + 1]);
        }
    }

    private function schemaReady(): bool
    {
        return Schema::hasTable('parcours_culturels') && Schema::hasTable('etapes_parcours');
    }
}
