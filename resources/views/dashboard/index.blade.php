@extends('layouts.app')
@section('title', 'Resumen')
@section('header', 'Resumen')

@section('content')
@php
    $moneda = $empresaGlobal->moneda ?? 'S/';
    $u = auth()->user();
    $puedeVentas = $u->hasPermission('ventas');
    $hora = (int) now()->format('G');
    $saludo = $hora < 12 ? 'Buenos días' : ($hora < 19 ? 'Buenas tardes' : 'Buenas noches');
    $money = fn ($n, $d = 2) => $moneda . ' ' . number_format($n, $d);
    $alertas = $stats['productos_stock_bajo'] + $stats['productos_vencer'];
    $paleta = ['#0f7a5c', '#334155', '#3ecf9e', '#64748b', '#94a3b8', '#1f9d72'];
@endphp

{{-- Cabecera de página --}}
<div class="flex flex-wrap items-end justify-between gap-3 mb-5">
    <div>
        <h2 class="text-[22px] font-semibold text-slate-900 leading-tight">{{ $saludo }}, {{ explode(' ', $u->name)[0] }}</h2>
        <p class="text-sm text-slate-500 mt-0.5">
            @if($puedeVentas)
                @if($turnoActivo) Turno de caja abierto desde las {{ $turnoActivo->created_at->format('H:i') }}.
                @else No tienes un turno de caja abierto.
                @endif
            @else
                Este es el estado actual de tu inventario.
            @endif
        </p>
    </div>
    @if($puedeVentas)
        <a href="{{ $turnoActivo ? route('ventas.pos') : route('caja.index') }}" class="gradient-primary text-white h-10 px-4 rounded-lg text-sm font-semibold inline-flex items-center gap-2">
            <i class="fas fa-{{ $turnoActivo ? 'cash-register' : 'lock' }}"></i>{{ $turnoActivo ? 'Nueva venta' : 'Abrir caja' }}
        </a>
    @endif
</div>

{{-- Indicadores --}}
<div class="grid grid-cols-2 xl:grid-cols-4 gap-3 sm:gap-4 mb-5">
    @if($puedeVentas)
    <div class="bg-white border border-slate-200 rounded-xl p-4 sm:p-5">
        <p class="text-[12px] font-medium text-slate-500">Ventas de hoy</p>
        <p class="text-[26px] leading-tight font-semibold text-slate-900 mt-1.5 tracking-tight">{{ $money($stats['ventas_hoy']) }}</p>
        <p class="text-xs mt-2 flex items-center gap-1.5 flex-wrap">
            @if($stats['variacion_hoy'] !== null)
                <span class="font-semibold {{ $stats['variacion_hoy'] >= 0 ? 'text-emerald-700' : 'text-red-600' }}">{{ $stats['variacion_hoy'] >= 0 ? '▲' : '▼' }} {{ number_format(abs($stats['variacion_hoy']), 0) }}%</span>
                <span class="text-slate-500">vs. ayer</span>
            @else
                <span class="text-slate-500">{{ $stats['cantidad_ventas_hoy'] }} {{ $stats['cantidad_ventas_hoy'] === 1 ? 'venta' : 'ventas' }} hoy</span>
            @endif
        </p>
    </div>
    <div class="bg-white border border-slate-200 rounded-xl p-4 sm:p-5">
        <p class="text-[12px] font-medium text-slate-500">Ventas del mes</p>
        <p class="text-[26px] leading-tight font-semibold text-slate-900 mt-1.5 tracking-tight">{{ $money($stats['ventas_mes']) }}</p>
        <p class="text-xs mt-2 text-slate-500">{{ $stats['cantidad_ventas_mes'] }} {{ $stats['cantidad_ventas_mes'] === 1 ? 'venta' : 'ventas' }} este mes</p>
    </div>
    <div class="bg-white border border-slate-200 rounded-xl p-4 sm:p-5">
        <p class="text-[12px] font-medium text-slate-500">Ticket promedio</p>
        <p class="text-[26px] leading-tight font-semibold text-slate-900 mt-1.5 tracking-tight">{{ $money($stats['ticket_promedio']) }}</p>
        <p class="text-xs mt-2 text-slate-500">Promedio del mes</p>
    </div>
    @else
    <div class="bg-white border border-slate-200 rounded-xl p-4 sm:p-5">
        <p class="text-[12px] font-medium text-slate-500">Productos activos</p>
        <p class="text-[26px] leading-tight font-semibold text-slate-900 mt-1.5">{{ number_format($stats['productos_total']) }}</p>
        <p class="text-xs mt-2 text-slate-500">En el catálogo</p>
    </div>
    @endif
    <div class="bg-white border {{ $alertas ? 'border-amber-300' : 'border-slate-200' }} rounded-xl p-4 sm:p-5">
        <p class="text-[12px] font-medium text-slate-500">Stock bajo</p>
        <p class="text-[26px] leading-tight font-semibold mt-1.5 {{ $stats['productos_stock_bajo'] ? 'text-amber-600' : 'text-slate-900' }}">{{ $stats['productos_stock_bajo'] }}</p>
        <p class="text-xs mt-2 text-slate-500">{{ $stats['productos_vencer'] }} por vencer en {{ $diasAviso }} días</p>
    </div>
    @if(!$puedeVentas)
    <div class="bg-white border border-slate-200 rounded-xl p-4 sm:p-5">
        <p class="text-[12px] font-medium text-slate-500">Por vencer</p>
        <p class="text-[26px] leading-tight font-semibold mt-1.5 {{ $stats['productos_vencer'] ? 'text-amber-600' : 'text-slate-900' }}">{{ $stats['productos_vencer'] }}</p>
        <p class="text-xs mt-2 text-slate-500">Próximos {{ $diasAviso }} días</p>
    </div>
    @endif
    @if($u->hasPermission('clientes') && !$puedeVentas)
    <div class="bg-white border border-slate-200 rounded-xl p-4 sm:p-5">
        <p class="text-[12px] font-medium text-slate-500">Clientes</p>
        <p class="text-[26px] leading-tight font-semibold text-slate-900 mt-1.5">{{ number_format($stats['clientes_total']) }}</p>
    </div>
    @endif
