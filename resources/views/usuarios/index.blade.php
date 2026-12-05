@extends('layouts.app')
@section('title', 'Usuarios')
@section('header', 'Usuarios')
@section('subtitle', 'Quién puede entrar al sistema y con qué rol')

@section('content')
<div x-data="{ open: false, edit: null }" @keydown.escape.window="open = false">
<div class="panel p-3 mb-4 flex flex-wrap items-center justify-between gap-3">
    <form method="GET" class="flex gap-2 flex-1 max-w-xl">
        <div class="relative flex-1">
            <i class="fas fa-search absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400"></i>
            <input name="buscar" value="{{ request('buscar') }}" placeholder="Buscar por nombre, usuario o correo" class="input pl-10" aria-label="Buscar usuario">
        </div>
        <button class="btn btn-dark" aria-label="Buscar"><i class="fas fa-search"></i></button>
    </form>
    <div class="flex gap-2">
        <a href="{{ route('usuarios.roles') }}" class="btn btn-secondary"><i class="fas fa-user-tag"></i>Roles y permisos</a>
        <button @click="open = true; edit = null" class="btn btn-primary"><i class="fas fa-user-plus"></i>Nuevo usuario</button>
    </div>
</div>

<div class="panel overflow-hidden">
    <div class="overflow-x-auto">
    <table>
        <thead><tr>
            <th class="text-left">Usuario</th><th class="text-left">Rol</th><th class="text-left hide-mobile">Contacto</th>
            <th class="text-center">Estado</th><th></th>
        </tr></thead>
        <tbody>
        @forelse($usuarios as $u)
            <tr>
                <td>
                    <div class="flex items-center gap-3">
                        <span class="avatar flex-shrink-0">{{ strtoupper(mb_substr($u->name, 0, 1)) }}</span>
                        <div class="min-w-0">
                            <p class="font-medium text-slate-900 truncate">{{ $u->name }}</p>
                            <p class="text-xs text-slate-500">{{ '@' . $u->username }}</p>
                        </div>
                    </div>
                </td>
                <td>@if($u->role)<x-badge tone="info">{{ $u->role->nombre }}</x-badge>@else<span class="text-slate-400">—</span>@endif</td>
                <td class="hide-mobile text-[13px]">
                    <p class="text-slate-700">{{ $u->email }}</p>
                    @if($u->telefono)<p class="text-slate-500">{{ $u->telefono }}</p>@endif
                </td>
                <td class="text-center"><x-badge :tone="$u->activo ? 'ok' : 'bad'">{{ $u->activo ? 'Activo' : 'Inactivo' }}</x-badge></td>
                <td class="text-right whitespace-nowrap">
                    <button @click="edit = {{ $u->toJson() }}; open = true" class="btn-icon" aria-label="Editar usuario"><i class="fas fa-edit"></i></button>
                    <form method="POST" action="{{ route('usuarios.destroy', $u->id) }}" class="inline" onsubmit="return confirm('¿Desactivar a {{ addslashes($u->name) }}?')">
                        @csrf @method('DELETE')
                        <button class="btn-icon btn-icon-danger" aria-label="Desactivar usuario"><i class="fas fa-user-slash"></i></button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5"><x-empty icon="users" title="No hay usuarios" /></td></tr>
        @endforelse
        </tbody>
    </table>
    </div>
    {{ $usuarios->withQueryString()->links() }}
</div>

<div x-show="open" x-cloak class="modal-back" style="display:none;" role="dialog" aria-modal="true">
    <div class="modal-box !max-w-md max-h-[92vh] overflow-y-auto" @click.outside="open = false">
        <div class="flex items-center justify-between mb-5">
            <h3 class="text-lg font-semibold text-slate-900" x-text="edit ? 'Editar usuario' : 'Nuevo usuario'"></h3>
            <button type="button" @click="open = false" class="btn-icon" aria-label="Cerrar"><i class="fas fa-times"></i></button>
        </div>
        <form :action="edit ? '{{ url('usuarios') }}/' + edit.id : '{{ route('usuarios.store') }}'" method="POST" class="space-y-4" autocomplete="off">
            @csrf
            <template x-if="edit"><input type="hidden" name="_method" value="PUT"></template>
            <div><label class="field-label">Nombre completo <span class="text-red-500">*</span></label><input name="name" :value="edit?.name || ''" required class="input"></div>
            <div class="grid grid-cols-2 gap-4">
                <div><label class="field-label">Usuario <span class="text-red-500">*</span></label><input name="username" :value="edit?.username || ''" required class="input"></div>
                <div><label class="field-label">Teléfono</label><input name="telefono" :value="edit?.telefono || ''" class="input"></div>
            </div>
            <div><label class="field-label">Correo <span class="text-red-500">*</span></label><input name="email" type="email" :value="edit?.email || ''" required class="input"></div>
            <div><label class="field-label">Rol <span class="text-red-500">*</span></label>
                <select name="role_id" required class="input">
                    @foreach($roles as $r)<option value="{{ $r->id }}" x-bind:selected="edit?.role_id === {{ $r->id }}">{{ $r->nombre }}</option>@endforeach
                </select>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div><label class="field-label" x-text="edit ? 'Nueva contraseña' : 'Contraseña *'"></label><input type="password" name="password" :required="!edit" autocomplete="new-password" class="input"></div>
                <div><label class="field-label">Confirmar</label><input type="password" name="password_confirmation" autocomplete="new-password" class="input"></div>
            </div>
            <p class="field-help -mt-2" x-show="edit">Déjala en blanco para conservar la contraseña actual.</p>
            <template x-if="edit"><label class="flex items-center gap-2 text-sm"><input type="hidden" name="activo" value="0"><input type="checkbox" name="activo" value="1" :checked="edit?.activo"> Usuario activo</label></template>
            <div class="flex gap-3 pt-2">
                <button type="button" @click="open = false" class="btn btn-secondary flex-1">Cancelar</button>
                <button type="submit" class="btn btn-primary flex-1">Guardar</button>
            </div>
        </form>
    </div>
</div>
</div>
@endsection
