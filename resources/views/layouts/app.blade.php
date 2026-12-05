<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Ofir360') | {{ $empresaGlobal->nombre_comercial ?? 'Ofir360' }}</title>

    <link rel="icon" href="{{ ($empresaGlobal && $empresaGlobal->logo_url) ? $empresaGlobal->logo_url : asset('img/favicon.svg') }}">

    <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/inter.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/icons.css') }}">
    <script src="{{ asset('assets/js/chart.umd.min.js') }}"></script>
    <script src="{{ asset('assets/js/alpine.min.js') }}" defer></script>
    @yield('head')
</head>
<body>
@php
    $u = auth()->user();
    $negocio = optional($empresaGlobal ?? null)->nombre_comercial ?: 'Ofir360';
    $nav = function ($route, $pattern, $icon, $label) {
        $active = request()->routeIs($pattern) ? 'active' : '';
        return '<a href="' . route($route) . '" class="nav-item ' . $active . '"><i class="fas fa-' . $icon . '"></i><span>' . $label . '</span></a>';
    };
@endphp
<div class="flex min-h-screen" x-data="{ sidebarOpen: false }" @keydown.escape.window="sidebarOpen = false">

    <aside class="app-side fixed inset-y-0 left-0 z-30 transition-transform duration-200 lg:translate-x-0"
           :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" aria-label="Navegación principal">
        <div class="app-brand">
            @if($empresaGlobal && $empresaGlobal->logo_url)
                <img src="{{ $empresaGlobal->logo_url }}" class="w-[34px] h-[34px] rounded-lg object-contain bg-white p-1" alt="">
            @else
                <div class="mark"><i class="fas fa-store"></i></div>
            @endif
            <div class="min-w-0">
                <p class="font-semibold text-[14px] leading-tight truncate">{{ $negocio }}</p>
                <p class="text-[11px] text-slate-400 leading-tight">Punto de venta</p>
            </div>
        </div>

        <nav class="app-nav">
            {!! $nav('dashboard', 'dashboard', 'tachometer-alt', 'Resumen') !!}
            {{-- El menú lateral solo muestra los módulos que permite el rol del usuario --}}
            @if($u->hasPermission('ventas')) {!! $nav('ventas.pos', 'ventas.pos', 'cash-register', 'Punto de venta') !!} @endif

            @if($u->hasAnyPermission(['ventas','compras','caja'])) <p class="nav-label">Operaciones</p> @endif
            @if($u->hasPermission('ventas')) {!! $nav('ventas.index', 'ventas.index', 'receipt', 'Ventas') !!} @endif
            @if($u->hasPermission('compras')) {!! $nav('compras.index', 'compras.*', 'truck', 'Compras') !!} @endif
            @if($u->hasPermission('caja')) {!! $nav('caja.index', 'caja.*', 'money-bill-wave', 'Caja') !!} @endif

            @if($u->hasAnyPermission(['productos','promociones'])) <p class="nav-label">Inventario</p> @endif
            @if($u->hasPermission('productos'))
                {!! $nav('productos.index', 'productos.*', 'box', 'Productos') !!}
                {!! $nav('categorias.index', 'categorias.*', 'tags', 'Categorías') !!}
            @endif
            @if($u->hasPermission('promociones')) {!! $nav('promociones.index', 'promociones.*', 'percent', 'Promociones') !!} @endif

            @if($u->hasAnyPermission(['clientes','proveedores'])) <p class="nav-label">Contactos</p> @endif
            @if($u->hasPermission('clientes')) {!! $nav('clientes.index', 'clientes.*', 'users', 'Clientes') !!} @endif
            @if($u->hasPermission('proveedores')) {!! $nav('proveedores.index', 'proveedores.*', 'truck-loading', 'Proveedores') !!} @endif

            @if($u->hasPermission('reportes'))
                <p class="nav-label">Análisis</p>
                {!! $nav('reportes.index', 'reportes.*', 'chart-line', 'Reportes') !!}
            @endif

            {{-- Sección Sistema: solo la ve el Administrador --}}
            @if($u->isAdmin())
                <p class="nav-label">Sistema</p>
                {!! $nav('usuarios.index', 'usuarios.*', 'user-shield', 'Usuarios y roles') !!}
                {!! $nav('configuracion.index', 'configuracion.*', 'cog', 'Configuración') !!}
                {!! $nav('backup.index', 'backup.*', 'database', 'Copias de seguridad') !!}
            @endif
        </nav>
    </aside>

    <div x-show="sidebarOpen" @click="sidebarOpen = false" class="fixed inset-0 bg-slate-900/50 z-20 lg:hidden" style="display:none;"></div>

    <div class="flex-1 lg:ml-[248px] min-w-0">
        <header class="app-top">
            <div class="h-full flex items-center justify-between px-4 sm:px-6">
                <div class="flex items-center gap-3 min-w-0">
                    <button @click="sidebarOpen = !sidebarOpen" class="lg:hidden w-9 h-9 grid place-items-center rounded-lg border border-slate-200 text-slate-600" aria-label="Abrir menú">
                        <i class="fas fa-bars"></i>
                    </button>
                    <div class="min-w-0">
                        <h1 class="page-title truncate">@yield('header', 'Resumen')</h1>
                        <p class="page-sub hidden sm:block">@yield('subtitle', now()->translatedFormat('l, j \d\e F \d\e Y'))</p>
                    </div>
                </div>
                <div class="relative" x-data="{ open: false }" @keydown.escape.window="open = false">
                    <button @click="open = !open" class="flex items-center gap-2.5 pl-1 pr-2 py-1 rounded-lg hover:bg-slate-100" aria-haspopup="true" :aria-expanded="open">
                        <span class="avatar">{{ strtoupper(mb_substr($u->name, 0, 1)) }}</span>
                        <span class="hidden md:block text-left leading-tight">
                            <span class="block text-[13px] font-semibold text-slate-800">{{ $u->name }}</span>
                            <span class="block text-[11.5px] text-slate-500">{{ $u->role->nombre ?? 'Usuario' }}</span>
                        </span>
                        <i class="fas fa-chevron-down text-[11px] text-slate-400 hidden sm:inline-block"></i>
                    </button>
                    <div x-show="open" @click.outside="open = false" class="absolute right-0 mt-2 w-60 bg-white rounded-xl border border-slate-200 py-1.5 z-30" style="display:none;box-shadow:0 12px 32px -8px rgba(15,23,42,.18)">
                        <div class="px-4 py-2.5 border-b border-slate-100">
                            <p class="text-sm font-semibold text-slate-800 truncate">{{ $u->name }}</p>
                            <p class="text-xs text-slate-500 truncate">{{ $u->email }}</p>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="w-full text-left px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 flex items-center gap-2.5">
                                <i class="fas fa-sign-out-alt text-slate-400"></i>Cerrar sesión
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <main class="p-4 sm:p-6">
            {{-- Mensajes de éxito, error o advertencia que envían los controladores --}}
            @if(session('success'))
                <div class="alert alert-ok" x-data="{ show: true }" x-show="show" role="status">
                    <i class="fas fa-check-circle mt-0.5"></i><div class="flex-1">{{ session('success') }}</div>
                    <button @click="show = false" aria-label="Cerrar"><i class="fas fa-times"></i></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-err" role="alert"><i class="fas fa-circle-exclamation mt-0.5"></i><div>{{ session('error') }}</div></div>
            @endif
            @if(session('warning'))
                <div class="alert alert-warn" role="alert"><i class="fas fa-exclamation-triangle mt-0.5"></i><div>{{ session('warning') }}</div></div>
            @endif

            @yield('content')
        </main>
    </div>
