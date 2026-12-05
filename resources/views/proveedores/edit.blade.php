@extends('layouts.app')
@section('title', 'Editar proveedor')
@section('header', 'Editar proveedor')
@section('subtitle', $proveedor->razon_social)

@section('content')
<form method="POST" action="{{ route('proveedores.update', $proveedor->id) }}">
    @csrf @method('PUT')
    @include('proveedores._form')
</form>
@endsection
