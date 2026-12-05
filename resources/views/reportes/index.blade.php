@extends('layouts.app')
@section('title', 'Reportes')
@section('header', 'Reportes')
@section('subtitle', 'Análisis de ventas, productos e inventario')

@section('content')
@php
$items = [
  ['reportes.ventas','chart-line','Ventas','Resumen por período, forma de pago, día y cajero.'],
  ['reportes.productos','trophy','Productos más vendidos','Ranking por cantidad e ingresos en un rango de fechas.'],
  ['reportes.inventario','warehouse','Inventario valorizado','Stock actual, valor de compra, valor de venta y alertas.'],
  ['reportes.vencimientos','clock','Vencimientos','Productos vencidos y próximos a vencer.'],
];
@endphp
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
@foreach($items as [$r,$ic,$t,$d])
    <a href="{{ route($r) }}" class="panel p-5 block hover:border-emerald-600 transition-colors group">
        <span class="w-10 h-10 rounded-lg bg-slate-100 text-slate-600 grid place-items-center mb-4 group-hover:bg-emerald-50 group-hover:text-emerald-700"><i class="fas fa-{{ $ic }}"></i></span>
        <h3 class="font-semibold text-slate-900">{{ $t }}</h3>
        <p class="text-[13px] text-slate-500 mt-1">{{ $d }}</p>
        <p class="text-[13px] font-medium text-emerald-700 mt-4">Abrir reporte <i class="fas fa-arrow-right ml-1 text-[11px]"></i></p>
    </a>
@endforeach
</div>
@endsection
