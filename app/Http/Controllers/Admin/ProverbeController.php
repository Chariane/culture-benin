<?php

namespace App\Http\Controllers\Admin;

use App\Models\Langue;
use App\Models\Proverbe;
use App\Models\Region;
use Illuminate\Http\Request;

class ProverbeController extends Controller
{
    public function index()
    {
        $proverbes = Proverbe::with(['langue', 'region'])->orderBy('ordre')->paginate(20);

        return view('admin.proverbes.index', compact('proverbes'));
    }

    public function create()
    {
        return view('admin.proverbes.create', [
            'langues' => Langue::orderBy('nom_langue')->get(),
            'regions' => Region::orderBy('nom_region')->get(),
        ]);
    }

    public function store(Request $request)
    {
        Proverbe::create($this->validatedData($request));

        return redirect()->route('admin.proverbes.index')->with('success', 'Proverbe créé.');
    }

    public function edit(Proverbe $proverbe)
    {
        return view('admin.proverbes.edit', [
            'proverbe' => $proverbe,
            'langues' => Langue::orderBy('nom_langue')->get(),
            'regions' => Region::orderBy('nom_region')->get(),
        ]);
    }

    public function update(Request $request, Proverbe $proverbe)
    {
        $proverbe->update($this->validatedData($request));

        return redirect()->route('admin.proverbes.index')->with('success', 'Proverbe mis à jour.');
    }

    public function destroy(Proverbe $proverbe)
    {
        $proverbe->delete();

        return redirect()->route('admin.proverbes.index')->with('success', 'Proverbe supprimé.');
    }

    private function validatedData(Request $request): array
    {
        $validated = $request->validate([
            'id_langue' => 'required|exists:langues,id_langue',
            'id_region' => 'nullable|exists:regions,id_region',
            'texte' => 'required|string|max:2000',
            'traduction' => 'required|string|max:2000',
            'explication' => 'nullable|string|max:2000',
            'publie' => 'required|boolean',
            'ordre' => 'required|integer|min:0|max:9999',
        ]);

        $validated['publie'] = (bool) $validated['publie'];

        return $validated;
    }
}
