@extends('layouts.app')
@section('title', 'Promociones')
@section('header', 'Promociones')
@section('subtitle', 'Descuentos activos y programados')

@section('content')
@php $moneda = $empresaGlobal->moneda ?? 'S/'; @endphp

<div x-data="{ open: false, edit: null, dia(v) { return v ? String(v).substring(0, 10) : ''; } }" @keydown.escape.window="open = false">
<div class="panel p-3 mb-4 flex items-center justify-between gap-3">
    <p class="text-sm text-slate-600 px-2">{{ $promociones->total() }} {{ $promociones->total() == 1 ? 'promoción' : 'promociones' }}</p>
    <button @click="open = true; edit = null" class="btn btn-primary"><i class="fas fa-plus"></i>Nueva promoción</button>
</div>

@if($promociones->isEmpty())
    <div class="panel"><x-empty icon="percent" title="No hay promociones" text="Crea descuentos por producto o categoría para impulsar tus ventas." /></div>
@else
<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
    @foreach($promociones as $p)
        <div class="panel p-5 flex flex-col">
            <div class="flex items-start justify-between gap-3 mb-3">
                <span class="w-11 h-11 rounded-xl bg-slate-900 text-white grid place-items-center text-xl"><i class="fas fa-percent"></i></span>
                <x-badge :tone="$p->vigente ? 'ok' : 'neutral'">{{ $p->vigente ? 'Vigente' : 'Programada o vencida' }}</x-badge>
            </div>
            <h3 class="font-semibold text-slate-900">{{ $p->nombre }}</h3>
            <p class="text-[13px] text-slate-500 mt-0.5 mb-4">{{ $p->descripcion ?: 'Sin descripción' }}</p>
            <dl class="mb-4">
                <div class="kv"><dt>Tipo</dt><dd>{{ ucwords(str_replace('_', ' ', $p->tipo)) }}</dd></div>
                <div class="kv"><dt>Valor</dt><dd>{{ $p->tipo == 'descuento_porcentaje' ? $p->valor . '%' : $moneda . ' ' . number_format($p->valor, 2) }}</dd></div>
                @if($p->producto)<div class="kv"><dt>Producto</dt><dd>{{ $p->producto->nombre }}</dd></div>@endif
                @if($p->categoria)<div class="kv"><dt>Categoría</dt><dd>{{ $p->categoria->nombre }}</dd></div>@endif
                <div class="kv"><dt>Vigencia</dt><dd>{{ $p->fecha_inicio->format('d/m/Y') }} – {{ $p->fecha_fin->format('d/m/Y') }}</dd></div>
            </dl>
            <div class="flex gap-2 mt-auto">
                <button @click="edit = {{ $p->toJson() }}; open = true" class="btn btn-secondary btn-sm flex-1"><i class="fas fa-edit"></i>Editar</button>
                <form method="POST" action="{{ route('promociones.destroy', $p->id) }}" class="flex-1" onsubmit="return confirm('¿Eliminar esta promoción?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-secondary btn-sm w-full hover:!text-red-600 hover:!bg-red-50"><i class="fas fa-trash"></i>Eliminar</button>
                </form>
            </div>
        </div>
    @endforeach
</div>
<div class="mt-4">{{ $promociones->links() }}</div>
@endif

<div x-show="open" x-cloak class="modal-back" style="display:none;" role="dialog" aria-modal="true">
    <div class="modal-box max-h-[92vh] overflow-y-auto" @click.outside="open = false">
        <div class="flex items-center justify-between mb-5">
            <h3 class="text-lg font-semibold text-slate-900" x-text="edit ? 'Editar promoción' : 'Nueva promoción'"></h3>
            <button type="button" @click="open = false" class="btn-icon" aria-label="Cerrar"><i class="fas fa-times"></i></button>
        </div>
        <form :action="edit ? '{{ url('promociones') }}/' + edit.id : '{{ route('promociones.store') }}'" method="POST" class="space-y-4">
            @csrf
            <template x-if="edit"><input type="hidden" name="_method" value="PUT"></template>
            <div><label class="field-label">Nombre <span class="text-red-500">*</span></label><input name="nombre" :value="edit?.nombre || ''" required class="input"></div>
            <div><label class="field-label">Descripción</label><textarea name="descripcion" rows="2" class="input" x-text="edit?.descripcion || ''"></textarea></div>
            <div class="grid grid-cols-2 gap-4">
                <div><label class="field-label">Tipo</label>
                    <select name="tipo" class="input">
                        @foreach(['descuento_porcentaje'=>'Descuento %','descuento_fijo'=>'Descuento fijo','2x1'=>'2x1','3x2'=>'3x2','precio_especial'=>'Precio especial'] as $v => $etq)
                            <option value="{{ $v }}" x-bind:selected="edit?.tipo === '{{ $v }}'">{{ $etq }}</option>
                        @endforeach
                    </select>
                </div>
                <div><label class="field-label">Valor</label><input type="number" step="0.01" name="valor" :value="edit?.valor ?? 0" required class="input"></div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div><label class="field-label">Producto <span class="text-slate-400 font-normal">(opcional)</span></label>
                    <select name="producto_id" class="input">
                        <option value="">Cualquiera</option>
                        @foreach($productos as $p)<option value="{{ $p->id }}" x-bind:selected="edit?.producto_id === {{ $p->id }}">{{ $p->nombre }}</option>@endforeach
                    </select>
                </div>
                <div><label class="field-label">Categoría <span class="text-slate-400 font-normal">(opcional)</span></label>
                    <select name="categoria_id" class="input">
                        <option value="">Cualquiera</option>
                        @foreach($categorias as $c)<option value="{{ $c->id }}" x-bind:selected="edit?.categoria_id === {{ $c->id }}">{{ $c->nombre }}</option>@endforeach
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-3 gap-4">
                <div><label class="field-label">Desde</label><input type="date" name="fecha_inicio" :value="dia(edit?.fecha_inicio) || '{{ now()->toDateString() }}'" required class="input"></div>
                <div><label class="field-label">Hasta</label><input type="date" name="fecha_fin" :value="dia(edit?.fecha_fin) || '{{ now()->addDays(30)->toDateString() }}'" required class="input"></div>
                <div><label class="field-label">Cant. mín.</label><input type="number" name="cantidad_minima" :value="edit?.cantidad_minima || 1" class="input"></div>
            </div>
            <template x-if="edit"><label class="flex items-center gap-2 text-sm"><input type="hidden" name="activo" value="0"><input type="checkbox" name="activo" value="1" :checked="edit?.activo"> Promoción activa</label></template>
            <div class="flex gap-3 pt-2">
                <button type="button" @click="open = false" class="btn btn-secondary flex-1">Cancelar</button>
                <button type="submit" class="btn btn-primary flex-1">Guardar</button>
            </div>
        </form>
    </div>
</div>
</div>
@endsection
