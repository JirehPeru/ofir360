<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Iniciar sesión | {{ optional($empresaGlobal ?? null)->nombre_comercial ?: 'Ofir360' }}</title>
    <link rel="icon" href="{{ asset('img/favicon.svg') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/inter.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/icons.css') }}">
    <style>
        * { font-family: 'Inter', system-ui, sans-serif; }
        body { -webkit-font-smoothing: antialiased; }
        .field:focus { outline: none; border-color: #047857; box-shadow: 0 0 0 3px rgba(4, 120, 87, .12); }
    </style>
</head>
<body class="min-h-screen bg-white text-slate-800">
@php $negocio = optional($empresaGlobal ?? null)->nombre_comercial ?: 'Ofir360'; @endphp
<div class="min-h-screen grid lg:grid-cols-5">

    <!-- Panel de marca -->
    <aside class="hidden lg:flex lg:col-span-2 bg-slate-900 text-white flex-col justify-between p-12">
        <div class="flex items-center gap-3">
            <span class="w-10 h-10 rounded-lg bg-emerald-600 flex items-center justify-center"><i class="fas fa-store"></i></span>
            <span class="font-semibold tracking-tight">{{ $negocio }}</span>
        </div>
        <div>
            <h2 class="text-3xl font-semibold leading-snug tracking-tight">Control total de tus ventas,<br>caja e inventario.</h2>
            <p class="mt-4 text-slate-400 text-sm max-w-sm">Punto de venta, compras, reportes y gestión de usuarios en una sola plataforma.</p>
        </div>
        <p class="text-xs text-slate-500">&copy; {{ date('Y') }} {{ $negocio }}</p>
    </aside>

    <!-- Formulario -->
    <main class="lg:col-span-3 flex items-center justify-center p-6 sm:p-12">
        <div class="w-full max-w-sm">
            <div class="lg:hidden flex items-center gap-3 mb-10">
                <span class="w-9 h-9 rounded-lg bg-emerald-600 text-white flex items-center justify-center"><i class="fas fa-store"></i></span>
                <span class="font-semibold">{{ $negocio }}</span>
            </div>

            <h1 class="text-2xl font-semibold tracking-tight">Iniciar sesión</h1>
            <p class="text-sm text-slate-500 mt-1 mb-8">Ingresa tus credenciales para continuar.</p>

            @if($errors->any())
                <div class="mb-5 rounded-lg border border-red-200 bg-red-50 text-red-700 text-sm px-4 py-3">{{ $errors->first() }}</div>
            @endif
            @if(session('success'))
                <div class="mb-5 rounded-lg border border-emerald-200 bg-emerald-50 text-emerald-700 text-sm px-4 py-3">{{ session('success') }}</div>
            @endif

            {{-- Formulario de inicio de sesión: usuario o correo y contraseña (LoginController@login) --}}
            <form method="POST" action="{{ route('login.post') }}" class="space-y-5">
                @csrf
                <div>
                    <label for="username" class="block text-sm font-medium text-slate-700 mb-1.5">Usuario o correo</label>
                    <input id="username" type="text" name="username" value="{{ old('username') }}" required autofocus autocomplete="username"
                           class="field w-full px-3.5 py-2.5 border border-slate-300 rounded-lg text-sm transition">
                </div>
                <div>
                    <label for="password" class="block text-sm font-medium text-slate-700 mb-1.5">Contraseña</label>
                    <div class="relative">
                        <input id="password" type="password" name="password" required autocomplete="current-password"
                               class="field w-full pl-3.5 pr-11 py-2.5 border border-slate-300 rounded-lg text-sm transition">
                        <button type="button" id="togglePass" tabindex="-1" aria-label="Mostrar contraseña"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600">
                            <i class="fas fa-eye" id="togglePassIcon"></i>
                        </button>
                    </div>
                </div>
                <label class="flex items-center gap-2 text-sm text-slate-600 cursor-pointer select-none">
                    <input type="checkbox" name="remember" class="rounded border-slate-300 text-emerald-700 focus:ring-emerald-600">
                    Mantener la sesión iniciada
                </label>
                <button type="submit" class="w-full bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-medium py-2.5 rounded-lg transition">
                    Ingresar
                </button>
            </form>

            <p class="mt-10 text-xs text-slate-400 lg:hidden">&copy; {{ date('Y') }} {{ $negocio }}</p>
        </div>
    </main>
</div>
<script>
    document.getElementById('togglePass').addEventListener('click', function () {
        var i = document.getElementById('password'), ic = document.getElementById('togglePassIcon');
        var show = i.type === 'password';
        i.type = show ? 'text' : 'password';
        ic.className = show ? 'fas fa-eye-slash' : 'fas fa-eye';
    });
</script>
</body>
</html>
