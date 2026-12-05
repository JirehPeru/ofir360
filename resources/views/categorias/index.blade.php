@extends('layouts.app')
@section('title', 'Categorías')
@section('header', 'Categorías')
@section('subtitle', 'Organiza tus productos por familia')

@section('content')
<div x-data="{ open: false, edit: null }" @keydown.escape.window="open = false">

<div class="panel p-3 mb-4 flex items-center justify-between gap-3">
    <p class="text-sm text-slate-600 px-2">{{ $categorias->total() }} {{ $categorias->total() == 1 ? 'categoría' : 'categorías' }}</p>
    <button @click="open = true; edit = null" class="btn btn-primary"><i class="fas fa-plus"></i>Nueva categoría</button>
</div>

@if($categorias->isEmpty())
    <div class="panel"><x-empty icon="tags" title="Aún no hay categorías" text="Crea categorías para ordenar el catálogo y filtrar rápido en el punto de venta." /></div>
@else
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
    @foreach($categorias as $c)
        <div class="panel p-5">
            <div class="flex items-start justify-between mb-4">
                <span class="w-11 h-11 rounded-xl grid place-items-center text-xl" style="background:{{ $c->color }}1a;color:{{ $c->color }}"><i class="fas fa-{{ $c->icono ?: 'cube' }}"></i></span>
                <div class="flex">
                    <button @click="edit = {{ $c->toJson() }}; open = true" class="btn-icon" aria-label="Editar categoría"><i class="fas fa-edit"></i></button>
                    <form method="POST" action="{{ route('categorias.destroy', $c->id) }}" class="inline" onsubmit="return confirm('¿Eliminar la categoría {{ addslashes($c->nombre) }}?')">
                        @csrf @method('DELETE')
                        <button class="btn-icon btn-icon-danger" aria-label="Eliminar categoría"><i class="fas fa-trash"></i></button>
                    </form>
                </div>
            </div>
            <h3 class="font-semibold text-slate-900">{{ $c->nombre }}</h3>
            <p class="text-[13px] text-slate-500 mt-0.5 line-clamp-2 min-h-[2.4em]">{{ $c->descripcion ?: 'Sin descripción' }}</p>
            <div class="flex items-center gap-2 mt-3">
                <x-badge><i class="fas fa-box"></i>{{ $c->productos_count }} {{ $c->productos_count == 1 ? 'producto' : 'productos' }}</x-badge>
                @if(!$c->activo)<x-badge tone="bad">Inactiva</x-badge>@endif
            </div>
        </div>
    @endforeach
</div>
<div class="mt-4">{{ $categorias->links() }}</div>
@endif

<div x-show="open" x-cloak class="modal-back" style="display:none;" role="dialog" aria-modal="true">
    <div class="modal-box !max-w-md" @click.outside="open = false">
        <div class="flex items-center justify-between mb-5">
            <h3 class="text-lg font-semibold text-slate-900" x-text="edit ? 'Editar categoría' : 'Nueva categoría'"></h3>
            <button type="button" @click="open = false" class="btn-icon" aria-label="Cerrar"><i class="fas fa-times"></i></button>
        </div>
        <form :action="edit ? '{{ url('categorias') }}/' + edit.id : '{{ route('categorias.store') }}'" method="POST" class="space-y-4">
            @csrf
            <template x-if="edit"><input type="hidden" name="_method" value="PUT"></template>
            <div><label class="field-label">Nombre <span class="text-red-500">*</span></label><input type="text" name="nombre" :value="edit?.nombre || ''" required class="input"></div>
            <div><label class="field-label">Descripción</label><input type="text" name="descripcion" :value="edit?.descripcion || ''" class="input"></div>
            <div class="grid grid-cols-2 gap-4">
                <div><label class="field-label">Color</label><input type="color" name="color" :value="edit?.color || '#0f7a5c'" class="input !p-1 h-10"></div>
                <div><label class="field-label">Ícono</label>
                    <select name="icono" class="input">
                        @foreach(['cube'=>'Caja','apple-alt'=>'Fruta','bread-slice'=>'Panadería','wine-bottle'=>'Bebidas','candy-cane'=>'Dulces','cookie'=>'Galletas','cheese'=>'Lácteos','fish'=>'Pescado','drumstick-bite'=>'Carnes','ice-cream'=>'Helados','pizza-slice'=>'Comida','soap'=>'Limpieza','tshirt'=>'Ropa','baby'=>'Bebés','paw'=>'Mascotas'] as $i => $etq)
                            <option value="{{ $i }}" x-bind:selected="edit?.icono === '{{ $i }}'">{{ $etq }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <template x-if="edit"><label class="flex items-center gap-2 text-sm"><input type="hidden" name="activo" value="0"><input type="checkbox" name="activo" value="1" :checked="edit?.activo"> Categoría activa</label></template>
            <div class="flex gap-3 pt-2">
                <button type="button" @click="open = false" class="btn btn-secondary flex-1">Cancelar</button>
                <button type="submit" class="btn btn-primary flex-1">Guardar</button>
            </div>
        </form>
    </div>
</div>
</div>
@endsection
