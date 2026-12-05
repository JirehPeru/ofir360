@extends('layouts.app')
@section('title', 'Cierre de caja')
@section('header', 'Cierre de turno')
@section('subtitle', $turno->caja->nombre . ' · ' . $turno->user->name)

@section('content')
@php $moneda = $empresaGlobal->moneda ?? 'S/'; $dif = (float) $turno->diferencia; @endphp

<div class="max-w-3xl mx-auto space-y-5">
    <div class="panel">
        <div class="panel-head">
            <div><h3 class="panel-title">Reporte de cierre</h3><p class="panel-sub">{{ $turno->fecha_apertura->format('d/m/Y H:i') }} → {{ $turno->fecha_cierre?->format('d/m/Y H:i') ?? 'turno abierto' }}</p></div>
            <x-badge :tone="$turno->estado == 'cerrado' ? 'neutral' : 'ok'">{{ $turno->estado == 'cerrado' ? 'Cerrado' : 'Abierto' }}</x-badge>
        </div>
        <div class="panel-body">
            <dl>
                <div class="kv"><dt>Monto de apertura</dt><dd>{{ $moneda }} {{ number_format($turno->monto_apertura, 2) }}</dd></div>
                <div class="kv"><dt>Ventas en efectivo</dt><dd class="text-emerald-700">+ {{ $moneda }} {{ number_format($turno->total_efectivo, 2) }}</dd></div>
                <div class="kv"><dt>Ventas con tarjeta</dt><dd>{{ $moneda }} {{ number_format($turno->total_tarjeta, 2) }}</dd></div>
                <div class="kv"><dt>Otros medios</dt><dd>{{ $moneda }} {{ number_format($turno->total_otros, 2) }}</dd></div>
                <div class="kv"><dt>Tickets emitidos</dt><dd>{{ $turno->cantidad_ventas }}</dd></div>
                <div class="kv"><dt class="font-semibold text-slate-800">Total de ventas</dt><dd class="text-lg">{{ $moneda }} {{ number_format($turno->total_ventas, 2) }}</dd></div>
            </dl>
        </div>
    </div>

    @if($turno->estado == 'cerrado')
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="stat"><p class="stat-label">Efectivo esperado</p><p class="stat-value">{{ $moneda }} {{ number_format($turno->monto_calculado, 2) }}</p></div>
            <div class="stat"><p class="stat-label">Efectivo contado</p><p class="stat-value">{{ $moneda }} {{ number_format($turno->monto_cierre, 2) }}</p></div>
            <div class="stat {{ $dif == 0 ? '!border-emerald-300 !bg-emerald-50/50' : ($dif > 0 ? '!border-amber-300 !bg-amber-50/50' : '!border-red-300 !bg-red-50/50') }}">
                <p class="stat-label">Diferencia · {{ $dif == 0 ? 'caja cuadrada' : ($dif > 0 ? 'sobrante' : 'faltante') }}</p>
                <p class="stat-value {{ $dif == 0 ? 'text-emerald-700' : ($dif > 0 ? 'text-amber-700' : 'text-red-700') }}">{{ $moneda }} {{ number_format($dif, 2) }}</p>
            </div>
        </div>
    @endif

    <div class="flex gap-3 justify-end">
        <a href="{{ route('caja.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i>Volver</a>
        <button onclick="window.print()" class="btn btn-primary"><i class="fas fa-print"></i>Imprimir</button>
    </div>
</div>
@endsection
