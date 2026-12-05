@extends('layouts.app')
@section('title', $proveedor->razon_social)
@section('header', $proveedor->razon_social)
@section('subtitle', 'Proveedor ' . $proveedor->codigo)

@section('content')
@php $moneda = $empresaGlobal->moneda ?? 'S/'; @endphp
<div class="grid grid-cols-1 lg:grid-cols-3 gap-5 items-start">
    <div class="panel panel-body">
        <div class="flex items-center gap-4 mb-4">
            <span class="w-14 h-14 rounded-xl bg-slate-100 text-slate-600 grid place-items-center text-2xl"><i class="fas fa-truck"></i></span>
            <div class="min-w-0"><h2 class="font-semibold text-slate-900">{{ $proveedor->razon_social }}</h2><p class="text-xs text-slate-500 font-mono">{{ $proveedor->codigo }}</p></div>
        </div>
        <dl>
            <div class="kv"><dt>RUC</dt><dd class="font-mono">{{ $proveedor->ruc_nit ?: '—' }}</dd></div>
            <div class="kv"><dt>Contacto</dt><dd>{{ $proveedor->contacto ?: '—' }}</dd></div>
            <div class="kv"><dt>Teléfono</dt><dd>{{ $proveedor->telefono ?: '—' }}</dd></div>
            <div class="kv"><dt>Correo</dt><dd class="break-all">{{ $proveedor->email ?: '—' }}</dd></div>
            <div class="kv"><dt>Dirección</dt><dd>{{ $proveedor->direccion ?: '—' }}</dd></div>
        </dl>
        <div class="flex gap-2 mt-4">
            <a href="{{ route('proveedores.edit', $proveedor->id) }}" class="btn btn-primary flex-1"><i class="fas fa-edit"></i>Editar</a>
            <a href="{{ route('proveedores.index') }}" class="btn btn-secondary">Volver</a>
        </div>
    </div>

    <div class="lg:col-span-2 panel overflow-hidden">
        <div class="panel-head"><h3 class="panel-title">Historial de compras</h3></div>
        <div class="overflow-x-auto">
        <table>
            <thead><tr><th class="text-left">N.º</th><th class="text-left">Fecha</th><th class="text-left">Factura</th><th class="text-right">Total</th></tr></thead>
            <tbody>
            @forelse($proveedor->compras as $c)
                <tr>
                    <td class="font-mono text-[13px]"><a href="{{ route('compras.show', $c->id) }}" class="text-emerald-700 hover:underline">{{ $c->numero }}</a></td>
                    <td class="text-[13px] text-slate-600">{{ $c->fecha_compra->format('d/m/Y') }}</td>
                    <td>{{ $c->numero_factura ?: '—' }}</td>
                    <td class="text-right font-semibold text-slate-900 whitespace-nowrap">{{ $moneda }} {{ number_format($c->total, 2) }}</td>
                </tr>
            @empty
                <tr><td colspan="4"><x-empty icon="truck" title="Sin compras a este proveedor" /></td></tr>
            @endforelse
            </tbody>
        </table>
        </div>
    </div>
</div>
@endsection
