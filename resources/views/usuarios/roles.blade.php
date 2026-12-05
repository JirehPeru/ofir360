@extends('layouts.app')
@section('title', 'Roles')
@section('header', 'Roles y permisos')
@section('subtitle', 'Define qué puede hacer cada tipo de usuario')

@section('content')
@php
$permisosDisponibles = [
    'productos' => 'Productos', 'ventas' => 'Ventas', 'compras' => 'Compras',
    'clientes' => 'Clientes', 'proveedores' => 'Proveedores', 'caja' => 'Caja',
    'promociones' => 'Promociones', 'reportes' => 'Reportes', 'configuracion' => 'Configuración',
    'usuarios' => 'Usuarios', 'backup' => 'Copias de seguridad',
];
@endphp

<div x-data="{ open: false, edit: null, permisosDisp: @js($permisosDisponibles) }" @keydown.escape.window="open = false">
<div class="panel p-3 mb-4 flex items-center justify-between gap-3">
    <a href="{{ route('usuarios.index') }}" class="btn btn-ghost"><i class="fas fa-arrow-left"></i>Usuarios</a>
    <button @click="open = true; edit = null" class="btn btn-primary"><i class="fas fa-plus"></i>Nuevo rol</button>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
    @foreach($roles as $r)
        <div class="panel p-5">
            <div class="flex items-start justify-between mb-3">
                <span class="w-11 h-11 rounded-xl bg-slate-100 text-slate-600 grid place-items-center text-xl"><i class="fas fa-user-tag"></i></span>
                <button @click="edit = {{ $r->toJson() }}; open = true" class="btn-icon" aria-label="Editar rol"><i class="fas fa-edit"></i></button>
            </div>
            <h3 class="font-semibold text-slate-900">{{ $r->nombre }}</h3>
            <p class="text-[13px] text-slate-500 mt-0.5 mb-3">{{ $r->descripcion ?? 'Sin descripción' }}</p>
            <div class="flex flex-wrap gap-1.5 mb-4">
                @forelse($r->permisos ?? [] as $p)
                    <x-badge>{{ $p === '*' ? 'Acceso total' : ($permisosDisponibles[$p] ?? $p) }}</x-badge>
                @empty
                    <span class="text-xs text-slate-400">Sin permisos</span>
                @endforelse
            </div>
            <p class="text-xs text-slate-500 flex items-center gap-1.5"><i class="fas fa-users"></i>{{ $r->users_count }} {{ $r->users_count == 1 ? 'usuario' : 'usuarios' }}</p>
        </div>
    @endforeach
</div>

<div x-show="open" x-cloak class="modal-back" style="display:none;" role="dialog" aria-modal="true">
    <div class="modal-box" @click.outside="open = false">
        <div class="flex items-center justify-between mb-5">
            <h3 class="text-lg font-semibold text-slate-900" x-text="edit ? 'Editar rol' : 'Nuevo rol'"></h3>
            <button type="button" @click="open = false" class="btn-icon" aria-label="Cerrar"><i class="fas fa-times"></i></button>
        </div>
        <form :action="edit ? '{{ url('roles') }}/' + edit.id : '{{ route('roles.store') }}'" method="POST" class="space-y-4">
            @csrf
            <template x-if="edit"><input type="hidden" name="_method" value="PUT"></template>
            <div><label class="field-label">Nombre del rol <span class="text-red-500">*</span></label><input name="nombre" :value="edit?.nombre || ''" required class="input"></div>
            <div><label class="field-label">Descripción</label><input name="descripcion" :value="edit?.descripcion || ''" class="input"></div>
            <div>
                <label class="field-label">Permisos</label>
                <div class="grid grid-cols-2 gap-1.5 max-h-64 overflow-y-auto border border-slate-200 rounded-lg p-2">
                    <template x-for="(label, key) in permisosDisp" :key="key">
                        <label class="flex items-center gap-2.5 px-2 py-2 hover:bg-slate-50 rounded-md cursor-pointer text-sm">
                            <input type="checkbox" name="permisos[]" :value="key" x-bind:checked="edit?.permisos?.includes(key) || edit?.permisos?.includes('*')">
                            <span x-text="label"></span>
                        </label>
                    </template>
                </div>
            </div>
            <template x-if="edit"><label class="flex items-center gap-2 text-sm"><input type="hidden" name="activo" value="0"><input type="checkbox" name="activo" value="1" :checked="edit?.activo"> Rol activo</label></template>
            <div class="flex gap-3 pt-2">
                <button type="button" @click="open = false" class="btn btn-secondary flex-1">Cancelar</button>
                <button type="submit" class="btn btn-primary flex-1">Guardar</button>
            </div>
        </form>
    </div>
</div>
</div>
@endsection
