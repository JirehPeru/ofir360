<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Si un usuario es desactivado mientras tiene la sesión abierta,
 * en su siguiente petición se cierra su sesión y vuelve al inicio de sesión.
 */
class VerificarUsuarioActivo
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check() && !Auth::user()->activo) {
            // El usuario fue desactivado: se cierra su sesión y se invalida el token
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            $mensaje = 'Su cuenta ha sido desactivada. Comuníquese con el administrador.';
            if ($request->expectsJson()) {
                return response()->json(['error' => $mensaje], 401);
            }
            return redirect()->route('login')->withErrors(['username' => $mensaje]);
        }

        return $next($request);
    }
}
