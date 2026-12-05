@extends('layouts.app')
@section('title', $producto->nombre)
@section('header', $producto->nombre)
@section('subtitle', 'Código ' . $producto->codigo)

@section('content')
@php $moneda = $empresaGlobal->moneda ?? 'S/'; @endphp

<div class="grid grid-cols-1 lg:grid-cols-3 gap-5 items-start">
    <div class="space-y-5">
        <div class="panel panel-body">
            <x-product-image :producto="$producto" size="fill" class="mb-4" />
            <div class="flex items-start justify-between gap-3">
                <div class="min-w-0">
                    <h2 class="font-semibold text-slate-900 text-lg leading-snug">{{ $producto->nombre }}</h2>
                    <p class="text-xs text-slate-500 font-mono mt-1">{{ $producto->codigo }}</p>
                </div>
                <x-badge :tone="$producto->activo ? 'ok' : 'bad'">{{ $producto->activo ? 'Activo' : 'Inactivo' }}</x-badge>
            </div>
            @if($producto->categoria)<p class="mt-2"><x-badge><i class="fas fa-{{ $producto->categoria->icono ?: 'cube' }}" style="color:{{ $producto->categoria->color }}"></i>{{ $producto->categoria->nombre }}</x-badge></p>@endif

            <div class="grid grid-cols-2 gap-3 mt-4">
                <div class="rounded-lg border border-slate-200 p-3"><p class="stat-label">Precio de venta</p><p class="text-xl font-semibold text-slate-900 mt-0.5">{{ $moneda }} {{ number_format($producto->precio_venta, 2) }}</p></div>
                <div class="rounded-lg border {{ $producto->stock_bajo ? 'border-amber-300 bg-amber-50/50' : 'border-slate-200' }} p-3"><p class="stat-label">Stock</p><p class="text-xl font-semibold {{ $producto->stock_bajo ? 'text-amber-700' : 'text-slate-900' }} mt-0.5">{{ rtrim(rtrim(number_format($producto->stock, 2), '0'), '.') }} <span class="text-xs font-medium text-slate-500">{{ $producto->unidad_medida }}</span></p></div>
            </div>
            <a href="{{ route('productos.edit', $producto->id) }}" class="btn btn-primary w-full mt-4"><i class="fas fa-edit"></i>Editar producto</a>
        </div>

        <div class="panel">
            <div class="panel-head"><h3 class="panel-title">Ajustar stock</h3></div>
            <form method="POST" action="{{ route('productos.ajuste-stock', $producto->id) }}" class="panel-body space-y-3">
                @csrf
                <select name="tipo" required class="input" aria-label="Tipo de movimiento">
                    <option value="entrada">Entrada (suma al stock)</option>
                    <option value="salida">Salida (resta del stock)</option>
                    <option value="ajuste">Ajuste (fija el valor exacto)</option>
                    <option value="merma">Merma (pérdida o daño)</option>
                </select>
                <input type="number" step="0.001" name="cantidad" placeholder="Cantidad" required class="input" aria-label="Cantidad">
                <input type="text" name="motivo" placeholder="Motivo (obligatorio)" required class="input" aria-label="Motivo">
                <textarea name="observaciones" placeholder="Observaciones (opcional)" rows="2" class="input" aria-label="Observaciones"></textarea>
                <button class="btn btn-dark w-full"><i class="fas fa-check"></i>Registrar movimiento</button>
            </form>
        </div>
    </div>

    <div class="lg:col-span-2 space-y-5">
        <div class="panel">
            <div class="panel-head"><h3 class="panel-title">Información detallada</h3></div>
            <div class="panel-body">
                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-8">
                    <div class="kv"><dt>Precio de compra</dt><dd>{{ $moneda }} {{ number_format($producto->precio_compra, 2) }}</dd></div>
                    <div class="kv"><dt>Margen</dt><dd class="text-emerald-700">{{ $producto->margen }}%</dd></div>
                    <div class="kv"><dt>Stock mínimo</dt><dd>{{ number_format($producto->stock_minimo, 2) }}</dd></div>
                    <div class="kv"><dt>Stock máximo</dt><dd>{{ number_format($producto->stock_maximo, 2) }}</dd></div>
                    <div class="kv"><dt>Unidad</dt><dd>{{ $producto->unidad_medida }}</dd></div>
                    <div class="kv"><dt>Ubicación</dt><dd>{{ $producto->ubicacion ?: '—' }}</dd></div>
                    <div class="kv"><dt>Lote</dt><dd>{{ $producto->lote ?: '—' }}</dd></div>
                    <div class="kv"><dt>Vencimiento</dt><dd>{{ $producto->fecha_vencimiento?->format('d/m/Y') ?: '—' }}</dd></div>
                    <div class="kv"><dt>Proveedor</dt><dd>{{ $producto->proveedor?->razon_social ?: '—' }}</dd></div>
                    <div class="kv"><dt>Código de barras</dt><dd class="font-mono">{{ $producto->codigo_barras ?: '—' }}</dd></div>
                </dl>
                @if($producto->descripcion)<p class="mt-4 pt-4 border-t border-slate-100 text-sm text-slate-600">{{ $producto->descripcion }}</p>@endif
            </div>
        </div>

        <div class="panel overflow-hidden">
            <div class="panel-head"><h3 class="panel-title">Movimientos de inventario</h3></div>
            <div class="overflow-x-auto">
            <table>
                <thead><tr><th class="text-left">Fecha</th><th class="text-left">Tipo</th><th class="text-left hide-mobile">Motivo</th><th class="text-right">Cantidad</th><th class="text-right">Stock final</th><th class="text-left hide-mobile">Usuario</th></tr></thead>
                <tbody>
                @forelse($movimientos as $m)
                    @php $tonos = ['entrada' => 'ok', 'salida' => 'bad', 'ajuste' => 'info', 'merma' => 'warn']; @endphp
                    <tr>
                        <td class="text-[13px] text-slate-600 whitespace-nowrap">{{ $m->fecha->format('d/m/Y H:i') }}</td>
                        <td><x-badge :tone="$tonos[$m->tipo] ?? 'neutral'">{{ ucfirst($m->tipo) }}</x-badge></td>
                        <td class="hide-mobile">{{ $m->motivo }}</td>
                        <td class="text-right font-semibold whitespace-nowrap {{ $m->tipo == 'entrada' ? 'text-emerald-700' : 'text-red-600' }}">{{ $m->tipo == 'entrada' ? '+' : '−' }}{{ rtrim(rtrim(number_format($m->cantidad, 2), '0'), '.') }}</td>
                        <td class="text-right font-semibold">{{ rtrim(rtrim(number_format($m->stock_nuevo, 2), '0'), '.') }}</td>
                        <td class="hide-mobile text-[13px] text-slate-600">{{ $m->user?->name }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6"><x-empty icon="history" title="Sin movimientos registrados" text="Las ventas, compras y ajustes de este producto aparecerán aquí." /></td></tr>
                @endforelse
                </tbody>
            </table>
            </div>
        </div>
    </div>
</div>
@endsection
