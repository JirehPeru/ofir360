<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Empresa;
use App\Models\Configuracion;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Compartir datos de empresa y configuración con todas las vistas
        Paginator::defaultView('vendor.pagination.ui');
        Paginator::defaultSimpleView('vendor.pagination.ui');

        // Se consulta una sola vez por petición (no por cada vista o componente)
        $compartido = null;
        View::composer('*', function ($view) use (&$compartido) {
            if ($compartido === null) {
                try {
                    $compartido = [
                        'empresaGlobal' => Empresa::first(),
                        'configGlobal' => Configuracion::pluck('valor', 'clave')->toArray(),
                    ];
                } catch (\Exception $e) {
                    $compartido = ['empresaGlobal' => null, 'configGlobal' => []];
                }
            }
            $view->with($compartido);
        });
    }
}
