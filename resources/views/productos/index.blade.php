@extends('layouts.app')
@section('title', 'Productos')
@section('header', 'Productos')
@section('subtitle', 'Catálogo, precios y existencias')

@section('content')
@php $moneda = $empresaGlobal->moneda ?? 'S/'; @endphp

<div class="panel p-3 mb-4 flex flex-wrap items-center justify-between gap-3">
    <form method="GET" class="flex flex-wrap flex-1 gap-2 min-w-0">
        <div class="relative flex-1 basis-full sm:basis-64 min-w-0">
            <i class="fas fa-search absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400"></i>
            <input name="buscar" value="{{ request('buscar') }}" placeholder="Buscar por nombre o código" class="input pl-10" aria-label="Buscar producto">
        </div>
        <select name="categoria_id" class="input w-auto" onchange="this.form.submit()" aria-label="Categoría">
            <option value="">Todas las categorías</option>
            @foreach($categorias as $c)<option value="{{ $c->id }}" @selected(request('categoria_id') == $c->id)>{{ $c->nombre }}</option>@endforeach
        </select>
        <select name="estado" class="input w-auto" onchange="this.form.submit()" aria-label="Estado">
            <option value="">Todos</option>
            <option value="activo" @selected(request('estado')=='activo')>Activos</option>
            <option value="inactivo" @selected(request('estado')=='inactivo')>Inactivos</option>
            <option value="stock_bajo" @selected(request('estado')=='stock_bajo')>Stock bajo</option>
        </select>
        <button class="btn btn-dark" aria-label="Buscar"><i class="fas fa-search"></i></button>
        @if(request()->hasAny(['buscar','categoria_id','estado']))<a href="{{ route('productos.index') }}" class="btn btn-ghost">Limpiar</a>@endif
    </form>
    <a href="{{ route('productos.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i>Nuevo producto</a>
</div>

<div class="panel overflow-hidden">
    <div class="overflow-x-auto">
    <table>
        <thead><tr>
            <th class="text-left">Producto</th><th class="text-left hide-mobile">Categoría</th>
            <th class="text-right">Precio</th><th class="text-right">Stock</th>
            <th class="text-center hide-mobile">Estado</th><th></th>
        </tr></thead>
        <tbody>
        @forelse($productos as $p)
            <tr>
                <td>
                    <div class="flex items-center gap-3">
                        <x-product-image :producto="$p" size="sm" />
                        <div class="min-w-0">
                            <a href="{{ route('productos.show', $p->id) }}" class="font-medium text-slate-900 hover:text-emerald-700">{{ $p->nombre }}</a>
                            <p class="text-xs text-slate-500 font-mono">{{ $p->codigo }}</p>
                        </div>
                    </div>
                </td>
                <td class="hide-mobile">@if($p->categoria)<x-badge>{{ $p->categoria->nombre }}</x-badge>@else<span class="text-slate-400 text-sm">—</span>@endif</td>
                <td class="text-right whitespace-nowrap">
                    <p class="font-semibold text-slate-900">{{ $moneda }} {{ number_format($p->precio_venta, 2) }}</p>
                    <p class="text-xs text-slate-400">Costo {{ $moneda }} {{ number_format($p->precio_compra, 2) }}</p>
                </td>
                <td class="text-right whitespace-nowrap">
                    <p class="font-semibold {{ $p->stock_bajo ? 'text-amber-600' : 'text-slate-900' }}">{{ rtrim(rtrim(number_format($p->stock, 2), '0'), '.') }}</p>
                    <p class="text-xs text-slate-500">{{ $p->unidad_medida }}</p>
                </td>
                <td class="text-center hide-mobile">
                    @if(!$p->activo)<x-badge>Inactivo</x-badge>
                    @elseif($p->stock_bajo)<x-badge tone="warn">Stock bajo</x-badge>
                    @else<x-badge tone="ok">Activo</x-badge>@endif
                </td>
                <td class="text-right whitespace-nowrap">
                    <a href="{{ route('productos.show', $p->id) }}" class="btn-icon" title="Ver" aria-label="Ver producto"><i class="fas fa-eye"></i></a>
                    <a href="{{ route('productos.edit', $p->id) }}" class="btn-icon" title="Editar" aria-label="Editar producto"><i class="fas fa-edit"></i></a>
                    <form method="POST" action="{{ route('productos.destroy', $p->id) }}" class="inline" onsubmit="return confirm('¿Desactivar este producto? Dejará de aparecer en el punto de venta.')">
                        @csrf @method('DELETE')
                        <button class="btn-icon btn-icon-danger" title="Desactivar" aria-label="Desactivar producto"><i class="fas fa-trash"></i></button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="6"><x-empty icon="box-open" title="No se encontraron productos" text="Cambia los filtros o agrega un producto nuevo."><a href="{{ route('productos.create') }}" class="btn btn-primary mt-4"><i class="fas fa-plus"></i>Nuevo producto</a></x-empty></td></tr>
        @endforelse
        </tbody>
    </table>
    </div>
    {{ $productos->withQueryString()->links() }}
</div>
@endsection
