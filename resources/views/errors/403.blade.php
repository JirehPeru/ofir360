<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Acceso restringido</title>
    <link rel="icon" href="{{ asset('img/favicon.svg') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/icons.css') }}">
</head>
<body class="min-h-screen bg-slate-100 flex items-center justify-center p-6" style="font-family: system-ui, sans-serif;">
    <div class="bg-white rounded-2xl shadow-lg p-10 max-w-md w-full text-center">
        <div class="w-16 h-16 mx-auto rounded-2xl bg-amber-100 text-amber-600 flex items-center justify-center text-2xl mb-5">
            <i class="fas fa-lock"></i>
        </div>
        <h1 class="text-xl font-bold text-slate-800 mb-2">Acceso restringido</h1>
        <p class="text-slate-500 text-sm mb-6">{{ $exception->getMessage() ?: 'Tu rol no tiene permiso para ver esta sección.' }}</p>
        <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="inline-block bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-6 py-2.5 rounded-xl transition">
            <i class="fas fa-arrow-left mr-2"></i>Volver al inicio
        </a>
    </div>
</body>
</html>
