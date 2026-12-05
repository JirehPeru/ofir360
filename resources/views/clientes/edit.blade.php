@extends('layouts.app')
@section('title', 'Editar cliente')
@section('header', 'Editar cliente')
@section('subtitle', $cliente->nombre_completo)

@section('content')
<form method="POST" action="{{ route('clientes.update', $cliente->id) }}">
    @csrf @method('PUT')
    @include('clientes._form')
</form>
@endsection
