<?php

namespace App\Http\Controllers\Auteur;

use App\Http\Controllers\Controller;
use App\Models\Contenu;
use App\Models\Langue;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;

class MediaController extends Controller
{
    private const FILE_RULE = 'mimes:jpg,jpeg,png,gif,webp,avif,svg,mp4,mov,avi,mkv,webm,mp3,wav,ogg,m4a,aac,pdf,doc,docx,txt|max:51200';

    public function index(Request $request)
    {
        $query = Media::with(['contenu', 'langue'])
            ->whereHas('contenu', fn ($q) => $q->where('id_auteur', Auth::id()));

        if ($request->ajax()) {
            return DataTables::eloquent($query)
                ->addColumn('chemin', function (Media $media) {
                    if (! $media->chemin) return '—';
                    $icon = match ($media->category) {
                        'image' => 'bi-file-earmark-image',
                        'video' => 'bi-file-earmark-play',
                        'audio' => 'bi-file-earmark-music',
                        'document' => 'bi-file-earmark-pdf',
                        default => 'bi-file-earmark',
                    };
                    return '<a href="' . e($media->url) . '" target="_blank" rel="noopener" class="author-file-link"><i class="bi ' . $icon . '" aria-hidden="true"></i><span>' . e(basename($media->chemin)) . '</span></a>';
                })
                ->addColumn('type_media', fn (Media $media) => $media->type_label)
                ->addColumn('contenu', fn (Media $media) => $media->contenu?->titre ?? '—')
                ->addColumn('langue', fn (Media $media) => $media->langue?->nom_langue ?? '—')
                ->addColumn('actions', fn (Media $media) => view('auteur.medias.actions', ['row' => $media])->render())
                ->rawColumns(['chemin', 'actions'])
                ->toJson();
        }

        return view('auteur.medias.index');
    }

    public function create()
    {
        return view('auteur.medias.create', [
            'langues' => Langue::orderBy('nom_langue')->get(),
            'contenus' => Contenu::where('id_auteur', Auth::id())->orderByDesc('date_creation')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'chemin' => ['required', 'file', self::FILE_RULE],
            'id_contenu' => 'required|integer|exists:contenus,id_contenu',
            'id_langue' => 'nullable|integer|exists:langues,id_langue',
            'description' => 'nullable|string|max:1000',
        ]);
        $contenu = Contenu::where('id_contenu', $validated['id_contenu'])
            ->where('id_auteur', Auth::id())->firstOrFail();
        $file = $request->file('chemin');

        Media::create([
            'chemin' => $file->store('uploads', 'public'),
            'format' => strtolower($file->extension()),
            'id_contenu' => $contenu->id_contenu,
            'id_langue' => $validated['id_langue'] ?? $contenu->id_langue ?? Langue::query()->value('id_langue'),
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()->route('auteur.medias.index')->with('success', 'Média ajouté à la médiathèque.');
    }

    public function show(Media $media)
    {
        $media = $this->ownedMedia($media);
        $media->load(['contenu', 'langue']);
        return view('auteur.medias.show', compact('media'));
    }

    public function edit(Media $media)
    {
        $media = $this->ownedMedia($media);
        return view('auteur.medias.edit', [
            'media' => $media,
            'contenus' => Contenu::where('id_auteur', Auth::id())->orderByDesc('date_creation')->get(),
            'langues' => Langue::orderBy('nom_langue')->get(),
        ]);
    }

    public function update(Request $request, Media $media)
    {
        $media = $this->ownedMedia($media);
        $validated = $request->validate([
            'chemin' => ['nullable', 'file', self::FILE_RULE],
            'id_contenu' => 'required|integer|exists:contenus,id_contenu',
            'id_langue' => 'nullable|integer|exists:langues,id_langue',
            'description' => 'nullable|string|max:1000',
        ]);
        $contenu = Contenu::where('id_contenu', $validated['id_contenu'])
            ->where('id_auteur', Auth::id())->firstOrFail();

        if ($request->hasFile('chemin')) {
            Storage::disk('public')->delete($media->chemin);
            $file = $request->file('chemin');
            $media->chemin = $file->store('uploads', 'public');
            $media->format = strtolower($file->extension());
        }
        $media->id_contenu = $contenu->id_contenu;
        $media->id_langue = $validated['id_langue'] ?? $contenu->id_langue ?? Langue::query()->value('id_langue');
        $media->description = $validated['description'] ?? null;
        $media->save();

        return redirect()->route('auteur.medias.index')->with('success', 'Média mis à jour.');
    }

    public function destroy(Media $media)
    {
        $media = $this->ownedMedia($media);
        Storage::disk('public')->delete($media->chemin);
        $media->delete();
        return response()->json(['success' => true, 'message' => 'Média supprimé']);
    }

    private function ownedMedia(Media $media): Media
    {
        abort_unless($media->contenu && (int) $media->contenu->id_auteur === (int) Auth::id(), 404);
        return $media;
    }
}
