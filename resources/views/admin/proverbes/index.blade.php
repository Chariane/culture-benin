@extends('admin.layout')

@section('Content')
<main class="app-main">
    <div class="app-content">
        <div class="container-fluid">
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Proverbes et oralité</h3>
                    <a href="{{ route('admin.proverbes.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Ajouter</a>
                </div>
                <div class="card-body table-responsive">
                    <table class="table table-striped align-middle">
                        <thead>
                            <tr><th>Langue</th><th>Proverbe</th><th>Traduction</th><th>État</th><th class="text-end">Actions</th></tr>
                        </thead>
                        <tbody>
                            @forelse($proverbes as $proverbe)
                                <tr>
                                    <td>{{ $proverbe->langue->nom_langue }}</td>
                                    <td>{{ $proverbe->texte }}</td>
                                    <td>{{ $proverbe->traduction }}</td>
                                    <td><span class="badge {{ $proverbe->publie ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $proverbe->publie ? 'Publié' : 'Brouillon' }}</span></td>
                                    <td class="text-end text-nowrap">
                                        <a href="{{ route('admin.proverbes.edit', $proverbe) }}" class="btn btn-sm btn-outline-primary">Modifier</a>
                                        <form action="{{ route('admin.proverbes.destroy', $proverbe) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer ce proverbe ?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Supprimer</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted py-4">Aucun proverbe enregistré.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                    {{ $proverbes->links() }}
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
