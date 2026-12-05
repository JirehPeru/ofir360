@extends('layouts.app')
@section('title', 'Venta ' . $venta->numero_ticket)
@section('header', 'Venta ' . $venta->numero_ticket)
@section('subtitle', $venta->fecha_venta->format('d/m/Y H:i'))

@section('content')
@php $moneda = $empresaGlobal->moneda ?? 'S/'; @endphp

<div class="grid grid-cols-1 lg:grid-cols-3 gap-5 items-start">
    <div class="lg:col-span-2 panel overflow-hidden">
        <div class="panel-head">
            <div><h3 class="panel-title">Artículos vendidos</h3><p class="panel-sub">{{ $venta->detalles->count() }} {{ $venta->detalles->count() == 1 ? 'línea' : 'líneas' }}</p></div>
            <x-badge :tone="$venta->estado == 'completada' ? 'ok' : 'bad'">{{ $venta->estado == 'completada' ? 'Completada' : 'Anulada' }}</x-badge>
        </div>
        <div class="overflow-x-auto">
        <table>
            <thead><tr><th class="text-left">Producto</th><th class="text-right">Cant.</th><th class="text-right">Precio</th><th class="text-right">Total</th></tr></thead>
            <tbody>
            @foreach($venta->detalles as $d)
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
        <div class="px-5 py-4 border-t border-slate-100 bg-slate-50/60">
            <dl class="max-w-xs ml-auto space-y-1.5 text-sm">
                <div class="flex justify-between"><dt class="text-slate-500">Subtotal</dt><dd>{{ $moneda }} {{ number_format($venta->subtotal, 2) }}</dd></div>
                @if($venta->descuento > 0)<div class="flex justify-between"><dt class="text-slate-500">Descuento</dt><dd class="text-red-600">− {{ $moneda }} {{ number_format($venta->descuento, 2) }}</dd></div>@endif
                <div class="flex justify-between"><dt class="text-slate-500">Impuesto</dt><dd>{{ $moneda }} {{ number_format($venta->impuesto, 2) }}</dd></div>
                <div class="flex justify-between items-baseline pt-2 mt-1 border-t border-slate-200"><dt class="font-semibold">Total</dt><dd class="text-2xl font-bold text-slate-900">{{ $moneda }} {{ number_format($venta->total, 2) }}</dd></div>
            </dl>
        </div>
    </div>

    <div class="space-y-5">
        <div class="panel panel-body">
            <h3 class="panel-title mb-2">Información</h3>
            <dl>
                <div class="kv"><dt>Cliente</dt><dd>{{ $venta->cliente?->nombre_completo ?? 'Cliente general' }}</dd></div>
                <div class="kv"><dt>Cajero</dt><dd>{{ $venta->user->name }}</dd></div>
                <div class="kv"><dt>Forma de pago</dt><dd>{{ ucfirst($venta->forma_pago) }}</dd></div>
                <div class="kv"><dt>Recibido</dt><dd>{{ $moneda }} {{ number_format($venta->monto_recibido, 2) }}</dd></div>
                <div class="kv"><dt>Vuelto</dt><dd>{{ $moneda }} {{ number_format($venta->cambio, 2) }}</dd></div>
            </dl>
        </div>
        <div class="panel panel-body space-y-2.5">
            <a href="{{ route('ventas.ticket', $venta->id) }}" target="_blank" class="btn btn-primary w-full"><i class="fas fa-print"></i>Imprimir ticket</a>
            @if($venta->estado == 'completada')
                <form method="POST" action="{{ route('ventas.anular', $venta->id) }}" onsubmit="return confirm('¿Anular esta venta? Se devolverá el stock.')">
                    @csrf
                    <button class="btn btn-secondary w-full hover:!text-red-600 hover:!bg-red-50"><i class="fas fa-ban"></i>Anular venta</button>
                </form>
            @endif
            <a href="{{ route('ventas.index') }}" class="btn btn-ghost w-full"><i class="fas fa-arrow-left"></i>Volver a ventas</a>
        </div>
    </div>
</div>
@endsection
