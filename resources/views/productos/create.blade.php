@extends('layouts.app')
@section('title', 'Nuevo producto')
@section('header', 'Nuevo producto')
@section('subtitle', 'Agrega un artículo a tu catálogo')

@section('content')
<form method="POST" action="{{ route('productos.store') }}" enctype="multipart/form-data">
    @csrf
    @include('productos._form')
</form>
@endsection
