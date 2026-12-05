@extends('layouts.app')
@section('title', 'Compra ' . $compra->numero)
@section('header', 'Compra ' . $compra->numero)
@section('subtitle', $compra->fecha_compra->format('d/m/Y'))

@section('content')
@php $moneda = $empresaGlobal->moneda ?? 'S/'; @endphp

<div class="grid grid-cols-1 lg:grid-cols-3 gap-5 items-start">
    <div class="lg:col-span-2 panel overflow-hidden">
        <div class="panel-head">
            <div><h3 class="panel-title">Mercadería recibida</h3><p class="panel-sub">Factura: {{ $compra->numero_factura ?: 'sin número' }}</p></div>
            <x-badge tone="ok">{{ ucfirst($compra->estado) }}</x-badge>
        </div>
        <div class="overflow-x-auto">
        <table>
            <thead><tr><th class="text-left">Producto</th><th class="text-right">Cant.</th><th class="text-right">Costo</th><th class="text-right">Total</th></tr></thead>
            <tbody>
            @foreach($compra->detalles as $d)
                <tr>
                    <td><p class="font-medium text-slate-900">{{ $d->descripcion }}</p><p class="text-xs text-slate-500 font-mono">{{ $d->codigo }}</p></td>
                    <td class="text-right">{{ rtrim(rtrim(number_format($d->cantidad, 2), '0'), '.') }}</td>
                    <td class="text-right whitespace-nowrap">{{ $moneda }} {{ number_format($d->precio_unitario, 2) }}</td>
                    <td class="text-right font-semibold text-slate-900 whitespace-nowrap">{{ $moneda }} {{ number_format($d->total, 2) }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
        </div>
        <div class="px-5 py-4 border-t border-slate-100 bg-slate-50/60 flex items-baseline justify-end gap-6">
            <span class="font-semibold text-slate-700">Total de la compra</span>
            <span class="text-2xl font-bold text-slate-900">{{ $moneda }} {{ number_format($compra->total, 2) }}</span>
        </div>
    </div>

    <div class="space-y-5">
        <div class="panel panel-body">
            <h3 class="panel-title mb-2">Información</h3>
            <dl>
                <div class="kv"><dt>Proveedor</dt><dd>{{ $compra->proveedor->razon_social }}</dd></div>
                <div class="kv"><dt>Registrado por</dt><dd>{{ $compra->user->name }}</dd></div>
                <div class="kv"><dt>Forma de pago</dt><dd>{{ ucfirst($compra->forma_pago) }}</dd></div>
            </dl>
            @if($compra->observaciones)<p class="mt-3 text-sm text-slate-600 bg-slate-50 rounded-lg p-3">{{ $compra->observaciones }}</p>@endif
        </div>
        <a href="{{ route('compras.index') }}" class="btn btn-secondary w-full"><i class="fas fa-arrow-left"></i>Volver a compras</a>
    </div>
</div>
@endsection
