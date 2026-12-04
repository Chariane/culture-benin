@extends('admin.layout')

@section('Content')
@include('admin.regions._form', ['isEditing' => false])
@endsection
