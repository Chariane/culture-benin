@extends('admin.layout')

@section('Content')
<main class="app-main"><div class="app-content"><div class="container-fluid">
    <div class="card"><div class="card-header"><h3 class="card-title">Modifier le proverbe</h3></div>
        @include('admin.proverbes._form', ['action' => route('admin.proverbes.update', $proverbe), 'method' => 'PUT'])
    </div>
</div></div></main>
@endsection
