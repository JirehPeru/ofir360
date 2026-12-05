@extends('layouts.app')
@section('title', 'Caja')
@section('header', 'Caja')
@section('subtitle', 'Turnos, movimientos y cierres')

@section('content')
@php $moneda = $empresaGlobal->moneda ?? 'S/'; @endphp

<div x-data="{ cerrar: false, abrir: false }" @keydown.escape.window="cerrar = false; abrir = false">

@if($turnoActivo)
    <div class="panel mb-5">
        <div class="panel-head">
            <div class="flex items-center gap-3">
                <x-badge tone="ok"><i class="fas fa-circle text-[7px]"></i>Turno abierto</x-badge>
                <div><h2 class="font-semibold text-slate-900 leading-tight">{{ $turnoActivo->caja->nombre }}</h2><p class="text-[13px] text-slate-500">Desde el {{ $turnoActivo->fecha_apertura->format('d/m/Y H:i') }}</p></div>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('ventas.pos') }}" class="btn btn-secondary"><i class="fas fa-cash-register"></i>Ir al punto de venta</a>
                <button @click="cerrar = true" class="btn btn-danger"><i class="fas fa-lock"></i>Cerrar turno</button>
            </div>
        </div>
        <div class="panel-body grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
            <div class="rounded-lg border border-slate-200 p-4"><p class="stat-label">Apertura</p><p class="stat-value">{{ $moneda }} {{ number_format($turnoActivo->monto_apertura, 2) }}</p></div>
            <div class="rounded-lg border border-slate-200 p-4"><p class="stat-label">Efectivo</p><p class="stat-value">{{ $moneda }} {{ number_format($turnoActivo->total_efectivo, 2) }}</p></div>
            <div class="rounded-lg border border-slate-200 p-4"><p class="stat-label">Tarjeta</p><p class="stat-value">{{ $moneda }} {{ number_format($turnoActivo->total_tarjeta, 2) }}</p></div>
            <div class="rounded-lg border border-slate-200 p-4"><p class="stat-label">Ventas ({{ $turnoActivo->cantidad_ventas }})</p><p class="stat-value">{{ $moneda }} {{ number_format($turnoActivo->total_ventas, 2) }}</p></div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 mb-5 items-start">
        <div class="panel">
            <div class="panel-head"><h3 class="panel-title">Registrar movimiento</h3><p class="panel-sub">Ingresos o egresos de efectivo</p></div>
            <form method="POST" action="{{ route('caja.movimiento', $turnoActivo->id) }}" class="panel-body space-y-4">
                @csrf
                <div class="grid grid-cols-2 gap-3">
                    <div><label class="field-label">Tipo</label><select name="tipo" class="input"><option value="ingreso">Ingreso</option><option value="egreso">Egreso</option></select></div>
                    <div><label class="field-label">Monto</label><input type="number" step="0.01" min="0.01" name="monto" placeholder="0.00" required class="input"></div>
                </div>
                <div><label class="field-label">Concepto</label><input type="text" name="concepto" placeholder="Ej.: pago a proveedor de gaseosas" required class="input"></div>
                <button class="btn btn-dark w-full"><i class="fas fa-plus"></i>Registrar movimiento</button>
            </form>
        </div>

        <div class="panel">
            <div class="panel-head"><h3 class="panel-title">Movimientos del turno</h3></div>
            <div class="max-h-72 overflow-y-auto divide-y divide-slate-100">
                @forelse($turnoActivo->movimientos as $m)
                    <div class="flex items-center justify-between gap-3 px-5 py-3">
                        <div class="min-w-0"><p class="text-sm font-medium text-slate-900 truncate">{{ $m->concepto }}</p><p class="text-xs text-slate-500">{{ $m->created_at->format('H:i') }}</p></div>
                        <p class="font-semibold whitespace-nowrap {{ $m->tipo == 'ingreso' ? 'text-emerald-700' : 'text-red-600' }}">{{ $m->tipo == 'ingreso' ? '+' : '−' }} {{ $moneda }} {{ number_format($m->monto, 2) }}</p>
                    </div>
                @empty
                    <x-empty icon="banknote" title="Sin movimientos" text="Aquí verás los ingresos y egresos manuales del turno." class="!py-10" />
                @endforelse
            </div>
        </div>
    </div>

    <div x-show="cerrar" x-cloak class="modal-back" style="display:none;" role="dialog" aria-modal="true">
        <div class="modal-box !max-w-md" @click.outside="cerrar = false">
            <h3 class="text-lg font-semibold text-slate-900">Cerrar turno de caja</h3>
            <p class="text-sm text-slate-500 mt-1 mb-5">Cuenta el efectivo que hay en caja y escríbelo. El sistema calculará la diferencia.</p>
            <form method="POST" action="{{ route('caja.cerrar', $turnoActivo->id) }}" class="space-y-4">
                @csrf
                <div><label class="field-label">Efectivo contado en caja</label><input type="number" step="0.01" min="0" name="monto_cierre" required class="input !h-14 text-2xl font-bold text-center" placeholder="0.00"></div>
                <textarea name="observaciones" placeholder="Observaciones (opcional)" rows="2" class="input"></textarea>
                <div class="flex gap-3">
                    <button type="button" @click="cerrar = false" class="btn btn-secondary flex-1">Cancelar</button>
                    <button type="submit" class="btn btn-danger flex-1"><i class="fas fa-lock"></i>Cerrar turno</button>
                </div>
            </form>
        </div>
    </div>
