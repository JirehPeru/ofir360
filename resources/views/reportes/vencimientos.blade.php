@extends('layouts.app')
@section('title', 'Vencimientos')
@section('header', 'Vencimientos')
@section('subtitle', 'Productos con fecha de vencimiento')

@section('content')
<div class="panel overflow-hidden">
    <div class="overflow-x-auto">
    <table>
        <thead><tr>
            <th class="text-left">Producto</th><th class="text-left hide-mobile">Categoría</th><th class="text-left hide-mobile">Lote</th>
            <th class="text-right">Stock</th><th class="text-left">Vence</th><th class="text-center">Estado</th>
        </tr></thead>
        <tbody>
        @forelse($productos as $p)
            @php $dias = (int) now()->startOfDay()->diffInDays($p->fecha_vencimiento->startOfDay(), false); @endphp
            <tr>
                <td><p class="font-medium text-slate-900">{{ $p->nombre }}</p><p class="text-xs text-slate-500 font-mono">{{ $p->codigo }}</p></td>
                <td class="hide-mobile text-slate-600">{{ $p->categoria?->nombre ?? '—' }}</td>
                <td class="hide-mobile font-mono text-[13px]">{{ $p->lote ?: '—' }}</td>
                <td class="text-right font-semibold">{{ number_format($p->stock, 2) }}</td>
                <td class="whitespace-nowrap">{{ $p->fecha_vencimiento->format('d/m/Y') }}</td>
                <td class="text-center">
                    @if($dias < 0)<x-badge tone="bad">Vencido hace {{ abs($dias) }} d</x-badge>
                    @elseif($dias <= 7)<x-badge tone="warn">{{ $dias }} d</x-badge>
                    @elseif($dias <= (int) ($configGlobal['dias_aviso_vencimiento'] ?? 30))<x-badge tone="info">{{ $dias }} d</x-badge>
                    @else<x-badge tone="ok">{{ $dias }} d</x-badge>@endif
                </td>
            </tr>
        @empty
            <tr><td colspan="6"><x-empty icon="clock" title="Sin vencimientos registrados" text="Los productos con fecha de vencimiento aparecerán aquí." /></td></tr>
        @endforelse
        </tbody>
    </table>
    </div>
</div>
@endsection
