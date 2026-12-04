<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Contenu;
use App\Models\ParcoursCulturel;
use App\Models\Region;
use App\Services\EditorialReviewMessenger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Schema;

class ParcoursCulturelController extends Controller
{
    public function index()
    {
        $routePrefix = $this->routePrefix();
        if (!$this->schemaReady()) {
            return view('staff.parcours.index', [
                'parcours' => collect(),
                'routePrefix' => $routePrefix,
                'schemaReady' => false,
            ]);
        }

        $parcours = ParcoursCulturel::with(['region', 'createur'])->withCount('etapes')->orderByDesc('updated_at')->paginate(20);

        return view('staff.parcours.index', compact('parcours', 'routePrefix') + ['schemaReady' => true]);
    }

    public function create()
    {
        abort_unless($this->schemaReady(), 503, 'La migration des parcours culturels doit être appliquée avant leur création.');

        $parcour = new ParcoursCulturel(['duree_minutes' => 480]);
        $regions = Region::orderBy('nom_region')->get();
        $contenus = Contenu::where('statut', 'Bon')->orderBy('titre')->get(['id_contenu', 'id_region', 'titre']);
        $routePrefix = $this->routePrefix();
        $isEditing = false;

        return view('staff.parcours.form', compact('parcour', 'regions', 'contenus', 'routePrefix', 'isEditing'));
    }

    public function store(Request $request)
    {
        abort_unless($this->schemaReady(), 503, 'La migration des parcours culturels doit être appliquée avant leur création.');

        $validated = $this->validateParcours($request);
        $this->ensureLinkedContentsBelongToRegion($validated);

        DB::transaction(function () use ($validated, $request) {
            $parcour = ParcoursCulturel::create([
                ...$validated['parcours'],
                'id_createur' => $request->user()->id_utilisateur,
                'slug' => ParcoursCulturel::slugForTitle($validated['parcours']['titre']),
                'date_publication' => $validated['parcours']['statut'] === 'publie' ? now() : null,
            ]);
            $this->storeEtapes($parcour, $validated['etapes']);
        });

        return redirect()->route($this->routePrefix() . '.parcours.index')->with('success', 'Le parcours culturel a été enregistré.');
    }

    public function edit(ParcoursCulturel $parcour)
    {
        $parcour->load('etapes');
        $regions = Region::orderBy('nom_region')->get();
        $contenus = Contenu::where('statut', 'Bon')->orderBy('titre')->get(['id_contenu', 'id_region', 'titre']);
        $routePrefix = $this->routePrefix();
        $isEditing = true;

        return view('staff.parcours.form', compact('parcour', 'regions', 'contenus', 'routePrefix', 'isEditing'));
    }

    public function update(Request $request, ParcoursCulturel $parcour, EditorialReviewMessenger $messenger)
    {
        $validated = $this->validateParcours($request);
        $this->ensureLinkedContentsBelongToRegion($validated);
        $ancienStatut = $parcour->statut;

        DB::transaction(function () use ($validated, $parcour) {
            $wasPublished = $parcour->statut === 'publie';
            $parcour->fill($validated['parcours']);
            if (!$wasPublished && $parcour->statut === 'publie') {
                $parcour->date_publication = now();
            } elseif ($parcour->statut !== 'publie') {
                $parcour->date_publication = null;
            }
            if ($parcour->isDirty('titre')) {
                $parcour->slug = ParcoursCulturel::slugForTitle($parcour->titre, $parcour->id_parcours);
            }
            $parcour->save();
            $parcour->etapes()->delete();
            $this->storeEtapes($parcour, $validated['etapes']);
        });

        $authorEmailSent = true;
        if ($parcour->id_createur && $ancienStatut !== $parcour->statut && in_array($parcour->statut, ['publie', 'rejete'], true)) {
            $authorEmailSent = $messenger->notifyItineraryDecision($parcour->fresh());
        }

        return redirect()->route($this->routePrefix() . '.parcours.index')->with($authorEmailSent ? 'success' : 'warning', $authorEmailSent
            ? 'Le parcours culturel a été mis à jour.'
            : 'Le parcours a été mis à jour et la notification créée, mais le courriel de l’auteur n’a pas pu être remis.');
    }

    public function destroy(ParcoursCulturel $parcour)
    {
        $parcour->delete();

        return redirect()->route($this->routePrefix() . '.parcours.index')->with('success', 'Le parcours culturel a été supprimé.');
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
            'statut' => ['required', Rule::in(['brouillon', 'publie', 'rejete'])],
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
            'etapes.*.id_contenu' => ['nullable', 'integer', 'exists:contenus,id_contenu'],
        ], [
            'description.min' => 'Présentez le parcours en au moins 40 caractères.',
            'etapes.min' => 'Ajoutez au moins une étape au parcours.',
            'etapes.*.description.min' => 'Décrivez chaque étape en au moins 20 caractères.',
        ]);

        $validated['parcours'] = collect($validated)->except('etapes')->all();

        return $validated;
    }

    private function ensureLinkedContentsBelongToRegion(array $validated): void
    {
        foreach ($validated['etapes'] as $index => $etape) {
            if (empty($etape['id_contenu'])) {
                continue;
            }

            $matches = Contenu::where('id_contenu', $etape['id_contenu'])
                ->where('id_region', $validated['parcours']['id_region'])
                ->where('statut', 'Bon')->exists();

            if (!$matches) {
                throw ValidationException::withMessages([
                    "etapes.$index.id_contenu" => 'Choisissez un contenu publié dans le même territoire que le parcours.',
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

    private function routePrefix(): string
    {
        return request()->routeIs('moderateur.*') ? 'moderateur' : 'admin';
    }

    private function schemaReady(): bool
    {
        return Schema::hasTable('parcours_culturels') && Schema::hasTable('etapes_parcours');
    }
}