@else
    <div class="panel mb-5">
        <x-empty icon="cash-register" title="No tienes un turno de caja abierto" text="Abre un turno con tu monto inicial para empezar a vender.">
            <button @click="abrir = true" class="btn btn-primary mt-5 h-11 px-6"><i class="fas fa-key"></i>Abrir turno</button>
        </x-empty>
    </div>

    <div x-show="abrir" x-cloak class="modal-back" style="display:none;" role="dialog" aria-modal="true">
        <div class="modal-box !max-w-md" @click.outside="abrir = false">
            <h3 class="text-lg font-semibold text-slate-900 mb-5">Abrir turno de caja</h3>
            @if($cajas->count() == 0)
                <p class="alert alert-warn">No hay cajas registradas. Crea la primera para continuar.</p>
                <form method="POST" action="{{ route('caja.store') }}" class="space-y-4">
                    @csrf
                    <div><label class="field-label">Nombre de la caja</label><input type="text" name="nombre" placeholder="Ej.: Caja 1" required class="input"></div>
                    <button class="btn btn-primary w-full">Crear caja</button>
                </form>
            @else
                <form method="POST" action="{{ route('caja.abrir') }}" class="space-y-4">
                    @csrf
                    <div><label class="field-label">Caja</label><select name="caja_id" required class="input">@foreach($cajas as $c)<option value="{{ $c->id }}">{{ $c->nombre }}</option>@endforeach</select></div>
                    <div><label class="field-label">Monto de apertura</label><input type="number" step="0.01" min="0" name="monto_apertura" required class="input !h-14 text-2xl font-bold text-center" placeholder="0.00"></div>
                    <textarea name="observaciones" placeholder="Observaciones (opcional)" rows="2" class="input"></textarea>
                    <div class="flex gap-3">
                        <button type="button" @click="abrir = false" class="btn btn-secondary flex-1">Cancelar</button>
                        <button class="btn btn-primary flex-1">Abrir turno</button>
                    </div>
                </form>
            @endif
        </div>
    </div>
@endif

<div class="panel overflow-hidden">
    <div class="panel-head"><h3 class="panel-title">Últimos turnos</h3></div>
    <div class="overflow-x-auto">
    <table>
        <thead><tr><th class="text-left">Caja</th><th class="text-left hide-mobile">Cajero</th><th class="text-left">Apertura</th><th class="text-left hide-mobile">Cierre</th><th class="text-right">Ventas</th><th class="text-right hide-mobile">Diferencia</th><th class="text-center">Estado</th></tr></thead>
        <tbody>
        @forelse($turnos as $t)
            <tr>
                <td class="font-medium text-slate-900">{{ $t->caja->nombre }}</td>
                <td class="hide-mobile text-slate-600">{{ $t->user->name }}</td>
                <td class="text-[13px] whitespace-nowrap">{{ $t->fecha_apertura->format('d/m H:i') }}</td>
                <td class="hide-mobile text-[13px] whitespace-nowrap">{{ $t->fecha_cierre?->format('d/m H:i') ?? '—' }}</td>
                <td class="text-right font-semibold text-slate-900 whitespace-nowrap">{{ $moneda }} {{ number_format($t->total_ventas, 2) }}</td>
                <td class="text-right hide-mobile whitespace-nowrap {{ $t->diferencia < 0 ? 'text-red-600' : ($t->diferencia > 0 ? 'text-amber-600' : 'text-slate-500') }}">{{ $moneda }} {{ number_format($t->diferencia, 2) }}</td>
                <td class="text-center">
                    @if($t->estado == 'abierto')<x-badge tone="ok">Abierto</x-badge>
                    @else<a href="{{ route('caja.cierre', $t->id) }}" class="badge badge-neutral hover:bg-slate-200">Ver cierre</a>@endif
                </td>
            </tr>
        @empty
            <tr><td colspan="7"><x-empty icon="history" title="Todavía no hay turnos" /></td></tr>
        @endforelse
        </tbody>
    </table>
    </div>
</div>
</div>
@endsection
