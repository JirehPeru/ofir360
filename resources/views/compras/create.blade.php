@extends('layouts.app')
@section('title', 'Registrar compra')
@section('header', 'Registrar compra')
@section('subtitle', 'Ingresa mercadería y actualiza tu stock')

@section('content')
@php
    $moneda = $empresaGlobal->moneda ?? 'S/';
    $catalogo = $productos->map(fn ($p) => ['id' => $p->id, 'codigo' => $p->codigo, 'nombre' => $p->nombre, 'costo' => (float) $p->precio_compra])->values();
@endphp

<form method="POST" action="{{ route('compras.store') }}" x-data="compraForm()" @submit="prepararSubmit">
    @csrf
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 items-start">
        <div class="lg:col-span-2 space-y-5">
            <div class="panel">
                <div class="panel-head"><h3 class="panel-title">Datos de la compra</h3></div>
                <div class="panel-body grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="field-label" for="f-proveedor_id">Proveedor <span class="text-red-500">*</span></label>
                        <select id="f-proveedor_id" name="proveedor_id" required class="input">
                            <option value="">Selecciona un proveedor</option>
                            @foreach($proveedores as $p)<option value="{{ $p->id }}" @selected(old('proveedor_id') == $p->id)>{{ $p->razon_social }}</option>@endforeach
                        </select>
                        @error('proveedor_id')<p class="field-error">{{ $message }}</p>@enderror
                    </div>
                    <x-field label="N.º de factura" name="numero_factura" />
                    <x-field label="Fecha de compra" name="fecha_compra" type="date" :value="now()->toDateString()" required />
                    <div>
                        <label class="field-label" for="f-forma_pago">Forma de pago</label>
                        <select id="f-forma_pago" name="forma_pago" class="input">
                            <option value="efectivo">Efectivo</option><option value="transferencia">Transferencia</option><option value="credito">Crédito</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="panel">
                <div class="panel-head"><h3 class="panel-title">Productos</h3><p class="panel-sub" x-text="items.length + (items.length === 1 ? ' línea' : ' líneas')"></p></div>
                <div class="panel-body border-b border-slate-100 grid grid-cols-2 md:grid-cols-12 gap-3 items-end">
                    <div class="col-span-2 md:col-span-5">
                        <label class="field-label">Producto</label>
                        <select x-model="nuevo.producto_id" @change="alElegir()" class="input">
                            <option value="">Elige un producto</option>
                            <template x-for="p in catalogo" :key="p.id"><option :value="p.id" x-text="p.codigo + ' · ' + p.nombre"></option></template>
                        </select>
                    </div>
                    <div class="md:col-span-2"><label class="field-label">Cantidad</label><input type="number" step="0.001" min="0" x-model.number="nuevo.cantidad" class="input"></div>
                    <div class="md:col-span-3"><label class="field-label">Costo unitario</label><input type="number" step="0.01" min="0" x-model.number="nuevo.precio_unitario" class="input"></div>
                    <div class="col-span-2 md:col-span-2"><button type="button" @click="agregar()" class="btn btn-dark w-full"><i class="fas fa-plus"></i>Agregar</button></div>
                </div>
                <div class="overflow-x-auto">
                <table>
                    <thead><tr><th class="text-left">Producto</th><th class="text-right">Cant.</th><th class="text-right">Costo</th><th class="text-right">Total</th><th></th></tr></thead>
                    <tbody>
                        <template x-for="(item, idx) in items" :key="idx">
                            <tr>
                                <td class="font-medium text-slate-900" x-text="item.nombre"></td>
                                <td class="text-right" x-text="item.cantidad"></td>
                                <td class="text-right" x-text="dinero(item.precio_unitario)"></td>
                                <td class="text-right font-semibold text-slate-900" x-text="dinero(item.cantidad * item.precio_unitario)"></td>
                                <td class="text-right"><button type="button" @click="items.splice(idx, 1)" class="btn-icon btn-icon-danger" aria-label="Quitar"><i class="fas fa-times"></i></button></td>
                            </tr>
                        </template>
                        <tr x-show="items.length === 0"><td colspan="5"><div class="empty !py-10"><div class="ico"><i class="fas fa-box"></i></div><h4>Aún no agregaste productos</h4><p class="text-sm mt-1">Elige un producto, indica cantidad y costo, y pulsa Agregar.</p></div></td></tr>
                    </tbody>
                </table>
                </div>
            </div>
        </div>

        <div class="panel lg:sticky lg:top-[88px]">
            <div class="panel-head"><h3 class="panel-title">Resumen</h3></div>
            <div class="panel-body">
                <div class="space-y-2 text-sm pb-3 border-b border-slate-100">
                    <div class="flex justify-between"><span class="text-slate-500">Líneas</span><span x-text="items.length"></span></div>
                    <div class="flex justify-between"><span class="text-slate-500">Unidades</span><span x-text="unidades"></span></div>
                </div>
                <div class="flex justify-between items-baseline pt-3"><span class="font-semibold text-slate-700">Total</span><span class="text-2xl font-bold text-slate-900" x-text="dinero(total)"></span></div>
                <textarea name="observaciones" placeholder="Observaciones (opcional)" rows="2" class="input mt-4"></textarea>
                <button type="submit" :disabled="items.length === 0" class="btn btn-primary w-full mt-3 h-11"><i class="fas fa-save"></i>Registrar compra</button>
                <a href="{{ route('compras.index') }}" class="btn btn-ghost w-full mt-2">Cancelar</a>
                <input type="hidden" name="items_json" :value="JSON.stringify(items)">
                <template x-for="(item, idx) in items" :key="idx">
                    <div>
                        <input type="hidden" :name="`items[${idx}][producto_id]`" :value="item.producto_id">
                        <input type="hidden" :name="`items[${idx}][cantidad]`" :value="item.cantidad">
                        <input type="hidden" :name="`items[${idx}][precio_unitario]`" :value="item.precio_unitario">
                    </div>
                </template>
            </div>
        </div>
    </div>
