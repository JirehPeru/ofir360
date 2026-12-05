@extends('layouts.app')
@section('title', 'Copias de seguridad')
@section('header', 'Copias de seguridad')
@section('subtitle', 'Respalda, restaura y reinicia la base de datos')

@section('content')
<div x-data="{ reset:false, restore:null, del:null }" @keydown.escape.window="reset=false; restore=null; del=null">

<div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-4">
    <div class="panel">
        <div class="panel-head"><div><h3 class="panel-title">Crear copia</h3><p class="panel-sub">Copia completa de la base de datos</p></div><span class="w-9 h-9 rounded-lg bg-emerald-50 text-emerald-700 grid place-items-center"><i class="fas fa-download"></i></span></div>
        <form method="POST" action="{{ route('backup.crear') }}" class="panel-body space-y-3">
            @csrf
            <input type="text" name="nombre" placeholder="Nombre (opcional)" class="input" aria-label="Nombre">
            <textarea name="observaciones" placeholder="Observaciones" rows="2" class="input" aria-label="Observaciones"></textarea>
            <button class="btn btn-primary w-full"><i class="fas fa-download"></i>Crear copia ahora</button>
        </form>
    </div>

    <div class="panel">
        <div class="panel-head"><div><h3 class="panel-title">Restaurar desde archivo</h3><p class="panel-sub">Sube un archivo .sql</p></div><span class="w-9 h-9 rounded-lg bg-slate-100 text-slate-600 grid place-items-center"><i class="fas fa-upload"></i></span></div>
        <form method="POST" action="{{ route('backup.restaurar-archivo') }}" enctype="multipart/form-data" class="panel-body space-y-3">
            @csrf
            <input type="file" name="archivo" accept=".sql" required class="input !h-auto" aria-label="Archivo SQL">
            <p class="field-help">Reemplaza todos los datos actuales.</p>
            <button class="btn btn-secondary w-full" onclick="return confirm('Esta acción reemplazará TODOS los datos actuales. ¿Continuar?')"><i class="fas fa-upload"></i>Restaurar sistema</button>
        </form>
    </div>

    <div class="panel !border-red-200">
        <div class="panel-head"><div><h3 class="panel-title text-red-700">Reiniciar sistema</h3><p class="panel-sub">Borra los datos operativos</p></div><span class="w-9 h-9 rounded-lg bg-red-50 text-red-700 grid place-items-center"><i class="fas fa-exclamation-triangle"></i></span></div>
        <div class="panel-body">
            <p class="text-[13px] text-slate-600 mb-3">Útil para entregar el sistema a un negocio nuevo. Se genera una copia automática antes de borrar.</p>
            <button type="button" @click="reset=true" class="btn btn-danger w-full"><i class="fas fa-trash-alt"></i>Reiniciar sistema</button>
        </div>
    </div>
</div>

<div class="panel overflow-hidden">
    <div class="panel-head"><h3 class="panel-title">Historial de copias</h3></div>
    <div class="overflow-x-auto">
    <table>
        <thead><tr><th class="text-left">Nombre</th><th class="text-left hide-mobile">Archivo</th><th class="text-left">Tamaño</th><th class="text-left hide-mobile">Tipo</th><th class="text-left hide-mobile">Usuario</th><th class="text-left">Fecha</th><th class="text-right"></th></tr></thead>
        <tbody>
        @forelse($backups as $b)
            <tr>
                <td class="font-medium text-slate-900">{{ $b->nombre }}</td>
                <td class="hide-mobile font-mono text-xs text-slate-500">{{ $b->archivo }}</td>
                <td class="whitespace-nowrap">{{ $b->tamano_formateado }}</td>
                <td class="hide-mobile"><x-badge :tone="$b->tipo == 'manual' ? 'info' : 'neutral'">{{ ucfirst($b->tipo) }}</x-badge></td>
                <td class="hide-mobile text-slate-600">{{ $b->user?->name ?? '—' }}</td>
                <td class="whitespace-nowrap text-slate-600">{{ $b->created_at->format('d/m/Y H:i') }}</td>
                <td class="text-right whitespace-nowrap">
                    <a href="{{ route('backup.descargar', $b->id) }}" class="btn-icon" title="Descargar" aria-label="Descargar"><i class="fas fa-download"></i></a>
                    <button type="button" class="btn-icon" title="Restaurar" aria-label="Restaurar" @click="restore = {{ $b->id }}"><i class="fas fa-undo"></i></button>
                    <button type="button" class="btn-icon btn-icon-danger" title="Eliminar" aria-label="Eliminar" @click="del = {{ $b->id }}"><i class="fas fa-trash"></i></button>
                </td>
            </tr>
        @empty
            <tr><td colspan="7"><x-empty icon="database" title="Aún no hay copias" text="Crea la primera copia de seguridad con el formulario de arriba." /></td></tr>
        @endforelse
        </tbody>
    </table>
    </div>
    {{ $backups->links() }}
