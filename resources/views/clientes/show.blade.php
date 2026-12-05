@extends('layouts.app')
@section('title', $cliente->nombre_completo)
@section('header', $cliente->nombre_completo)
@section('subtitle', 'Cliente ' . $cliente->codigo)

@section('content')
@php $moneda = $empresaGlobal->moneda ?? 'S/'; @endphp

<div class="grid grid-cols-1 lg:grid-cols-3 gap-5 items-start">
    <div class="panel panel-body">
        <div class="flex items-center gap-4 mb-4">
            <span class="avatar !w-14 !h-14 !text-xl">{{ strtoupper(mb_substr($cliente->nombres, 0, 1)) }}</span>
            <div class="min-w-0"><h2 class="font-semibold text-slate-900 truncate">{{ $cliente->nombre_completo }}</h2><p class="text-xs text-slate-500 font-mono">{{ $cliente->codigo }}</p></div>
        </div>
        <dl>
            <div class="kv"><dt>{{ $cliente->tipo_documento ?: 'Documento' }}</dt><dd class="font-mono">{{ $cliente->documento ?: '—' }}</dd></div>
            <div class="kv"><dt>Teléfono</dt><dd>{{ $cliente->telefono ?: '—' }}</dd></div>
            <div class="kv"><dt>Correo</dt><dd class="break-all">{{ $cliente->email ?: '—' }}</dd></div>
            <div class="kv"><dt>Dirección</dt><dd>{{ $cliente->direccion ?: '—' }}</dd></div>
        </dl>
        <div class="flex gap-2 mt-4">
            <a href="{{ route('clientes.edit', $cliente->id) }}" class="btn btn-primary flex-1"><i class="fas fa-edit"></i>Editar</a>
            <a href="{{ route('clientes.index') }}" class="btn btn-secondary">Volver</a>
        </div>
    </div>

    <div class="lg:col-span-2 space-y-5">
        <div class="grid grid-cols-3 gap-3 sm:gap-4">
            <div class="stat"><p class="stat-label">Puntos</p><p class="stat-value">{{ $cliente->puntos_fidelidad }}</p></div>
            <div class="stat"><p class="stat-label">Crédito disponible</p><p class="stat-value !text-[20px] sm:!text-[24px]">{{ $moneda }} {{ number_format($cliente->credito_disponible, 2) }}</p></div>
            <div class="stat"><p class="stat-label">Compras</p><p class="stat-value">{{ $cliente->ventas->count() }}</p></div>
        </div>

        <div class="panel overflow-hidden">
            <div class="panel-head"><h3 class="panel-title">Historial de compras</h3></div>
            <div class="overflow-x-auto">
            <table>
                <thead><tr><th class="text-left">Ticket</th><th class="text-left">Fecha</th><th class="text-left">Pago</th><th class="text-right">Total</th></tr></thead>
                <tbody>
                @forelse($cliente->ventas as $v)
                    <tr>
                        <td class="font-mono text-[13px]"><a href="{{ route('ventas.show', $v->id) }}" class="text-emerald-700 hover:underline">{{ $v->numero_ticket }}</a></td>
                        <td class="text-[13px] text-slate-600 whitespace-nowrap">{{ $v->fecha_venta->format('d/m/Y H:i') }}</td>
                        <td><x-badge>{{ ucfirst($v->forma_pago) }}</x-badge></td>
                        <td class="text-right font-semibold text-slate-900 whitespace-nowrap">{{ $moneda }} {{ number_format($v->total, 2) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4"><x-empty icon="receipt" title="Sin compras todavía" /></td></tr>
                @endforelse
                </tbody>
            </table>
            </div>
        </div>
    </div>
</div>
@endsection
