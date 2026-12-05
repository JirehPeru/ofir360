@extends('layouts.app')
@section('title', 'Reporte de ventas')
@section('header', 'Reporte de ventas')
@section('subtitle', \Carbon\Carbon::parse($desde)->format('d/m/Y') . ' al ' . \Carbon\Carbon::parse($hasta)->format('d/m/Y'))

@section('content')
@php $moneda = $empresaGlobal->moneda ?? 'S/'; @endphp
@include('reportes._filtro')

<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-4">
    <div class="stat"><p class="stat-label">Total vendido</p><p class="stat-value">{{ $moneda }} {{ number_format($totales['total'], 2) }}</p><p class="text-xs text-slate-500 mt-1">{{ $totales['cantidad'] }} tickets</p></div>
    <div class="stat"><p class="stat-label">Subtotal</p><p class="stat-value">{{ $moneda }} {{ number_format($totales['subtotal'], 2) }}</p></div>
    <div class="stat"><p class="stat-label">Impuestos</p><p class="stat-value">{{ $moneda }} {{ number_format($totales['impuesto'], 2) }}</p></div>
    <div class="stat"><p class="stat-label">Descuentos</p><p class="stat-value">{{ $moneda }} {{ number_format($totales['descuento'], 2) }}</p></div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-4">
    <div class="panel overflow-hidden">
        <div class="panel-head"><h3 class="panel-title">Por forma de pago</h3></div>
        <table>
            <thead><tr><th class="text-left">Forma</th><th class="text-right">Tickets</th><th class="text-right">Total</th></tr></thead>
            <tbody>
            @forelse($porFormaPago as $forma => $d)
                <tr><td><x-badge>{{ ucfirst($forma) }}</x-badge></td><td class="text-right">{{ $d['cantidad'] }}</td><td class="text-right font-semibold">{{ $moneda }} {{ number_format($d['total'], 2) }}</td></tr>
            @empty
                <tr><td colspan="3"><x-empty icon="credit-card" title="Sin datos" text="No hay ventas en el período." /></td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="panel overflow-hidden">
        <div class="panel-head"><h3 class="panel-title">Ventas por día</h3></div>
        <div class="max-h-80 overflow-y-auto">
        <table>
            <thead><tr><th class="text-left">Fecha</th><th class="text-right">Tickets</th><th class="text-right">Total</th></tr></thead>
            <tbody>
            @forelse($porDia as $fecha => $d)
                <tr><td>{{ \Carbon\Carbon::parse($fecha)->format('d/m/Y') }}</td><td class="text-right">{{ $d['cantidad'] }}</td><td class="text-right font-semibold">{{ $moneda }} {{ number_format($d['total'], 2) }}</td></tr>
            @empty
                <tr><td colspan="3"><x-empty icon="calendar" title="Sin datos" text="No hay ventas en el período." /></td></tr>
            @endforelse
            </tbody>
        </table>
        </div>
    </div>
</div>

<div class="panel overflow-hidden">
    <div class="panel-head"><h3 class="panel-title">Detalle de tickets</h3><span class="panel-sub">{{ $ventas->count() }} registros</span></div>
    <div class="overflow-x-auto">
    <table>
        <thead><tr><th class="text-left">Ticket</th><th class="text-left">Fecha</th><th class="text-left">Cliente</th><th class="text-left hide-mobile">Cajero</th><th class="text-left">Pago</th><th class="text-right">Total</th></tr></thead>
        <tbody>
        @forelse($ventas as $v)
            <tr>
                <td class="font-mono text-[13px] whitespace-nowrap">{{ $v->numero_ticket }}</td>
                <td class="whitespace-nowrap text-slate-600">{{ $v->fecha_venta->format('d/m/Y H:i') }}</td>
                <td>{{ $v->cliente?->nombre_completo ?? 'Cliente general' }}</td>
                <td class="hide-mobile text-slate-600">{{ $v->user->name }}</td>
                <td>{{ ucfirst($v->forma_pago) }}</td>
                <td class="text-right font-semibold whitespace-nowrap">{{ $moneda }} {{ number_format($v->total, 2) }}</td>
            </tr>
        @empty
            <tr><td colspan="6"><x-empty icon="receipt" title="Sin ventas" text="No hay tickets en el rango seleccionado." /></td></tr>
        @endforelse
        </tbody>
    </table>
    </div>
</div>
@endsection
