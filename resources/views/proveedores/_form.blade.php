@php $p = $proveedor ?? null; @endphp
<div class="space-y-5 max-w-4xl">
    <div class="panel">
        <div class="panel-head"><h3 class="panel-title">Datos del proveedor</h3></div>
        <div class="panel-body grid grid-cols-1 md:grid-cols-2 gap-4">
            <x-field label="Código" name="codigo" :value="$p->codigo ?? $codigo ?? ''" required />
            <x-field label="RUC / NIT" name="ruc_nit" :value="$p->ruc_nit ?? ''" />
            <x-field class="md:col-span-2" label="Razón social" name="razon_social" :value="$p->razon_social ?? ''" required />
            <x-field class="md:col-span-2" label="Nombre comercial" name="nombre_comercial" :value="$p->nombre_comercial ?? ''" />
        </div>
    </div>
    <div class="panel">
        <div class="panel-head"><h3 class="panel-title">Contacto</h3></div>
        <div class="panel-body grid grid-cols-1 md:grid-cols-2 gap-4">
            <x-field label="Persona de contacto" name="contacto" :value="$p->contacto ?? ''" />
            <x-field label="Teléfono" name="telefono" :value="$p->telefono ?? ''" />
            <x-field label="Correo electrónico" name="email" type="email" :value="$p->email ?? ''" />
            <x-field label="Dirección" name="direccion" :value="$p->direccion ?? ''" />
            <x-field class="md:col-span-2" label="Observaciones" name="observaciones" type="textarea" :value="$p->observaciones ?? ''" />
            @if($p)<label class="md:col-span-2 flex items-center gap-2 text-sm"><input type="hidden" name="activo" value="0"><input type="checkbox" name="activo" value="1" @checked(old('activo', $p->activo))> Proveedor activo</label>@endif
        </div>
    </div>
    <div class="flex flex-wrap gap-3 justify-end">
        <a href="{{ $p ? route('proveedores.show', $p->id) : route('proveedores.index') }}" class="btn btn-secondary">Cancelar</a>
        <button class="btn btn-primary"><i class="fas fa-save"></i>{{ $p ? 'Guardar cambios' : 'Guardar proveedor' }}</button>
    </div>
</div>
