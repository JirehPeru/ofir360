@extends('layouts.app')
@section('title', 'Nuevo cliente')
@section('header', 'Nuevo cliente')
@section('subtitle', 'Registra los datos de tu cliente')

@section('content')
<form method="POST" action="{{ route('clientes.store') }}">
    @csrf
    @include('clientes._form')
</form>
@endsection
