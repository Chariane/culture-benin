<?php

namespace App\Http\Controllers\Admin;

use App\Models\Region;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Schema;


class RegionController extends Controller
{
    public function index()
    {
        $regions = Region::all();
        return view('admin.regions.index', compact('regions'));
    }

    public function create()
    {
        return view('admin.regions.create', ['schemaReady' => $this->editorialFieldsInstalled()]);
    }

    public function store(Request $request)
    {
        if (!$this->editorialFieldsInstalled()) {
            return redirect()->route('admin.regions.index')->with('error', 'Appliquez la migration des champs éditoriaux des territoires avant d’enregistrer une région.');
        }

        $validated = $request->validate([
            'nom_region' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'min:30', 'max:1200'],
            'population' => ['nullable', 'integer', 'min:0'],
            'annee_population' => ['nullable', 'integer', 'min:1900', 'max:' . (now()->year + 1)],
            'superficie' => ['nullable', 'numeric', 'min:0'],
            'source_donnees' => ['nullable', 'string', 'max:500'],
            'localisation' => ['nullable', 'string', 'max:255'],
            'chef_lieu' => ['nullable', 'string', 'max:160'],
            'presentation_culturelle' => ['nullable', 'string', 'max:10000'],
            'repere_geographique' => ['nullable', 'string', 'max:5000'],
            'latitude' => ['nullable', 'required_with:longitude', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'required_with:latitude', 'numeric', 'between:-180,180'],
            'image_couverture' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:5120'],
            'image_description' => ['nullable', 'string', 'max:255'],
            'image_credit' => ['nullable', 'string', 'max:180'],
            'image_source_url' => ['nullable', 'url', 'max:500'],
        ]);

        $validated['slug'] = Region::slugForName($validated['nom_region']);
        if ($request->hasFile('image_couverture')) {
            $validated['image_couverture'] = $request->file('image_couverture')->store('regions', 'public');
        } else {
            unset($validated['image_couverture']);
        }
        Region::create($validated);

        return redirect()->route('admin.regions.index')->with('success','Région créée.');
    }

    public function show(Region $region)
    {
        $region->load('langues')->loadCount(['contenus' => fn ($query) => $query->where('statut', 'Bon')]);

        $parcours = collect();
        if (Schema::hasTable('parcours_culturels') && Schema::hasTable('etapes_parcours')) {
            $parcours = $region->parcoursCulturels()->withCount('etapes')->orderByDesc('date_publication')->get();
        }

        return view('admin.regions.show', compact('region', 'parcours'));
    }

    public function edit(Region $region)
    {
        return view('admin.regions.edit', ['region' => $region, 'schemaReady' => $this->editorialFieldsInstalled()]);
    }

    public function update(Request $request, Region $region)
    {
        if (!$this->editorialFieldsInstalled()) {
            return redirect()->route('admin.regions.index')->with('error', 'Appliquez la migration des champs éditoriaux des territoires avant de modifier une région.');
        }

        $validated = $request->validate([
            'nom_region' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'min:30', 'max:1200'],
            'population' => ['nullable', 'integer', 'min:0'],
            'annee_population' => ['nullable', 'integer', 'min:1900', 'max:' . (now()->year + 1)],
            'superficie' => ['nullable', 'numeric', 'min:0'],
            'source_donnees' => ['nullable', 'string', 'max:500'],
            'localisation' => ['nullable', 'string', 'max:255'],
            'chef_lieu' => ['nullable', 'string', 'max:160'],
            'presentation_culturelle' => ['nullable', 'string', 'max:10000'],
            'repere_geographique' => ['nullable', 'string', 'max:5000'],
            'latitude' => ['nullable', 'required_with:longitude', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'required_with:latitude', 'numeric', 'between:-180,180'],
            'image_couverture' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:5120'],
            'image_description' => ['nullable', 'string', 'max:255'],
            'image_credit' => ['nullable', 'string', 'max:180'],
            'image_source_url' => ['nullable', 'url', 'max:500'],
            'supprimer_image' => ['nullable', 'boolean'],
        ]);

        $validated['slug'] = Region::slugForName($validated['nom_region'], $region->id_region);
        $oldImage = $region->image_couverture;
        unset($validated['supprimer_image']);

        if ($request->hasFile('image_couverture')) {
            $validated['image_couverture'] = $request->file('image_couverture')->store('regions', 'public');
        } elseif ($request->boolean('supprimer_image')) {
            $validated['image_couverture'] = null;
            $validated['image_description'] = null;
            $validated['image_credit'] = null;
            $validated['image_source_url'] = null;
        } else {
            unset($validated['image_couverture']);
        }

        $region->update($validated);

        if ($oldImage && $oldImage !== $region->image_couverture) {
            Storage::disk('public')->delete($oldImage);
        }

        return redirect()->route('admin.regions.index')->with('success','Région mise à jour.');
    }

    public function destroy(Region $region)
    {
        try {
            $region->delete();
            if ($region->image_couverture) {
                Storage::disk('public')->delete($region->image_couverture);
            }

            return redirect()
                ->route('admin.regions.index')
                ->with('success', 'Territoire supprimé avec succès.');
        }
        catch (\Illuminate\Database\QueryException $e) {

            if ($e->getCode() == "23503") { 
                return redirect()
                    ->route('admin.regions.index')
                    ->with('error', 'Impossible de supprimer ce territoire car des contenus ou des parcours y sont encore rattachés.');
            }

            return redirect()
                ->route('admin.regions.index')
                ->with('error', 'Erreur inconnue lors de la suppression.');
        }
    }

    public function data()
    {
        return DataTables::of(Region::query())
            ->addColumn('couverture', function ($region) {
                return $region->image_couverture
                    ? '<img src="' . e($region->image_couverture_url) . '" alt="" width="54" height="40" style="object-fit:cover;border-radius:8px">'
                    : '<span class="text-muted">—</span>';
            })
            ->editColumn('description', fn ($region) => Str::limit(strip_tags($region->description ?? ''), 90))
            ->addColumn('actions', function ($r) {
                return view('admin.regions.actions', compact('r'))->render();
            })
            ->rawColumns(['couverture', 'actions'])
            ->make(true);
    }

    private function editorialFieldsInstalled(): bool
    {
        return Schema::hasColumn('regions', 'image_couverture')
            && Schema::hasColumn('regions', 'image_description')
            && Schema::hasColumn('regions', 'image_credit')
            && Schema::hasColumn('regions', 'image_source_url')
            && Schema::hasColumn('regions', 'chef_lieu')
            && Schema::hasColumn('regions', 'source_donnees');
    }

}
