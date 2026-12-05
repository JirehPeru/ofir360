@extends('layouts.app')
@section('title', 'Compras')
@section('header', 'Compras')
@section('subtitle', 'Ingresos de mercadería a tu inventario')

@section('content')
@php $moneda = $empresaGlobal->moneda ?? 'S/'; @endphp

<form method="GET" class="panel p-3 mb-4 flex flex-wrap items-center gap-3">
    <select name="proveedor_id" class="input w-auto min-w-[220px]" onchange="this.form.submit()" aria-label="Proveedor">
        <option value="">Todos los proveedores</option>
        @foreach($proveedores as $p)
            <option value="{{ $p->id }}" @selected(request('proveedor_id') == $p->id)>{{ $p->razon_social }}</option>
        @endforeach
    </select>
    <input type="date" name="fecha_desde" value="{{ request('fecha_desde') }}" class="input w-auto" onchange="this.form.submit()" aria-label="Desde">
    <input type="date" name="fecha_hasta" value="{{ request('fecha_hasta') }}" class="input w-auto" onchange="this.form.submit()" aria-label="Hasta">
    @if(request()->hasAny(['proveedor_id','fecha_desde','fecha_hasta']))<a href="{{ route('compras.index') }}" class="btn btn-ghost">Limpiar</a>@endif
    <a href="{{ route('compras.create') }}" class="btn btn-primary ml-auto"><i class="fas fa-plus"></i>Registrar compra</a>
</form>

<div class="panel overflow-hidden">
    <div class="overflow-x-auto">
    <table>
        <thead><tr>
            <th class="text-left">N.º</th><th class="text-left">Fecha</th><th class="text-left">Proveedor</th>
            <th class="text-left hide-mobile">Factura</th><th class="text-right">Total</th><th class="text-center">Estado</th><th></th>
        </tr></thead>
        <tbody>
        @forelse($compras as $c)
            <tr>
                <td class="font-mono text-[13px] font-medium whitespace-nowrap">{{ $c->numero }}</td>
                <td class="text-[13px] text-slate-600 whitespace-nowrap">{{ $c->fecha_compra->format('d/m/Y') }}</td>
                <td class="font-medium text-slate-900">{{ $c->proveedor->razon_social }}</td>
                <td class="hide-mobile text-slate-600">{{ $c->numero_factura ?: '—' }}</td>
                <td class="text-right font-semibold text-slate-900 whitespace-nowrap">{{ $moneda }} {{ number_format($c->total, 2) }}</td>
                <td class="text-center"><x-badge tone="ok">{{ ucfirst($c->estado) }}</x-badge></td>
                <td class="text-right"><a href="{{ route('compras.show', $c->id) }}" class="btn-icon" aria-label="Ver compra"><i class="fas fa-eye"></i></a></td>
            </tr>
        @empty
            <tr><td colspan="7"><x-empty icon="truck" title="Aún no hay compras" text="Registra la entrada de mercadería para actualizar tu stock." /></td></tr>
        @endforelse
        </tbody>
    </table>
    </div>
    {{ $compras->withQueryString()->links() }}
</div>
@endsection
