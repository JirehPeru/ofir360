<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Empresa;
use App\Models\Configuracion;

/** Controlador de la configuración: datos de la empresa, facturación y ticket (CU21 Configurar empresa). */
class ConfiguracionController extends Controller
{
    public function index()
    {
        $empresa = Empresa::first() ?? new Empresa();
        $configs = Configuracion::pluck('valor', 'clave')->toArray();
        return view('configuracion.index', compact('empresa', 'configs'));
    }

    public function actualizarEmpresa(Request $request)
    {
        $data = $request->validate([
            'razon_social' => 'required|string|max:255',
            'nombre_comercial' => 'nullable|string|max:255',
            'ruc_nit' => 'nullable|string|max:30',
            'direccion' => 'nullable|string|max:255',
            'ciudad' => 'nullable|string|max:100',
            'telefono' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:255',
            'sitio_web' => 'nullable|string|max:255',
            'moneda' => 'required|string|max:10',
            'codigo_moneda' => 'required|string|max:5',
            // El impuesto (IGV) es un porcentaje entre 0 y 100
            'impuesto' => 'required|numeric|min:0|max:100',
            'impuesto_incluido' => 'nullable|boolean',
            'mensaje_ticket' => 'nullable|string|max:255',
            'terminos_condiciones' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data['impuesto_incluido'] = $request->boolean('impuesto_incluido');
        unset($data['logo']);

        $empresa = Empresa::first();

        if ($request->hasFile('logo')) {
            if ($empresa && $empresa->logo && file_exists(public_path('uploads/empresa/' . $empresa->logo))) {
                @unlink(public_path('uploads/empresa/' . $empresa->logo));
            }
            $logo = $request->file('logo');
            $nombreLogo = 'logo_' . time() . '.' . $logo->getClientOriginalExtension();
            $logo->move(public_path('uploads/empresa'), $nombreLogo);
            $data['logo'] = $nombreLogo;
        }

        if ($empresa) {
            $empresa->update($data);
        } else {
            Empresa::create($data);
        }

        return back()->with('success', 'Datos de empresa actualizados correctamente');
    }

    public function actualizarConfig(Request $request)
    {
        foreach ($request->config ?? [] as $clave => $valor) {
            // Cada opción se guarda como un par clave-valor en la tabla configuraciones
            Configuracion::set($clave, $valor);
        }
        return back()->with('success', 'Configuración actualizada');
    }
}
