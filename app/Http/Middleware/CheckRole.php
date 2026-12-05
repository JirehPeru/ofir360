<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/** Middleware que permite el paso solo a los usuarios con el rol indicado (por ejemplo Administrador). */
class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();
        // Se compara el rol del usuario con cada rol permitido
        foreach ($roles as $role) {
            if ($user->hasRole($role)) {
                return $next($request);
            }
        }

        abort(403, 'No tiene permisos para acceder a esta sección');
    }
}
