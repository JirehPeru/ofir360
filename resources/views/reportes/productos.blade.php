@extends('layouts.app')
@section('title', 'Productos más vendidos')
@section('header', 'Productos más vendidos')
@section('subtitle', \Carbon\Carbon::parse($desde)->format('d/m/Y') . ' al ' . \Carbon\Carbon::parse($hasta)->format('d/m/Y'))

@section('content')
@php $moneda = $empresaGlobal->moneda ?? 'S/'; @endphp
@include('reportes._filtro')

<div class="panel overflow-hidden">
    <div class="overflow-x-auto">
    <table>
        <thead><tr>
            <th class="text-left w-12">#</th><th class="text-left hide-mobile">Código</th><th class="text-left">Producto</th>
            <th class="text-left hide-mobile">Categoría</th><th class="text-right">Cantidad</th>
            <th class="text-right hide-mobile">Precio prom.</th><th class="text-right">Ingresos</th>
        </tr></thead>
        <tbody>
        @forelse($productos as $i => $p)
            <tr>
                <td><span class="inline-grid place-items-center w-6 h-6 rounded-md text-xs font-semibold {{ $i < 3 ? 'bg-emerald-50 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">{{ $i + 1 }}</span></td>
                <td class="hide-mobile font-mono text-[13px] text-slate-600">{{ $p->codigo }}</td>
                <td class="font-medium text-slate-900">{{ $p->nombre }}</td>
                <td class="hide-mobile text-slate-600">{{ $p->categoria ?: '—' }}</td>
                <td class="text-right">{{ number_format($p->cantidad_vendida, 2) }}</td>
                <td class="text-right hide-mobile">{{ $moneda }} {{ number_format($p->precio_promedio, 2) }}</td>
                <td class="text-right font-semibold whitespace-nowrap">{{ $moneda }} {{ number_format($p->total_ingresos, 2) }}</td>
            </tr>
        @empty
            <tr><td colspan="7"><x-empty icon="trophy" title="Sin ventas en el período" text="Cambia el rango de fechas para ver el ranking." /></td></tr>
        @endforelse
        </tbody>
    </table>
    </div>
</div>
@endsection