</form>
@endsection

@section('scripts')
<script>
function compraForm() {
    return {
        catalogo: @json($catalogo),
        moneda: @json($moneda),
        items: [],
        nuevo: { producto_id: '', cantidad: 1, precio_unitario: 0 },
        dinero(n) { return this.moneda + ' ' + Number(n || 0).toLocaleString('es-PE', {minimumFractionDigits: 2, maximumFractionDigits: 2}); },
        get total() { return this.items.reduce((s, i) => s + i.cantidad * i.precio_unitario, 0); },
        get unidades() { return this.items.reduce((s, i) => s + parseFloat(i.cantidad), 0); },
        alElegir() {
            const p = this.catalogo.find(x => String(x.id) === String(this.nuevo.producto_id));
            if (p) this.nuevo.precio_unitario = p.costo;
        },
        agregar() {
            const p = this.catalogo.find(x => String(x.id) === String(this.nuevo.producto_id));
            if (!p || !(this.nuevo.cantidad > 0)) { window.notify('Elige un producto e indica una cantidad mayor a cero.', 'error'); return; }
            const costo = this.nuevo.precio_unitario >= 0 ? this.nuevo.precio_unitario : p.costo;
            const existente = this.items.find(i => i.producto_id === p.id && i.precio_unitario === costo);
            if (existente) existente.cantidad += this.nuevo.cantidad;
            else this.items.push({producto_id: p.id, nombre: p.nombre, cantidad: this.nuevo.cantidad, precio_unitario: costo});
            this.nuevo = {producto_id: '', cantidad: 1, precio_unitario: 0};
        },
        prepararSubmit(e) { if (this.items.length === 0) { e.preventDefault(); window.notify('Agrega al menos un producto a la compra.', 'error'); } },
    };
}
</script>
@endsection
