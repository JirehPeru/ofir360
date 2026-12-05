@extends('layouts.app')
@section('title', 'Nuevo proveedor')
@section('header', 'Nuevo proveedor')
@section('subtitle', 'Registra a quien te surte mercadería')

@section('content')
<form method="POST" action="{{ route('proveedores.store') }}">
    @csrf
    @include('proveedores._form')
</form>
@endsection