</div>

{{-- Restaurar copia --}}
<div class="modal-back" x-show="restore !== null" x-cloak style="display:none" @click.self="restore=null">
    <div class="modal-box max-w-md">
        <div class="panel-head"><h3 class="panel-title">Restaurar copia</h3><button class="btn-icon" @click="restore=null" aria-label="Cerrar"><i class="fas fa-times"></i></button></div>
        <form method="POST" action="{{ route('backup.restaurar') }}" class="panel-body space-y-4">
            @csrf
            <input type="hidden" name="backup_id" :value="restore">
            <p class="text-sm text-slate-600">Se reemplazarán <strong>todos los datos actuales</strong> por los de esta copia. Esta acción no se puede deshacer.</p>
            <div class="flex justify-end gap-2"><button type="button" class="btn btn-secondary" @click="restore=null">Cancelar</button><button class="btn btn-primary">Restaurar</button></div>
        </form>
    </div>
</div>

{{-- Eliminar copia --}}
<div class="modal-back" x-show="del !== null" x-cloak style="display:none" @click.self="del=null">
    <div class="modal-box max-w-md">
        <div class="panel-head"><h3 class="panel-title">Eliminar copia</h3><button class="btn-icon" @click="del=null" aria-label="Cerrar"><i class="fas fa-times"></i></button></div>
        <form method="POST" :action="'{{ url('backup') }}/' + del" class="panel-body space-y-4">
            @csrf @method('DELETE')
            <p class="text-sm text-slate-600">¿Eliminar esta copia de seguridad? El archivo se borrará del servidor.</p>
            <div class="flex justify-end gap-2"><button type="button" class="btn btn-secondary" @click="del=null">Cancelar</button><button class="btn btn-danger">Eliminar</button></div>
        </form>
    </div>
</div>

{{-- Reiniciar sistema --}}
<div class="modal-back" x-show="reset" x-cloak style="display:none" @click.self="reset=false">
    <div class="modal-box max-w-md">
        <div class="panel-head"><h3 class="panel-title text-red-700">Acción irreversible</h3><button class="btn-icon" @click="reset=false" aria-label="Cerrar"><i class="fas fa-times"></i></button></div>
        <form method="POST" action="{{ route('backup.resetear') }}" class="panel-body space-y-4">
            @csrf
            <p class="text-sm text-slate-600">Se eliminarán ventas, compras, productos, clientes y demás datos operativos. Se conservan usuarios y configuración, y se crea una copia automática antes de proceder.</p>
            <div><label class="field-label">Escribe <code class="bg-red-50 text-red-700 px-1.5 py-0.5 rounded">RESETEAR</code> para confirmar</label><input name="confirmacion" required class="input" autocomplete="off"></div>
            <div><label class="field-label">Tu contraseña</label><input type="password" name="password" required class="input" autocomplete="current-password"></div>
            <div class="flex justify-end gap-2"><button type="button" class="btn btn-secondary" @click="reset=false">Cancelar</button><button class="btn btn-danger">Reiniciar sistema</button></div>
        </form>
    </div>
</div>
</div>
@endsection
