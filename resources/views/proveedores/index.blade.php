@extends('layouts.app')
@section('title', 'Proveedores')
@section('header', 'Proveedores')
@section('subtitle', 'Contactos comerciales y abastecimiento')

@section('content')
<div class="panel p-3 mb-4 flex flex-wrap items-center justify-between gap-3">
    <form method="GET" class="flex gap-2 flex-1 max-w-xl">
        <div class="relative flex-1">
            <i class="fas fa-search absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400"></i>
            <input name="buscar" value="{{ request('buscar') }}" placeholder="Buscar por razón social o RUC" class="input pl-10" aria-label="Buscar proveedor">
        </div>
        <button class="btn btn-dark" aria-label="Buscar"><i class="fas fa-search"></i></button>
    </form>
    <a href="{{ route('proveedores.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i>Nuevo proveedor</a>
</div>

@if($proveedores->isEmpty())
    <div class="panel"><x-empty icon="truck-loading" title="No hay proveedores" text="Registra a quienes te surten para asociarlos a tus productos y compras." /></div>
@else
<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
    @foreach($proveedores as $p)
        <div class="panel p-5">
            <div class="flex items-start justify-between gap-3 mb-3">
                <div class="min-w-0">
                    <h3 class="font-semibold text-slate-900 truncate">{{ $p->razon_social }}</h3>
                    <p class="text-[13px] text-slate-500 mt-0.5">{{ $p->codigo }} · {{ $p->ruc_nit ?: 'Sin RUC' }}</p>
                </div>
                <div class="flex flex-shrink-0">
                    <a href="{{ route('proveedores.show', $p->id) }}" class="btn-icon" aria-label="Ver proveedor"><i class="fas fa-eye"></i></a>
                    <a href="{{ route('proveedores.edit', $p->id) }}" class="btn-icon" aria-label="Editar proveedor"><i class="fas fa-edit"></i></a>
                </div>
            </div>
            <dl class="space-y-1.5 text-sm text-slate-600">
                @if($p->contacto)<div class="flex items-center gap-2.5"><i class="fas fa-user text-slate-400"></i>{{ $p->contacto }}</div>@endif
                @if($p->telefono)<div class="flex items-center gap-2.5"><i class="fas fa-phone text-slate-400"></i>{{ $p->telefono }}</div>@endif
                @if($p->email)<div class="flex items-center gap-2.5 min-w-0"><i class="fas fa-envelope text-slate-400"></i><span class="truncate">{{ $p->email }}</span></div>@endif
                @if(!$p->contacto && !$p->telefono && !$p->email)<p class="text-slate-400">Sin datos de contacto</p>@endif
            </dl>
        </div>
    @endforeach
</div>
{{ $proveedores->withQueryString()->links() }}
@endif
@endsection
