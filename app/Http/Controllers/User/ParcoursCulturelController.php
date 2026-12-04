<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\ParcoursCulturel;
use App\Models\Region;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class ParcoursCulturelController extends Controller
{
    public function index(Request $request)
    {
        if (!Schema::hasTable('parcours_culturels') || !Schema::hasTable('etapes_parcours')) {
            return view('user.parcours.index', [
                'parcours' => collect(),
                'regions' => collect(),
                'schemaReady' => false,
            ]);
        }

        $regions = Region::whereHas('parcoursCulturels', fn ($query) => $query->where('statut', 'publie'))
            ->orderBy('nom_region')->get();

        $parcours = ParcoursCulturel::query()
            ->where('statut', 'publie')
            ->when($request->filled('region'), fn ($query) => $query->where('id_region', $request->integer('region')))
            ->with(['region', 'etapes'])
            ->withCount('etapes')
            ->orderByDesc('date_publication')
            ->paginate(9)
            ->withQueryString();

        return view('user.parcours.index', [
            'parcours' => $parcours,
            'regions' => $regions,
            'schemaReady' => true,
        ]);
    }

    public function show(string $parcour)
    {
        abort_unless(Schema::hasTable('parcours_culturels') && Schema::hasTable('etapes_parcours'), 404);

        $parcour = ParcoursCulturel::where('slug', $parcour)->firstOrFail();
        abort_unless($parcour->statut === 'publie', 404);

        $parcour->load([
            'region',
            'etapes.contenu' => fn ($query) => $query->where('statut', 'Bon')->with(['type', 'medias']),
        ]);

        return view('user.parcours.show', compact('parcour'));
    }
}
