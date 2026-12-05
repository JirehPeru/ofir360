@php $p = $producto ?? null; $editando = (bool) $p; @endphp
<div class="grid grid-cols-1 lg:grid-cols-3 gap-5 items-start">
    <div class="lg:col-span-2 space-y-5">
        <div class="panel">
            <div class="panel-head"><h3 class="panel-title">Información general</h3></div>
            <div class="panel-body grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-field label="Código" name="codigo" :value="$p->codigo ?? $codigo ?? ''" required />
                <x-field label="Código de barras" name="codigo_barras" :value="$p->codigo_barras ?? ''" help="Opcional. Permite vender con lector de códigos." />
                <x-field class="md:col-span-2" label="Nombre del producto" name="nombre" :value="$p->nombre ?? ''" required />
                <x-field class="md:col-span-2" label="Descripción" name="descripcion" type="textarea" :value="$p->descripcion ?? ''" rows="2" />
                <div>
                    <label class="field-label" for="f-categoria_id">Categoría</label>
                    <select id="f-categoria_id" name="categoria_id" class="input">
                        <option value="">Sin categoría</option>
                        @foreach($categorias as $c)<option value="{{ $c->id }}" @selected(old('categoria_id', $p->categoria_id ?? null) == $c->id)>{{ $c->nombre }}</option>@endforeach
                    </select>
                </div>
                <div>
                    <label class="field-label" for="f-proveedor_id">Proveedor</label>
                    <select id="f-proveedor_id" name="proveedor_id" class="input">
                        <option value="">Sin proveedor</option>
                        @foreach($proveedores as $pr)<option value="{{ $pr->id }}" @selected(old('proveedor_id', $p->proveedor_id ?? null) == $pr->id)>{{ $pr->razon_social }}</option>@endforeach
                    </select>
                </div>
                <div>
                    <label class="field-label" for="f-unidad_medida">Unidad de medida</label>
                    <select id="f-unidad_medida" name="unidad_medida" class="input">
                        @foreach(['UND'=>'Unidad','KG'=>'Kilogramo','LT'=>'Litro','GR'=>'Gramo','ML'=>'Mililitro','CAJA'=>'Caja','PAQ'=>'Paquete'] as $k => $v)
                            <option value="{{ $k }}" @selected(old('unidad_medida', $p->unidad_medida ?? 'UND') == $k)>{{ $v }}</option>
                        @endforeach
                    </select>
                </div>
                <x-field label="Ubicación" name="ubicacion" :value="$p->ubicacion ?? ''" placeholder="Ej.: pasillo 3, estante 2" />
            </div>
        </div>

        <div class="panel">
            <div class="panel-head"><h3 class="panel-title">Precios</h3><p class="panel-sub">Margen estimado se calcula con costo y venta</p></div>
            <div class="panel-body grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-field label="Precio de compra" name="precio_compra" type="number" step="0.01" min="0" :value="$p->precio_compra ?? 0" required />
                <x-field label="Precio de venta" name="precio_venta" type="number" step="0.01" min="0" :value="$p->precio_venta ?? 0" required />
                <x-field label="Precio por mayor" name="precio_mayoreo" type="number" step="0.01" min="0" :value="$p->precio_mayoreo ?? 0" />
                <x-field label="Cantidad mínima por mayor" name="cantidad_mayoreo" type="number" min="0" :value="$p->cantidad_mayoreo ?? 0" />
            </div>
        </div>

        <div class="panel">
            <div class="panel-head">
                <h3 class="panel-title">Inventario</h3>
                @if($editando)<p class="panel-sub">Stock actual: <strong class="text-slate-900">{{ number_format($p->stock, 2) }} {{ $p->unidad_medida }}</strong> · se ajusta desde el detalle del producto</p>@endif
            </div>
            <div class="panel-body grid grid-cols-1 md:grid-cols-3 gap-4">
                @unless($editando)<x-field label="Stock inicial" name="stock" type="number" step="0.001" min="0" value="0" />@endunless
                <x-field label="Stock mínimo" name="stock_minimo" type="number" step="0.001" min="0" :value="$p->stock_minimo ?? ($stockMinimoDefault ?? 0)" required help="Recibirás una alerta por debajo de este valor." />
                <x-field label="Stock máximo" name="stock_maximo" type="number" step="0.001" min="0" :value="$p->stock_maximo ?? 0" />
                <x-field label="Lote" name="lote" :value="$p->lote ?? ''" />
                <x-field label="Fecha de vencimiento" name="fecha_vencimiento" type="date" :value="$p?->fecha_vencimiento?->format('Y-m-d')" />
            </div>
        </div>
    </div>

    <div class="space-y-5 lg:sticky lg:top-[88px]">
        <div class="panel">
            <div class="panel-head"><h3 class="panel-title">Imagen</h3></div>
            <div class="panel-body">
                @if($editando)<x-product-image :producto="$p" size="fill" class="mb-3" />@endif
                <input type="file" name="imagen" accept="image/png,image/jpeg,image/webp" class="block w-full text-sm text-slate-500 file:mr-3 file:py-2 file:px-3.5 file:rounded-lg file:border-0 file:bg-slate-100 file:text-slate-700 file:font-medium hover:file:bg-slate-200">
                <p class="field-help">Se recorta a formato cuadrado (1:1, 600 × 600 px). Centra el producto en la foto. JPG, PNG o WebP, máx. 5 MB.</p>
                @error('imagen')<p class="field-error">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="panel">
            <div class="panel-head"><h3 class="panel-title">Opciones</h3></div>
            <div class="panel-body space-y-3 text-sm">
                @if($editando)<label class="flex items-center gap-3 cursor-pointer"><input type="hidden" name="activo" value="0"><input type="checkbox" name="activo" value="1" @checked(old('activo', $p->activo))> Producto activo</label>@endif
                <label class="flex items-center gap-3 cursor-pointer"><input type="hidden" name="controla_stock" value="0"><input type="checkbox" name="controla_stock" value="1" @checked(old('controla_stock', $p->controla_stock ?? true))> Controla inventario</label>
                <label class="flex items-center gap-3 cursor-pointer"><input type="hidden" name="aplica_impuesto" value="0"><input type="checkbox" name="aplica_impuesto" value="1" @checked(old('aplica_impuesto', $p->aplica_impuesto ?? true))> Aplica impuesto</label>
                <label class="flex items-center gap-3 cursor-pointer"><input type="hidden" name="destacado" value="0"><input type="checkbox" name="destacado" value="1" @checked(old('destacado', $p->destacado ?? false))> Destacado en el punto de venta</label>
            </div>
        </div>

        <div class="flex gap-3">
            <a href="{{ $editando ? route('productos.show', $p->id) : route('productos.index') }}" class="btn btn-secondary flex-1">Cancelar</a>
            <button type="submit" class="btn btn-primary flex-[1.5]"><i class="fas fa-save"></i>{{ $editando ? 'Guardar cambios' : 'Guardar producto' }}</button>
        </div>
    </div>
</div>
