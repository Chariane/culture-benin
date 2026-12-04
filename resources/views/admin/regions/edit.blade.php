@extends('admin.layout')

@section('Content')
@include('admin.regions._form', ['isEditing' => true])
@endsection
