<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/** Middleware que controla el acceso a cada módulo según los permisos del rol del usuario. */
class CheckPermission
{
    /**
     * Uso: ->middleware('permission:productos') o 'permission:productos|ventas' (cualquiera de los dos).
     */
    public function handle(Request $request, Closure $next, ...$permissions)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();
        $required = collect($permissions)
            ->flatMap(fn ($p) => explode('|', $p))
            ->filter()
            ->all();

        // Basta con tener uno de los permisos indicados para continuar
        foreach ($required as $permission) {
            if ($user->hasPermission($permission)) {
                return $next($request);
            }
        }

        if ($request->expectsJson()) {
            return response()->json(['error' => 'No tiene permisos para realizar esta acción'], 403);
        }

        // Sin permiso: se muestra la página 403
        abort(403, 'No tiene permisos para acceder a esta sección');
    }
}
