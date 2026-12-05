@extends('layouts.app')
@section('title', 'Editar producto')
@section('header', 'Editar producto')
@section('subtitle', $producto->nombre)

@section('content')
<form method="POST" action="{{ route('productos.update', $producto->id) }}" enctype="multipart/form-data">
    @csrf @method('PUT')
    @include('productos._form')
</form>
@endsection
