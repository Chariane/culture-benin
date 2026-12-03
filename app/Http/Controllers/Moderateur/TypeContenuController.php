<?php

namespace App\Http\Controllers\Moderateur;

use App\Http\Controllers\Controller;
use App\Models\TypeContenu;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class TypeContenuController extends Controller
{
    public function index()
    {
        return view('moderateur.type_contenus.index');
    }

    public function data()
    {
        return DataTables::of(TypeContenu::query())
            ->addColumn('actions', fn (TypeContenu $type) => view('moderateur.type_contenus.actions', ['type' => $type])->render())
            ->rawColumns(['actions'])
            ->make(true);
    }

    public function create()
    {
        return view('moderateur.type_contenus.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate(['nom_contenu' => ['required', 'string', 'max:255']]);
        TypeContenu::create($validated);

        return redirect()->route('moderateur.type_contenus.index')->with('success', 'Type de contenu créé.');
    }

    public function show(TypeContenu $typeContenu)
    {
        return view('moderateur.type_contenus.show', compact('typeContenu'));
    }

    public function edit(TypeContenu $typeContenu)
    {
        return view('moderateur.type_contenus.edit', compact('typeContenu'));
    }

    public function update(Request $request, TypeContenu $typeContenu)
    {
        $validated = $request->validate(['nom_contenu' => ['required', 'string', 'max:255']]);
        $typeContenu->update($validated);

        return redirect()->route('moderateur.type_contenus.index')->with('success', 'Type de contenu mis à jour.');
    }

    public function destroy(TypeContenu $typeContenu)
    {
        try {
            $typeContenu->delete();
            return redirect()->route('moderateur.type_contenus.index')->with('success', 'Type de contenu supprimé.');
        } catch (QueryException $exception) {
            if ($exception->getCode() === '23503') {
                return redirect()->route('moderateur.type_contenus.index')->with('error', 'Ce type est encore utilisé par des contenus et ne peut pas être supprimé.');
            }

            throw $exception;
        }
    }
}
