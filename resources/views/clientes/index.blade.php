@extends('layouts.app')
@section('title', 'Clientes')
@section('header', 'Clientes')
@section('subtitle', 'Tu base de clientes, puntos y crédito')

@section('content')
@php $moneda = $empresaGlobal->moneda ?? 'S/'; @endphp

<div class="panel p-3 mb-4 flex flex-wrap items-center justify-between gap-3">
    <form method="GET" class="flex gap-2 flex-1 max-w-xl">
        <div class="relative flex-1">
            <i class="fas fa-search absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400"></i>
            <input name="buscar" value="{{ request('buscar') }}" placeholder="Buscar por nombre, documento o teléfono" class="input pl-10" aria-label="Buscar cliente">
        </div>
        <button class="btn btn-dark" aria-label="Buscar"><i class="fas fa-search"></i></button>
    </form>
    <a href="{{ route('clientes.create') }}" class="btn btn-primary"><i class="fas fa-user-plus"></i>Nuevo cliente</a>
</div>

<div class="panel overflow-hidden">
    <div class="overflow-x-auto">
    <table>
        <thead><tr>
            <th class="text-left">Cliente</th><th class="text-left hide-mobile">Documento</th><th class="text-left hide-mobile">Contacto</th>
            <th class="text-center">Puntos</th><th class="text-right hide-mobile">Crédito disponible</th><th></th>
        </tr></thead>
        <tbody>
        @forelse($clientes as $c)
            <tr>
                <td>
                    <div class="flex items-center gap-3">
                        <span class="avatar flex-shrink-0">{{ strtoupper(mb_substr($c->nombres, 0, 1)) }}</span>
                        <div class="min-w-0">
                            <p class="font-medium text-slate-900">{{ $c->nombre_completo }}</p>
                            <p class="text-xs text-slate-500 font-mono">{{ $c->codigo }}</p>
                        </div>
                    </div>
                </td>
                <td class="hide-mobile text-[13px] whitespace-nowrap"><span class="text-slate-500">{{ $c->tipo_documento }}</span> <span class="font-mono">{{ $c->documento ?: '—' }}</span></td>
                <td class="hide-mobile text-[13px]">
                    @if($c->telefono)<p><i class="fas fa-phone text-slate-400 mr-1.5"></i>{{ $c->telefono }}</p>@endif
                    @if($c->email)<p class="text-slate-500"><i class="fas fa-envelope text-slate-400 mr-1.5"></i>{{ $c->email }}</p>@endif
                    @if(!$c->telefono && !$c->email)<span class="text-slate-400">—</span>@endif
                </td>
                <td class="text-center"><x-badge tone="neutral"><i class="fas fa-star"></i>{{ $c->puntos_fidelidad }}</x-badge></td>
                <td class="text-right hide-mobile text-[13px]">
                    <p class="font-semibold text-slate-900">{{ $moneda }} {{ number_format($c->credito_disponible, 2) }}</p>
                    <p class="text-xs text-slate-400">de {{ $moneda }} {{ number_format($c->credito_limite, 2) }}</p>
                </td>
                <td class="text-right whitespace-nowrap">
                    <a href="{{ route('clientes.show', $c->id) }}" class="btn-icon" aria-label="Ver cliente"><i class="fas fa-eye"></i></a>
                    <a href="{{ route('clientes.edit', $c->id) }}" class="btn-icon" aria-label="Editar cliente"><i class="fas fa-edit"></i></a>
                    <form method="POST" action="{{ route('clientes.destroy', $c->id) }}" class="inline" onsubmit="return confirm('¿Desactivar a este cliente?')">
                        @csrf @method('DELETE')
                        <button class="btn-icon btn-icon-danger" aria-label="Desactivar cliente"><i class="fas fa-trash"></i></button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="6"><x-empty icon="users" title="No hay clientes" text="Agrega clientes para llevar su historial, puntos y crédito."><a href="{{ route('clientes.create') }}" class="btn btn-primary mt-4"><i class="fas fa-user-plus"></i>Nuevo cliente</a></x-empty></td></tr>
        @endforelse
        </tbody>
    </table>
    </div>
    {{ $clientes->withQueryString()->links() }}
</div>
@endsection
