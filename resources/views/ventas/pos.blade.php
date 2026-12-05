@extends('layouts.app')
@section('title', 'Punto de venta')
@section('header', 'Punto de venta')
@section('subtitle', 'Turno #' . $turnoActivo->id . ' · ' . $turnoActivo->caja->nombre)

@section('content')
@php $moneda = $empresaGlobal->moneda ?? 'S/'; @endphp

<div x-data="pos()" x-init="init()" class="grid grid-cols-1 lg:grid-cols-[minmax(0,1fr)_400px] gap-5 items-start">

    {{-- ============ Catálogo ============ --}}
    <section class="min-w-0 space-y-4" aria-label="Catálogo de productos">
        <div class="bg-white border border-slate-200 rounded-xl p-3 flex items-center gap-3">
            <div class="relative flex-1">
                <i class="fas fa-search absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400"></i>
                <input type="text" x-ref="buscador" x-model="busqueda" @input.debounce.250ms="buscarProductos()"
                       @keydown.enter.prevent="agregarDesdeBusqueda()" autocomplete="off" autofocus
                       class="w-full pl-10 pr-24 h-12 text-[15px] border border-slate-300 rounded-lg"
                       placeholder="Buscar o escanear…" aria-label="Buscar producto">
                <span class="absolute right-3 top-1/2 -translate-y-1/2 hidden sm:flex items-center gap-1 text-[11px] text-slate-400">
                    <kbd>/</kbd> buscar
                </span>
            </div>
            <button type="button" x-show="busqueda" x-cloak @click="limpiarBusqueda()" class="h-12 w-12 grid place-items-center rounded-lg border border-slate-300 text-slate-500 hover:bg-slate-50" aria-label="Limpiar búsqueda">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <div class="flex gap-2 overflow-x-auto pb-1" role="tablist" aria-label="Categorías">
            <button type="button" @click="filtrarCategoria(null)" role="tab"
                    :class="categoriaActiva === null ? 'bg-slate-900 text-white border-slate-900' : 'bg-white text-slate-600 border-slate-200 hover:border-slate-300'"
                    class="h-9 px-3.5 rounded-full text-[13px] font-medium whitespace-nowrap border flex items-center gap-1.5">
                Todos <span class="opacity-60 text-[11px]" x-text="productosBase.length"></span>
            </button>
            @foreach($categorias as $cat)
                <button type="button" @click="filtrarCategoria({{ $cat->id }})" role="tab"
                        :class="categoriaActiva === {{ $cat->id }} ? 'bg-slate-900 text-white border-slate-900' : 'bg-white text-slate-600 border-slate-200 hover:border-slate-300'"
                        class="h-9 px-3.5 rounded-full text-[13px] font-medium whitespace-nowrap border flex items-center gap-1.5">
                    <i class="fas fa-{{ $cat->icono ?: 'cube' }} text-[14px]" :style="categoriaActiva === {{ $cat->id }} ? '' : 'color: {{ $cat->color }}'"></i>{{ $cat->nombre }}
                </button>
            @endforeach
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 2xl:grid-cols-4 xl:grid-cols-3 gap-3">
            <template x-for="p in productosMostrados" :key="p.id">
                <button type="button" @click="agregarProducto(p)" :disabled="agotado(p)"
                        class="group bg-white border border-slate-200 rounded-xl p-2.5 text-left hover:border-emerald-600 hover:ring-1 hover:ring-emerald-600 disabled:opacity-55 disabled:hover:border-slate-200 disabled:hover:ring-0 transition">
                    <div class="pimg pimg-fill mb-2.5" :style="`--tint:${color(p)}1a;--tone:${color(p)}`">
                        <template x-if="p.imagen"><img :src="imgUrl(p)" :alt="p.nombre" loading="lazy"></template>
                        <template x-if="!p.imagen"><span class="ph"><i :class="'fas fa-' + (p.categoria && p.categoria.icono ? p.categoria.icono : 'cube')"></i></span></template>
                        <span x-show="agotado(p)" class="absolute top-1.5 left-1.5 text-[10px] font-semibold px-1.5 py-0.5 rounded bg-red-600 text-white">Agotado</span>
                        <span x-show="!agotado(p) && bajo(p)" class="absolute top-1.5 left-1.5 text-[10px] font-semibold px-1.5 py-0.5 rounded bg-amber-500 text-white">Stock bajo</span>
                    </div>
                    <p class="text-[13px] font-medium text-slate-800 leading-snug line-clamp-2 min-h-[2.4em]" x-text="p.nombre"></p>
                    <div class="flex items-baseline justify-between mt-1.5">
                        <span class="text-[15px] font-bold text-slate-900" x-text="dinero(p.precio_venta)"></span>
                        <span class="text-[11px] text-slate-400" x-show="p.controla_stock" x-text="fmtNum(p.stock) + ' en stock'"></span>
                    </div>
                </button>
            </template>
        </div>

        <div x-show="productosMostrados.length === 0" x-cloak class="empty bg-white border border-slate-200 rounded-xl">
            <div class="ico"><i class="fas fa-search"></i></div>
            <h4>No se encontraron productos</h4>
            <p class="text-sm mt-1">Prueba con otro nombre, código o categoría.</p>
        </div>
    </section>

    {{-- ============ Ticket ============ --}}
    <aside id="venta-actual" class="bg-white border border-slate-200 rounded-xl flex flex-col lg:sticky lg:top-[88px] mb-20 lg:mb-0" style="max-height: calc(100vh - 112px);" aria-label="Venta actual">
        <div class="px-4 h-14 border-b border-slate-200 flex items-center justify-between flex-shrink-0">
            <div class="flex items-center gap-2">
                <h3 class="font-semibold text-slate-900">Venta actual</h3>
                <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full bg-slate-100 text-slate-600" x-text="unidades + (unidades === 1 ? ' artículo' : ' artículos')"></span>
            </div>
            <button type="button" @click="vaciarCarrito()" x-show="carrito.length" x-cloak class="text-[13px] text-slate-500 hover:text-red-600 flex items-center gap-1.5">
                <i class="fas fa-trash"></i>Vaciar
            </button>
        </div>

        <div class="px-4 py-3 border-b border-slate-100 flex-shrink-0">
            <label class="text-[11px] font-semibold uppercase tracking-wide text-slate-500 block mb-1.5" for="cliente">Cliente</label>
            <select id="cliente" x-model="clienteId" class="w-full text-sm border border-slate-300 rounded-lg">
                <option value="">Cliente general</option>
                @foreach($clientes as $cl)
                    <option value="{{ $cl->id }}">{{ $cl->nombre_completo }}</option>
                @endforeach
            </select>
        </div>

        <div class="flex-1 overflow-y-auto px-4 divide-y divide-slate-100 min-h-[140px]">
            <template x-for="(item, idx) in carrito" :key="item.producto_id">
                <div class="py-3">
                    <div class="flex justify-between gap-3">
                        <p class="text-[13.5px] font-medium text-slate-800 leading-snug" x-text="item.nombre"></p>
                        <button type="button" @click="quitarItem(idx)" class="text-slate-400 hover:text-red-600 flex-shrink-0 h-6 w-6 grid place-items-center" :aria-label="'Quitar ' + item.nombre"><i class="fas fa-times"></i></button>
                    </div>
                    <div class="flex items-center justify-between mt-2">
                        <div class="flex items-center border border-slate-300 rounded-lg overflow-hidden h-9">
                            <button type="button" @click="cambiarCantidad(idx, -1)" class="w-9 h-full grid place-items-center hover:bg-slate-50 text-slate-600" aria-label="Disminuir"><i class="fas fa-minus text-[13px]"></i></button>
                            <input type="number" step="1" min="0" x-model.number="item.cantidad" @change="validarCantidad(idx)"
                                   class="w-12 h-full text-center text-sm font-semibold border-0 border-x border-slate-200 !rounded-none !min-h-0 focus:!shadow-none" aria-label="Cantidad">
                            <button type="button" @click="cambiarCantidad(idx, 1)" class="w-9 h-full grid place-items-center hover:bg-slate-50 text-slate-600" aria-label="Aumentar"><i class="fas fa-plus text-[13px]"></i></button>
                        </div>
                        <div class="text-right">
                            <p class="text-[11.5px] text-slate-400" x-text="dinero(item.precio_unitario) + ' c/u'"></p>
                            <p class="text-[14px] font-bold text-slate-900" x-text="dinero(item.cantidad * item.precio_unitario)"></p>
                        </div>
                    </div>
                </div>
            </template>
            <div x-show="carrito.length === 0" x-cloak class="empty !py-10">
                <div class="ico"><i class="fas fa-shopping-basket"></i></div>
                <h4>Aún no hay artículos</h4>
                <p class="text-[13px] mt-1">Toca un producto o escanea su código.</p>
            </div>
        </div>

        <div class="px-4 pt-3 pb-4 border-t border-slate-200 bg-slate-50/70 rounded-b-xl flex-shrink-0 space-y-1.5">
            <div class="flex justify-between text-[13px] text-slate-600"><span>Subtotal</span><span x-text="dinero(subtotal)"></span></div>
            <div class="flex justify-between items-center text-[13px] text-slate-600">
                <label for="desc">Descuento</label>
                <input id="desc" type="number" x-model.number="descuento" min="0" step="0.01" class="w-24 text-right px-2 text-sm !min-h-[32px]">
            </div>
            @if(($empresaGlobal->impuesto ?? 0) > 0)
            <div class="flex justify-between text-[13px] text-slate-600">
                <span>{{ $empresaGlobal->nombre_impuesto ?? 'Impuesto' }} ({{ rtrim(rtrim(number_format($empresaGlobal->impuesto, 2), '0'), '.') }}%){{ $empresaGlobal->impuesto_incluido ? ' incluido' : '' }}</span>
                <span x-text="dinero(impuesto)"></span>
            </div>
            @endif
            <div class="flex justify-between items-baseline pt-2.5 mt-1 border-t border-slate-200">
                <span class="text-sm font-semibold text-slate-700">Total</span>
                <span class="text-[28px] leading-none font-bold text-slate-900 tracking-tight" x-text="dinero(total)"></span>
            </div>
            <button type="button" @click="abrirPago()" :disabled="carrito.length === 0"
                    class="gradient-primary w-full h-12 mt-3 rounded-lg text-white font-semibold text-[15px] flex items-center justify-center gap-2.5 disabled:opacity-45">
                Cobrar <span class="text-[11px] font-semibold px-1.5 py-0.5 rounded bg-white/20">F2</span>
            </button>
        </div>
    </aside>

    {{-- Barra de cobro para celulares --}}
    <div x-show="carrito.length > 0 && !modalPago" x-cloak class="lg:hidden fixed bottom-0 inset-x-0 z-30 bg-white border-t border-slate-200 px-4 py-3 flex items-center gap-3" style="display:none;box-shadow:0 -8px 24px -12px rgba(15,23,42,.25)">
        <button type="button" @click="document.getElementById('venta-actual').scrollIntoView({behavior:'smooth'})" class="flex-1 text-left">
            <span class="block text-[12px] text-slate-500" x-text="unidades + (unidades === 1 ? ' artículo' : ' artículos') + ' · ver detalle'"></span>
            <span class="block text-xl font-bold text-slate-900 leading-tight" x-text="dinero(total)"></span>
        </button>
        <button type="button" @click="abrirPago()" class="gradient-primary h-12 px-6 rounded-lg text-white font-semibold">Cobrar</button>
    </div>

    {{-- ============ Cobro ============ --}}
    <div x-show="modalPago" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/55 p-4" style="display:none;" role="dialog" aria-modal="true" aria-label="Cobrar venta"
         @keydown.enter.window="if (modalPago && puedeCobrar && !$event.target.closest('button')) { $event.preventDefault(); procesarVenta(); }">
        <div class="bg-white rounded-2xl w-full max-w-md" style="box-shadow:0 24px 60px -12px rgba(15,23,42,.4)" @click.outside="modalPago = false">
            <div class="px-6 pt-5 pb-4 flex items-start justify-between">
                <div>
                    <h3 class="text-lg font-semibold text-slate-900">Cobrar venta</h3>
                    <p class="text-[13px] text-slate-500" x-text="unidades + (unidades === 1 ? ' artículo' : ' artículos')"></p>
                </div>
                <button type="button" @click="modalPago = false" class="h-8 w-8 grid place-items-center rounded-lg text-slate-400 hover:bg-slate-100" aria-label="Cerrar"><i class="fas fa-times"></i></button>
            </div>

            <div class="px-6">
                <div class="rounded-xl bg-slate-900 text-white px-5 py-4 flex items-baseline justify-between">
                    <span class="text-sm text-slate-300">Total a cobrar</span>
                    <span class="text-3xl font-bold tracking-tight" x-text="dinero(total)"></span>
                </div>

                <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-500 mt-5 mb-2">Forma de pago</p>
                <div class="grid grid-cols-3 gap-2" role="radiogroup">
                    <template x-for="m in metodos" :key="m.id">
                        <button type="button" role="radio" :aria-checked="formaPago === m.id" @click="elegirMetodo(m.id)"
                                :class="formaPago === m.id ? 'border-emerald-600 bg-emerald-50 text-emerald-800 ring-1 ring-emerald-600' : 'border-slate-300 text-slate-600 hover:bg-slate-50'"
                                class="h-16 rounded-lg border flex flex-col items-center justify-center gap-1 text-[13px] font-medium">
                            <i :class="'fas fa-' + m.icono" class="text-[18px]"></i><span x-text="m.nombre"></span>
                        </button>
                    </template>
                </div>

                <div x-show="formaPago === 'efectivo'">
                    <label class="text-[11px] font-semibold uppercase tracking-wide text-slate-500 block mt-5 mb-2" for="recibido">Monto recibido</label>
                    <input id="recibido" x-ref="recibido" type="number" step="0.01" x-model.number="montoRecibido"
                           class="w-full h-14 text-2xl font-bold text-center border border-slate-300 rounded-lg" inputmode="decimal">
                    <div class="grid grid-cols-5 gap-2 mt-2.5">
                        <button type="button" @click="montoRecibido = redondear(total)" class="h-9 rounded-lg border border-slate-300 text-[13px] font-medium text-slate-700 hover:bg-slate-50">Exacto</button>
                        <template x-for="m in [10, 20, 50, 100]" :key="m">
                            <button type="button" @click="montoRecibido = m" class="h-9 rounded-lg border border-slate-300 text-[13px] font-medium text-slate-700 hover:bg-slate-50" x-text="m"></button>
                        </template>
                    </div>
                    <div class="mt-4 flex items-baseline justify-between rounded-lg px-4 py-3" :class="faltante > 0 ? 'bg-red-50' : 'bg-emerald-50'">
                        <span class="text-sm font-semibold" :class="faltante > 0 ? 'text-red-700' : 'text-emerald-800'" x-text="faltante > 0 ? 'Falta' : 'Vuelto'"></span>
                        <span class="text-2xl font-bold" :class="faltante > 0 ? 'text-red-700' : 'text-emerald-800'" x-text="dinero(faltante > 0 ? faltante : cambio)"></span>
                    </div>
                </div>
                <p x-show="formaPago !== 'efectivo'" x-cloak class="mt-5 text-[13px] text-slate-500 bg-slate-50 rounded-lg px-4 py-3">Se registrará el cobro por el total exacto de la venta.</p>
            </div>

            <div class="px-6 py-5 flex gap-3">
                <button type="button" @click="modalPago = false" class="flex-1 h-12 rounded-lg border border-slate-300 text-slate-700 font-semibold hover:bg-slate-50">Cancelar</button>
                <button type="button" @click="procesarVenta()" :disabled="procesando || !puedeCobrar"
                        class="gradient-primary flex-[1.4] h-12 rounded-lg text-white font-semibold disabled:opacity-45 flex items-center justify-center gap-2">
                    <span x-show="!procesando" class="flex items-center gap-2"><i class="fas fa-check"></i>Confirmar cobro</span>
                    <span x-show="procesando" x-cloak class="flex items-center gap-2"><i class="fas fa-spinner fa-spin"></i>Procesando…</span>
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
// Lógica del punto de venta con Alpine.js: catálogo, carrito, totales y cobro
function pos() {
    return {
        // Productos activos que envía el controlador (máximo 400)
        productosBase: @json($productos),
        productosMostrados: [],
        busqueda: '',
        categoriaActiva: null,
        carrito: [],
        clienteId: '',
        formaPago: 'efectivo',
        descuento: 0,
        montoRecibido: 0,
        modalPago: false,
        procesando: false,
        moneda: @json($moneda),
        impuestoTasa: {{ (float) ($empresaGlobal->impuesto ?? 0) }},
        impuestoIncluido: {{ $empresaGlobal && $empresaGlobal->impuesto_incluido ? 'true' : 'false' }},
        // Configuración > Ticket: abrir el ticket automáticamente al cobrar
        imprimirAuto: {{ ($configGlobal['imprimir_auto'] ?? '1') == '1' ? 'true' : 'false' }},
        urlBuscar: @json(url('api/productos/buscar')),
        urlImagenes: @json(asset('uploads/productos')),
        metodos: [
            {id: 'efectivo', nombre: 'Efectivo', icono: 'money-bill-wave'},
            {id: 'tarjeta', nombre: 'Tarjeta', icono: 'credit-card'},
            {id: 'transferencia', nombre: 'Transferencia', icono: 'mobile-alt'},
        ],

        init() {
            this.productosMostrados = this.productosBase;
            window.addEventListener('keydown', (e) => {
                // Atajos de teclado: F2 abre el cobro, Esc lo cierra y / va al buscador
                if (e.key === 'F2') { e.preventDefault(); this.abrirPago(); }
                if (e.key === 'Escape') { this.modalPago = false; }
                const enCampo = ['INPUT', 'TEXTAREA', 'SELECT'].includes((document.activeElement || {}).tagName);
                if (e.key === '/' && !enCampo && !this.modalPago) { e.preventDefault(); this.$refs.buscador.focus(); }
            });
        },

        /* ---- formato ---- */
        redondear(n) { return Math.round((n + Number.EPSILON) * 100) / 100; },
        dinero(n) { return this.moneda + ' ' + Number(n || 0).toLocaleString('es-PE', {minimumFractionDigits: 2, maximumFractionDigits: 2}); },
        fmtNum(n) { return Number(n || 0).toLocaleString('es-PE', {maximumFractionDigits: 2}); },
        color(p) { return p.categoria && /^#[0-9a-fA-F]{6}$/.test(p.categoria.color || '') ? p.categoria.color : '#64748b'; },
        imgUrl(p) { return this.urlImagenes + '/' + p.imagen; },
        agotado(p) { return !!p.controla_stock && parseFloat(p.stock) <= 0; },
        bajo(p) { return !!p.controla_stock && parseFloat(p.stock) <= parseFloat(p.stock_minimo || 0); },

        /* ---- totales ---- */
        get unidades() { return this.carrito.reduce((s, i) => s + (parseFloat(i.cantidad) || 0), 0); },
        get subtotal() { return this.carrito.reduce((s, i) => s + (i.cantidad * i.precio_unitario), 0); },
        // Impuesto solo de los productos gravados, después de repartir el descuento (igual que en VentaController)
        get impuesto() {
            const sub = this.subtotal;
            if (sub <= 0) return 0;
            const neto = Math.max(0, sub - (this.descuento || 0));
            const gravado = this.carrito.filter(i => i.aplica_impuesto).reduce((s, i) => s + (i.cantidad * i.precio_unitario), 0) * neto / sub;
            return this.impuestoIncluido ? gravado - gravado / (1 + this.impuestoTasa / 100) : gravado * (this.impuestoTasa / 100);
        },
        // Total: si el impuesto ya está incluido en el precio, no se vuelve a sumar
        get total() {
            const neto = Math.max(0, this.subtotal - (this.descuento || 0));
            return this.impuestoIncluido ? neto : neto + this.impuesto;
        },
        // Vuelto que se entrega al cliente cuando paga en efectivo
        get cambio() { return Math.max(0, this.montoRecibido - this.total); },
        get faltante() { return Math.max(0, this.redondear(this.total - (this.montoRecibido || 0))); },
        // Se puede cobrar si hay productos y, en efectivo, el monto recibido cubre el total
        get puedeCobrar() { return this.carrito.length > 0 && (this.formaPago !== 'efectivo' || this.faltante <= 0); },

        /* ---- catálogo ---- */
        async buscarProductos() {
            const q = this.busqueda.trim();
            if (q.length < 2) { this.aplicarCategoria(); return; }
            try {
                // Búsqueda en el servidor por nombre, código o código de barras
                const res = await fetch(this.urlBuscar + '?q=' + encodeURIComponent(q), {headers: {'Accept': 'application/json'}});
                if (!res.ok) throw new Error('HTTP ' + res.status);
                this.productosMostrados = await res.json();
            } catch (e) { window.notify('No se pudo buscar productos.', 'error'); }
        },
        aplicarCategoria() {
            this.productosMostrados = this.categoriaActiva
                ? this.productosBase.filter(p => p.categoria_id === this.categoriaActiva)
                : this.productosBase;
        },
        filtrarCategoria(id) { this.categoriaActiva = id; this.busqueda = ''; this.aplicarCategoria(); },
        limpiarBusqueda() { this.busqueda = ''; this.aplicarCategoria(); this.$refs.buscador.focus(); },

        async agregarDesdeBusqueda() {
            const q = this.busqueda.trim();
            if (!q) return;
            await this.buscarProductos();
            const exacto = this.productosMostrados.find(p => [p.codigo_barras, p.codigo].some(c => c && String(c).toLowerCase() === q.toLowerCase()));
            const elegido = exacto || this.productosMostrados[0];
            if (elegido) { this.agregarProducto(elegido); this.limpiarBusqueda(); }
            else { window.notify('No hay un producto con "' + q + '".', 'error'); }
        },

        /* ---- carrito ---- */
        // Agrega el producto al carrito sin superar el stock disponible
        agregarProducto(p) {
            if (this.agotado(p)) { window.notify('"' + p.nombre + '" está agotado.', 'error'); return; }
            const existente = this.carrito.find(i => i.producto_id === p.id);
            const actual = existente ? existente.cantidad : 0;
            if (p.controla_stock && actual + 1 > parseFloat(p.stock)) {
                window.notify('Solo quedan ' + this.fmtNum(p.stock) + ' unidades de "' + p.nombre + '".', 'error'); return;
            }
            if (existente) existente.cantidad++;
            else this.carrito.push({producto_id: p.id, codigo: p.codigo, nombre: p.nombre, cantidad: 1,
                precio_unitario: parseFloat(p.precio_venta), stock: parseFloat(p.stock), controla_stock: !!p.controla_stock, aplica_impuesto: !!p.aplica_impuesto});
        },
        cambiarCantidad(idx, delta) {
            const it = this.carrito[idx];
            const nueva = (parseFloat(it.cantidad) || 0) + delta;
            if (nueva <= 0) { this.quitarItem(idx); return; }
            if (it.controla_stock && nueva > it.stock) { window.notify('Stock disponible: ' + this.fmtNum(it.stock), 'error'); return; }
            it.cantidad = nueva;
        },
        validarCantidad(idx) {
            const it = this.carrito[idx];
            if (!(it.cantidad > 0)) { this.quitarItem(idx); return; }
            if (it.controla_stock && it.cantidad > it.stock) { it.cantidad = it.stock; window.notify('Stock disponible: ' + this.fmtNum(it.stock), 'error'); }
        },
        quitarItem(idx) { this.carrito.splice(idx, 1); },
        vaciarCarrito() { if (confirm('¿Vaciar la venta actual?')) { this.carrito = []; this.descuento = 0; } },

        /* ---- cobro ---- */
        elegirMetodo(id) {
            this.formaPago = id;
            if (id !== 'efectivo') this.montoRecibido = this.redondear(this.total);
            else this.$nextTick(() => this.$refs.recibido && this.$refs.recibido.select());
        },
        abrirPago() {
            if (this.carrito.length === 0 || this.modalPago) return;
            this.montoRecibido = this.redondear(this.total);
            this.formaPago = 'efectivo';
            this.modalPago = true;
            this.$nextTick(() => this.$refs.recibido && this.$refs.recibido.select());
        },

        // Envía la venta al servidor (ruta ventas.store) en JSON con el token CSRF
        async procesarVenta() {
            if (this.procesando || !this.puedeCobrar) return;
            this.procesando = true;
            const data = {
                cliente_id: this.clienteId || null,
                forma_pago: this.formaPago,
                monto_recibido: this.formaPago === 'efectivo' ? this.montoRecibido : this.redondear(this.total),
                descuento: this.descuento || 0,
                items: this.carrito.map(i => ({producto_id: i.producto_id, cantidad: i.cantidad, precio_unitario: i.precio_unitario})),
            };
            try {
                const res = await fetch(@json(route('ventas.store')), {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json', 'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content},
                    body: JSON.stringify(data),
                });
                const result = await res.json();
                // Venta registrada: se actualiza el stock en pantalla, se abre el ticket y se vacía el carrito
                if (result.success) {
                    const vendidos = this.carrito.map(i => ({id: i.producto_id, c: i.cantidad}));
                    vendidos.forEach(v => this.productosBase.forEach(p => {
                        if (p.id === v.id && p.controla_stock) p.stock = parseFloat(p.stock) - v.c;
                    }));
                    this.productosMostrados = this.productosMostrados.map(p => this.productosBase.find(b => b.id === p.id) || p);
                    const cambio = this.cambio;
                    if (this.imprimirAuto) window.open(result.redirect, '_blank');
                    this.carrito = []; this.descuento = 0; this.montoRecibido = 0; this.modalPago = false; this.clienteId = '';
                    window.notify('Venta ' + result.numero_ticket + ' registrada' + (this.formaPago === 'efectivo' && cambio > 0 ? '. Vuelto: ' + this.dinero(cambio) : '.'),
                        'success', {url: result.redirect, label: 'Ver o imprimir ticket'});
                    this.$nextTick(() => this.$refs.buscador.focus());
                } else {
                    window.notify(result.error || result.message || 'No se pudo registrar la venta.', 'error');
                }
            } catch (e) {
                window.notify('No se pudo procesar la venta: ' + e.message, 'error');
            } finally { this.procesando = false; }
        },
    };
}
</script>
@endsection
