@extends('admin.layout')

@section('Content')
<main class="app-main"><div class="app-content"><div class="container-fluid">
    <div class="card"><div class="card-header"><h3 class="card-title">Ajouter un proverbe</h3></div>
        @include('admin.proverbes._form', ['action' => route('admin.proverbes.store'), 'method' => 'POST'])
    </div>
</div></div></main>
@endsection
