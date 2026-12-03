<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contenu;
use App\Models\Langue;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;

class MediaController extends Controller
{
    private const FILE_RULE = 'mimes:jpg,jpeg,png,gif,webp,avif,svg,mp4,mov,avi,mkv,webm,mp3,wav,ogg,m4a,aac,pdf,doc,docx,txt|max:51200';

    public function index()
    {
        return view('admin.medias.index');
    }

    public function create()
    {
        return view('admin.medias.create', [
            'contenus' => Contenu::orderByDesc('date_creation')->get(),
            'langues' => Langue::orderBy('nom_langue')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'chemin' => ['required', 'file', self::FILE_RULE],
            'id_contenu' => 'required|exists:contenus,id_contenu',
            'id_langue' => 'nullable|exists:langues,id_langue',
            'description' => 'nullable|string|max:1000',
        ]);

        $file = $request->file('chemin');
        Media::create([
            'chemin' => $file->store('uploads', 'public'),
            'format' => strtolower($file->extension()),
            'id_contenu' => $validated['id_contenu'],
            'id_langue' => $validated['id_langue'] ?? null,
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()->route('admin.medias.index')->with('success', 'Média ajouté à la médiathèque.');
    }

    public function show(Media $media)
    {
        $media->load(['contenu', 'langue']);
        return view('admin.medias.show', compact('media'));
    }

    public function edit(Media $media)
    {
        return view('admin.medias.edit', [
            'media' => $media,
            'contenus' => Contenu::orderByDesc('date_creation')->get(),
            'langues' => Langue::orderBy('nom_langue')->get(),
        ]);
    }

    public function update(Request $request, Media $media)
    {
        $validated = $request->validate([
            'chemin' => ['nullable', 'file', self::FILE_RULE],
            'id_contenu' => 'required|exists:contenus,id_contenu',
            'id_langue' => 'nullable|exists:langues,id_langue',
            'description' => 'nullable|string|max:1000',
        ]);

        if ($request->hasFile('chemin')) {
            Storage::disk('public')->delete($media->chemin);
            $file = $request->file('chemin');
            $media->chemin = $file->store('uploads', 'public');
            $media->format = strtolower($file->extension());
        }

        $media->id_contenu = $validated['id_contenu'];
        $media->id_langue = $validated['id_langue'] ?? null;
        $media->description = $validated['description'] ?? null;
        $media->save();

        return redirect()->route('admin.medias.index')->with('success', 'Média mis à jour.');
    }

    public function destroy(Media $media)
    {
        Storage::disk('public')->delete($media->chemin);
        $media->delete();
        return redirect()->route('admin.medias.index')->with('success', 'Média supprimé.');
    }

    public function data(Request $request)
    {
        if (! $request->ajax()) {
            abort(404);
        }

        return DataTables::eloquent(Media::with(['contenu', 'langue'])->select('medias.*'))
            ->addColumn('type', fn (Media $media) => $media->type_label)
            ->addColumn('actions', fn (Media $media) => view('admin.medias.actions', compact('media'))->render())
            ->rawColumns(['actions'])
            ->toJson();
    }
}