</div>

@if($puedeVentas)
{{-- Tendencia + forma de pago --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-4 sm:gap-5 mb-5">
    <div class="lg:col-span-2 bg-white border border-slate-200 rounded-xl p-5">
        <div class="flex items-start justify-between mb-4">
            <div>
                <h3 class="font-semibold text-slate-900">Ventas de los últimos 7 días</h3>
                <p class="text-[13px] text-slate-500">Total vendido por día</p>
            </div>
            <p class="text-right"><span class="block text-[11px] text-slate-500">Total 7 días</span>
                <span class="text-sm font-semibold text-slate-900">{{ $money(collect($ventasSemana)->sum('total')) }}</span></p>
        </div>
        <div class="relative h-[260px]"><canvas id="ventasChart" aria-label="Gráfico de ventas de los últimos 7 días"></canvas></div>
    </div>

    <div class="bg-white border border-slate-200 rounded-xl p-5">
        <h3 class="font-semibold text-slate-900">Formas de pago</h3>
        <p class="text-[13px] text-slate-500 mb-4">Mes actual</p>
        @if($formasPago->isEmpty())
            <div class="empty !py-10"><div class="ico"><i class="fas fa-credit-card"></i></div><h4>Sin cobros este mes</h4></div>
        @else
            @php $totalFp = max(0.01, $formasPago->sum('total')); $nombresFp = ['efectivo' => 'Efectivo', 'tarjeta' => 'Tarjeta', 'transferencia' => 'Transferencia', 'credito' => 'Crédito', 'mixto' => 'Mixto']; @endphp
            <div class="space-y-4">
                @foreach($formasPago->sortByDesc('total') as $fp)
                    @php $pct = $fp->total / $totalFp * 100; @endphp
                    <div>
                        <div class="flex justify-between text-sm mb-1.5">
                            <span class="text-slate-700 font-medium">{{ $nombresFp[$fp->forma_pago] ?? ucfirst($fp->forma_pago) }}</span>
                            <span class="text-slate-900 font-semibold">{{ $money($fp->total) }}</span>
                        </div>
                        <div class="h-2 rounded-full bg-slate-100 overflow-hidden"><div class="h-full rounded-full" style="width:{{ number_format($pct, 1, '.', '') }}%;background:{{ $paleta[$loop->index % count($paleta)] }}"></div></div>
                        <p class="text-[11.5px] text-slate-400 mt-1">{{ $fp->cantidad }} {{ $fp->cantidad == 1 ? 'venta' : 'ventas' }} · {{ number_format($pct, 0) }}%</p>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>

{{-- Día de la semana + categorías --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-4 sm:gap-5 mb-5">
    <div class="lg:col-span-2 bg-white border border-slate-200 rounded-xl p-5">
        <h3 class="font-semibold text-slate-900">Ventas por día de la semana</h3>
        <p class="text-[13px] text-slate-500 mb-4">Últimos 30 días · identifica tus días más fuertes</p>
        <div class="relative h-[300px]"><canvas id="diaSemanaChart" aria-label="Ventas por día de la semana"></canvas></div>
    </div>
    <div class="bg-white border border-slate-200 rounded-xl p-5">
        <h3 class="font-semibold text-slate-900">Ventas por categoría</h3>
        <p class="text-[13px] text-slate-500 mb-4">Mes actual</p>
        @if($ventasCategoria->isEmpty())
            <div class="empty !py-10"><div class="ico"><i class="fas fa-tags"></i></div><h4>Sin ventas este mes</h4></div>
        @else
            <div class="relative h-[150px] mb-4"><canvas id="categoriasChart" aria-label="Ventas por categoría"></canvas></div>
            <ul class="space-y-2">
                @foreach($ventasCategoria as $cat)
                    <li class="flex items-center justify-between text-sm">
                        <span class="flex items-center gap-2 min-w-0"><span class="w-2.5 h-2.5 rounded-full flex-shrink-0" style="background:{{ $paleta[$loop->index % count($paleta)] }}"></span><span class="text-slate-700 truncate">{{ $cat->nombre }}</span></span>
                        <span class="font-semibold text-slate-900">{{ $money($cat->total) }}</span>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</div>
@endif

{{-- Más vendidos + stock crítico --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-5 mb-5">
    @if($puedeVentas)
    <div class="bg-white border border-slate-200 rounded-xl">
        <div class="flex items-center justify-between px-5 h-14 border-b border-slate-100">
            <h3 class="font-semibold text-slate-900">Más vendidos del mes</h3>
            @if($u->hasPermission('reportes'))<a href="{{ route('reportes.productos') }}" class="text-[13px] font-medium text-emerald-700 hover:underline">Ver reporte</a>@endif
        </div>
        <ul class="divide-y divide-slate-100">
            @forelse($productosTop as $i => $p)
                <li class="flex items-center gap-3 px-5 py-3">
                    <span class="w-5 text-sm font-semibold text-slate-400 text-center">{{ $i + 1 }}</span>
                    @if($p->modelo)<x-product-image :producto="$p->modelo" size="sm" />@endif
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-slate-900 truncate">{{ $p->nombre }}</p>
                        <p class="text-xs text-slate-500">{{ number_format($p->total_vendido, 0) }} unidades</p>
                    </div>
                    <p class="text-sm font-semibold text-slate-900">{{ $money($p->total_ingresos) }}</p>
                </li>
            @empty
                <li class="empty"><div class="ico"><i class="fas fa-box"></i></div><h4>Aún no hay ventas este mes</h4></li>
            @endforelse
        </ul>
    </div>
    @endif

    <div class="bg-white border border-slate-200 rounded-xl {{ $puedeVentas ? '' : 'lg:col-span-2' }}">
        <div class="flex items-center justify-between px-5 h-14 border-b border-slate-100">
            <h3 class="font-semibold text-slate-900">Stock crítico</h3>
            @if($u->hasPermission('productos'))<a href="{{ route('productos.index', ['estado' => 'stock_bajo']) }}" class="text-[13px] font-medium text-emerald-700 hover:underline">Ver todos</a>@endif
        </div>
        <ul class="divide-y divide-slate-100">
            @forelse($stockCritico as $p)
                <li class="flex items-center gap-3 px-5 py-3">
                    <x-product-image :producto="$p" size="sm" />
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-slate-900 truncate">{{ $p->nombre }}</p>
                        <p class="text-xs text-slate-500">Mínimo {{ number_format($p->stock_minimo, 0) }}</p>
                    </div>
                    <span class="text-sm font-semibold px-2.5 py-1 rounded-full {{ $p->stock <= 0 ? 'bg-red-50 text-red-700' : 'bg-amber-50 text-amber-700' }}">{{ number_format($p->stock, 0) }} {{ $p->unidad_medida }}</span>
                </li>
            @empty
                <li class="empty"><div class="ico" style="background:#effaf5;color:#0f7a5c"><i class="fas fa-circle-check"></i></div><h4>Inventario en orden</h4><p class="text-sm mt-1">Ningún producto está por debajo de su mínimo.</p></li>
            @endforelse
        </ul>
    </div>
</div>

@if($puedeVentas)
{{-- Últimas ventas --}}
<div class="bg-white border border-slate-200 rounded-xl overflow-hidden">
    <div class="flex items-center justify-between px-5 h-14 border-b border-slate-100">
        <h3 class="font-semibold text-slate-900">Últimas ventas</h3>
        <a href="{{ route('ventas.index') }}" class="text-[13px] font-medium text-emerald-700 hover:underline">Ver todas</a>
    </div>
    <div class="overflow-x-auto">
        <table>
            <thead><tr>
                <th class="text-left">Ticket</th><th class="text-left">Cliente</th>
                <th class="text-left hide-mobile">Cajero</th><th class="text-left hide-mobile">Pago</th>
                <th class="text-right">Total</th><th class="text-left hide-mobile">Fecha</th><th></th>
            </tr></thead>
            <tbody>
                @forelse($ultimasVentas as $v)
                    <tr>
                        <td class="px-4 font-mono text-[13px] font-medium text-slate-700 whitespace-nowrap">{{ $v->numero_ticket }}</td>
                        <td class="px-4">{{ $v->cliente?->nombre_completo ?? 'Cliente general' }}</td>
                        <td class="px-4 hide-mobile text-slate-600">{{ $v->user->name }}</td>
                        <td class="px-4 hide-mobile"><span class="inline-block px-2 py-0.5 bg-slate-100 text-slate-700 rounded-full text-xs">{{ ucfirst($v->forma_pago) }}</span></td>
                        <td class="px-4 text-right font-semibold text-slate-900 whitespace-nowrap">{{ $money($v->total) }}</td>
                        <td class="px-4 text-[13px] text-slate-500 hide-mobile whitespace-nowrap">{{ $v->fecha_venta->diffForHumans() }}</td>
                        <td class="px-4 text-right"><a href="{{ route('ventas.show', $v->id) }}" class="text-slate-400 hover:text-slate-900" aria-label="Ver venta"><i class="fas fa-eye"></i></a></td>
                    </tr>
                @empty
                    <tr><td colspan="7"><div class="empty"><div class="ico"><i class="fas fa-receipt"></i></div><h4>Todavía no hay ventas</h4><p class="text-sm mt-1">Las ventas que registres en el punto de venta aparecerán aquí.</p></div></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@else
{{-- Accesos rápidos según permisos --}}
<div class="bg-white border border-slate-200 rounded-xl p-5">
    <h3 class="font-semibold text-slate-900">Accesos rápidos</h3>
    <p class="text-[13px] text-slate-500 mb-4">Tus herramientas de trabajo</p>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
        @foreach([
            ['productos','productos.index','box','Productos','Catálogo, precios y stock'],
            ['compras','compras.create','truck','Registrar compra','Ingreso de mercadería'],
            ['proveedores','proveedores.index','truck-loading','Proveedores','Contactos comerciales'],
            ['reportes','reportes.inventario','clipboard-list','Inventario valorizado','Existencias y costos'],
            ['reportes','reportes.vencimientos','hourglass-half','Vencimientos','Productos por vencer'],
            ['clientes','clientes.index','users','Clientes','Base de clientes'],
        ] as [$perm,$ruta,$icono,$titulo,$desc])
            @if($u->hasPermission($perm))
            <a href="{{ route($ruta) }}" class="flex items-center gap-3.5 rounded-lg border border-slate-200 p-3.5 hover:border-emerald-600 hover:bg-emerald-50/40 transition">
                <span class="w-10 h-10 rounded-lg bg-slate-100 text-slate-600 grid place-items-center flex-shrink-0 text-lg"><i class="fas fa-{{ $icono }}"></i></span>
                <span><span class="block text-sm font-semibold text-slate-900">{{ $titulo }}</span><span class="block text-xs text-slate-500">{{ $desc }}</span></span>
            </a>
            @endif
        @endforeach
    </div>
</div>
@endif
@endsection

@section('scripts')
@if($puedeVentas)
<script>
(function () {
    const moneda = @json($moneda);
    const paleta = @json($paleta);
    const fmt = n => moneda + ' ' + Number(n).toLocaleString('es-PE', {minimumFractionDigits: 2, maximumFractionDigits: 2});
    Chart.defaults.font.family = "'Inter', system-ui, sans-serif";
    Chart.defaults.font.size = 12;
    Chart.defaults.color = '#64748b';
    const tooltip = {backgroundColor: '#0f172a', padding: 10, cornerRadius: 8, displayColors: false, titleFont: {weight: '600'}};
    const ejes = {
        y: {beginAtZero: true, border: {display: false}, grid: {color: '#eef0f3'}, ticks: {maxTicksLimit: 5, callback: v => Number(v).toLocaleString('es-PE')}},
        x: {border: {color: '#e5e7eb'}, grid: {display: false}},
    };

    const sem = @json($ventasSemana);
    new Chart(document.getElementById('ventasChart'), {
        type: 'bar',
        data: {
            labels: sem.map(v => new Date(v.fecha + 'T00:00:00').toLocaleDateString('es-PE', {weekday: 'short', day: 'numeric'})),
            datasets: [{data: sem.map(v => v.total), backgroundColor: sem.map((v, i) => i === sem.length - 1 ? '#0f7a5c' : '#b9dccf'), borderRadius: 5, maxBarThickness: 44}],
        },
        options: {responsive: true, maintainAspectRatio: false, plugins: {legend: {display: false},
            tooltip: {...tooltip, callbacks: {label: c => fmt(c.parsed.y) + ' · ' + sem[c.dataIndex].cantidad + ' ventas'}}}, scales: ejes},
    });

    const dias = @json($ventasPorDia);
    const maxDia = Math.max(...dias.map(d => d.total));
    new Chart(document.getElementById('diaSemanaChart'), {
        type: 'bar',
        data: {
            labels: dias.map(d => d.dia.substring(0, 3)),
            datasets: [{data: dias.map(d => d.total), backgroundColor: dias.map(d => d.total === maxDia && maxDia > 0 ? '#0f7a5c' : '#cfd6df'), borderRadius: 5, maxBarThickness: 44}],
        },
        options: {responsive: true, maintainAspectRatio: false, plugins: {legend: {display: false},
            tooltip: {...tooltip, callbacks: {label: c => fmt(c.parsed.y) + ' · ' + dias[c.dataIndex].cantidad + ' ventas'}}}, scales: ejes},
    });

    const cats = @json($ventasCategoria);
    const el = document.getElementById('categoriasChart');
    if (el && cats.length) new Chart(el, {
        type: 'doughnut',
        data: {labels: cats.map(c => c.nombre), datasets: [{data: cats.map(c => parseFloat(c.total)), backgroundColor: cats.map((c, i) => paleta[i % paleta.length]), borderWidth: 2, borderColor: '#fff'}]},
        options: {responsive: true, maintainAspectRatio: false, cutout: '68%', plugins: {legend: {display: false}, tooltip: {...tooltip, callbacks: {label: c => c.label + ': ' + fmt(c.parsed)}}}},
    });
})();
</script>
@endif
@endsection
