@php $c = $cliente ?? null; @endphp
<div class="space-y-5 max-w-4xl">
    <div class="panel">
        <div class="panel-head"><h3 class="panel-title">Identificación</h3></div>
        <div class="panel-body grid grid-cols-1 md:grid-cols-2 gap-4">
            <x-field label="Código" name="codigo" :value="$c->codigo ?? $codigo ?? ''" required />
            <div>
                <label class="field-label" for="f-tipo_documento">Tipo de documento</label>
                <select id="f-tipo_documento" name="tipo_documento" class="input">
                    @foreach(['DNI' => 'DNI', 'RUC' => 'RUC', 'CE' => 'Carné de extranjería', 'PASAPORTE' => 'Pasaporte'] as $v => $e)
                        <option value="{{ $v }}" @selected(old('tipo_documento', $c->tipo_documento ?? 'DNI') == $v)>{{ $e }}</option>
                    @endforeach
                </select>
            </div>
            <x-field label="N.º de documento" name="documento" :value="$c->documento ?? ''" />
            <x-field label="Nombres" name="nombres" :value="$c->nombres ?? ''" required />
            <x-field label="Apellidos" name="apellidos" :value="$c->apellidos ?? ''" />
            <x-field label="Razón social" name="razon_social" :value="$c->razon_social ?? ''" help="Solo si el cliente es una empresa." />
        </div>
    </div>

    <div class="panel">
        <div class="panel-head"><h3 class="panel-title">Contacto</h3></div>
        <div class="panel-body grid grid-cols-1 md:grid-cols-2 gap-4">
            <x-field label="Teléfono" name="telefono" :value="$c->telefono ?? ''" />
            <x-field label="Correo electrónico" name="email" type="email" :value="$c->email ?? ''" />
            <x-field class="md:col-span-2" label="Dirección" name="direccion" :value="$c->direccion ?? ''" />
            <x-field label="Ciudad" name="ciudad" :value="$c->ciudad ?? ''" />
            @unless($c)
                <x-field label="Fecha de nacimiento" name="fecha_nacimiento" type="date" />
                <div>
                    <label class="field-label" for="f-genero">Género</label>
                    <select id="f-genero" name="genero" class="input"><option value="">Sin especificar</option><option value="M">Masculino</option><option value="F">Femenino</option><option value="O">Otro</option></select>
                </div>
            @endunless
        </div>
    </div>

    <div class="panel">
        <div class="panel-head"><h3 class="panel-title">Condiciones comerciales</h3></div>
        <div class="panel-body grid grid-cols-1 md:grid-cols-2 gap-4">
            <x-field label="Límite de crédito" name="credito_limite" type="number" step="0.01" min="0" :value="$c->credito_limite ?? 0" />
            <x-field class="md:col-span-2" label="Observaciones" name="observaciones" type="textarea" :value="$c->observaciones ?? ''" />
            @if($c)<label class="md:col-span-2 flex items-center gap-2 text-sm"><input type="hidden" name="activo" value="0"><input type="checkbox" name="activo" value="1" @checked(old('activo', $c->activo))> Cliente activo</label>@endif
        </div>
    </div>

    <div class="flex flex-wrap gap-3 justify-end">
        <a href="{{ $c ? route('clientes.show', $c->id) : route('clientes.index') }}" class="btn btn-secondary">Cancelar</a>
        <button class="btn btn-primary"><i class="fas fa-save"></i>{{ $c ? 'Guardar cambios' : 'Guardar cliente' }}</button>
    </div>
</div>
