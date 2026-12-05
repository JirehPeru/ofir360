@extends('layouts.app')
@section('title', 'Inventario valorizado')
@section('header', 'Inventario valorizado')
@section('subtitle', 'Estado actual del stock')

@section('content')
@php $moneda = $empresaGlobal->moneda ?? 'S/'; @endphp

<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-4">
    <div class="stat"><p class="stat-label">Productos activos</p><p class="stat-value">{{ $productos->count() }}</p></div>
    <div class="stat"><p class="stat-label">Valor a precio de compra</p><p class="stat-value">{{ $moneda }} {{ number_format($valorTotal, 2) }}</p></div>
    <div class="stat"><p class="stat-label">Valor a precio de venta</p><p class="stat-value">{{ $moneda }} {{ number_format($valorVenta, 2) }}</p><p class="text-xs text-slate-500 mt-1">Margen potencial {{ $moneda }} {{ number_format($valorVenta - $valorTotal, 2) }}</p></div>
</div>

<div class="panel overflow-hidden">
    <div class="panel-head"><h3 class="panel-title">Detalle por producto</h3><button onclick="window.print()" class="btn btn-secondary btn-sm no-print"><i class="fas fa-print"></i>Imprimir</button></div>
    <div class="overflow-x-auto">
    <table>
        <thead><tr>
            <th class="text-left hide-mobile">Código</th><th class="text-left">Producto</th><th class="text-left hide-mobile">Categoría</th>
            <th class="text-right">Stock</th><th class="text-right hide-mobile">Mín.</th><th class="text-right hide-mobile">P. compra</th>
            <th class="text-right hide-mobile">P. venta</th><th class="text-right">Valor stock</th><th class="text-center">Estado</th>
        </tr></thead>
        <tbody>
        @forelse($productos as $p)
            <tr>
                <td class="hide-mobile font-mono text-[13px] text-slate-600">{{ $p->codigo }}</td>
                <td class="font-medium text-slate-900">{{ $p->nombre }}</td>
                <td class="hide-mobile text-slate-600">{{ $p->categoria?->nombre ?? '—' }}</td>
                <td class="text-right font-semibold {{ $p->stock_bajo ? 'text-red-700' : '' }}">{{ number_format($p->stock, 2) }}</td>
                <td class="text-right hide-mobile text-slate-500">{{ number_format($p->stock_minimo, 2) }}</td>
                <td class="text-right hide-mobile">{{ $moneda }} {{ number_format($p->precio_compra, 2) }}</td>
                <td class="text-right hide-mobile">{{ $moneda }} {{ number_format($p->precio_venta, 2) }}</td>
                <td class="text-right font-semibold whitespace-nowrap">{{ $moneda }} {{ number_format($p->stock * $p->precio_compra, 2) }}</td>
                <td class="text-center">
                    @if($p->stock <= 0)<x-badge tone="neutral">Agotado</x-badge>
                    @elseif($p->stock_bajo)<x-badge tone="bad">Bajo</x-badge>
                    @else<x-badge tone="ok">Normal</x-badge>@endif
                </td>
            </tr>
        @empty
            <tr><td colspan="9"><x-empty icon="warehouse" title="Sin productos" text="Registra productos para ver el inventario." /></td></tr>
        @endforelse
        </tbody>
    </table>
    </div>
</div>
@endsection