</div>
<div id="toast-root" class="fixed top-4 right-4 z-[100] space-y-2 pointer-events-none" aria-live="polite"></div>
<script>
/* Avisos no bloqueantes (reemplazan a los alert() del navegador) */
window.notify = function (message, type, link) {
    type = type || 'success';
    var colors = {success: ['#0f7a5c', 'fa-circle-check'], error: ['#b91c1c', 'fa-circle-exclamation'], info: ['#334155', 'fa-circle-info']};
    var c = colors[type] || colors.info;
    var el = document.createElement('div');
    el.className = 'pointer-events-auto bg-white rounded-lg border border-slate-200 flex items-start gap-3 px-4 py-3 max-w-sm'; el.style.boxShadow = '0 12px 32px -8px rgba(15,23,42,.2)';
    el.style.borderLeft = '4px solid ' + c[0];
    el.innerHTML = '<i class="fas ' + c[1] + ' mt-0.5" style="color:' + c[0] + '"></i><div class="text-sm text-slate-700"></div>';
    var box = el.lastChild; box.textContent = message;
    if (link) { var a = document.createElement('a'); a.href = link.url; a.target = '_blank'; a.textContent = link.label; a.className = 'block mt-1 font-medium text-emerald-700 hover:underline'; box.appendChild(a); }
    document.getElementById('toast-root').appendChild(el);
    setTimeout(function () { el.style.transition = 'opacity .3s'; el.style.opacity = '0'; setTimeout(function () { el.remove(); }, 300); }, type === 'error' ? 8000 : 5000);
};
</script>
@yield('scripts')
</body>
</html>
