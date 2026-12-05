@extends('layouts.app')
@section('title', 'Ventas')
@section('header', 'Ventas')
@section('subtitle', 'Historial de ventas y tickets emitidos')

@section('content')
@php $moneda = $empresaGlobal->moneda ?? 'S/'; @endphp

<form method="GET" class="panel p-3 mb-4 flex flex-wrap items-center gap-3">
    <div class="relative flex-1 min-w-[200px]">
        <i class="fas fa-search absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400"></i>
        <input name="buscar" value="{{ request('buscar') }}" placeholder="N.º de ticket" class="input pl-10" aria-label="Buscar ticket">
    </div>
    <input type="date" name="fecha_desde" value="{{ request('fecha_desde') }}" class="input w-auto" aria-label="Desde">
    <input type="date" name="fecha_hasta" value="{{ request('fecha_hasta') }}" class="input w-auto" aria-label="Hasta">
    <select name="estado" class="input w-auto" aria-label="Estado">
        <option value="">Todos los estados</option>
        <option value="completada" @selected(request('estado')=='completada')>Completadas</option>
        <option value="anulada" @selected(request('estado')=='anulada')>Anuladas</option>
    </select>
    <button class="btn btn-dark"><i class="fas fa-filter"></i>Filtrar</button>
    @if(request()->hasAny(['buscar','fecha_desde','fecha_hasta','estado']))
        <a href="{{ route('ventas.index') }}" class="btn btn-ghost">Limpiar</a>
    @endif
    <a href="{{ route('ventas.pos') }}" class="btn btn-primary ml-auto"><i class="fas fa-cash-register"></i>Nueva venta</a>
</form>

<div class="panel overflow-hidden">
    <div class="overflow-x-auto">
    <table>
        <thead><tr>
            <th class="text-left">Ticket</th><th class="text-left">Fecha</th><th class="text-left">Cliente</th>
            <th class="text-left hide-mobile">Cajero</th><th class="text-left">Pago</th>
            <th class="text-right">Total</th><th class="text-center">Estado</th><th class="text-right"></th>
        </tr></thead>
        <tbody>
        @forelse($ventas as $v)
            <tr>
                <td class="font-mono text-[13px] font-medium text-slate-800 whitespace-nowrap">{{ $v->numero_ticket }}</td>
                <td class="text-[13px] text-slate-600 whitespace-nowrap">{{ $v->fecha_venta->format('d/m/Y H:i') }}</td>
                <td>{{ $v->cliente?->nombre_completo ?? 'Cliente general' }}</td>
                <td class="hide-mobile text-slate-600">{{ $v->user->name }}</td>
                <td><x-badge>{{ ucfirst($v->forma_pago) }}</x-badge></td>
                <td class="text-right font-semibold text-slate-900 whitespace-nowrap">{{ $moneda }} {{ number_format($v->total, 2) }}</td>
                <td class="text-center">
                    <x-badge :tone="$v->estado == 'completada' ? 'ok' : 'bad'">{{ $v->estado == 'completada' ? 'Completada' : 'Anulada' }}</x-badge>
                </td>
                <td class="text-right whitespace-nowrap">
                    <a href="{{ route('ventas.show', $v->id) }}" class="btn-icon" title="Ver detalle" aria-label="Ver detalle"><i class="fas fa-eye"></i></a>
                    <a href="{{ route('ventas.ticket', $v->id) }}" target="_blank" class="btn-icon" title="Imprimir ticket" aria-label="Imprimir ticket"><i class="fas fa-print"></i></a>
                </td>
            </tr>
        @empty
            <tr><td colspan="8"><x-empty icon="receipt" title="No hay ventas para mostrar" text="Prueba con otro rango de fechas o registra una venta en el punto de venta." /></td></tr>
        @endforelse
        </tbody>
    </table>
    </div>
    {{ $ventas->withQueryString()->links() }}
</div>
@endsection
