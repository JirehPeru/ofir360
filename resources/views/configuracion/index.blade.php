@extends('layouts.app')
@section('title', 'Configuración')
@section('header', 'Configuración')
@section('subtitle', 'Datos del negocio, ventas y comprobantes')

@section('content')
@php
$tabs = ['empresa'=>['building','Datos de la empresa'],'general'=>['sliders-h','General'],'facturacion'=>['file-invoice','Facturación'],'ticket'=>['receipt','Ticket']];
@endphp
<div x-data="{ tab: 'empresa' }" class="grid grid-cols-1 lg:grid-cols-4 gap-5 items-start">
    <nav class="panel p-2 flex lg:flex-col gap-1 overflow-x-auto" aria-label="Secciones">
        @foreach($tabs as $k => [$ic,$lb])
            <button type="button" @click="tab='{{ $k }}'" :class="tab=='{{ $k }}' ? 'active' : ''" class="tab-link whitespace-nowrap"><i class="fas fa-{{ $ic }} w-4"></i>{{ $lb }}</button>
        @endforeach
    </nav>

    <div class="lg:col-span-3">
        {{-- Empresa --}}
        <form x-show="tab=='empresa'" method="POST" action="{{ route('configuracion.empresa') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div class="panel">
                <div class="panel-head"><div><h3 class="panel-title">Datos de la empresa</h3><p class="panel-sub">Aparecen en tickets y comprobantes</p></div></div>
                <div class="panel-body space-y-4">
                    <div class="flex items-center gap-4">
                        @if($empresa->logo)
                            <img src="{{ $empresa->logo_url }}" class="w-16 h-16 rounded-xl object-contain bg-slate-50 border border-slate-200 p-1.5" alt="Logo">
                        @else
                            <div class="w-16 h-16 rounded-xl bg-emerald-50 text-emerald-700 grid place-items-center text-2xl"><i class="fas fa-store"></i></div>
                        @endif
                        <div class="flex-1 min-w-0">
                            <label class="field-label">Logo</label>
                            <input type="file" name="logo" accept="image/png,image/jpeg,image/webp" class="input !h-auto">
                            <p class="field-help">PNG, JPG o WebP. Se usa en el menú, el ticket y la pestaña del navegador.</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <x-field class="md:col-span-2" label="Razón social" name="razon_social" :value="$empresa->razon_social" required />
                        <x-field label="Nombre comercial" name="nombre_comercial" :value="$empresa->nombre_comercial" />
                        <x-field label="RUC / NIT" name="ruc_nit" :value="$empresa->ruc_nit" />
                        <x-field class="md:col-span-2" label="Dirección" name="direccion" :value="$empresa->direccion" />
                        <x-field label="Ciudad" name="ciudad" :value="$empresa->ciudad" />
                        <x-field label="Teléfono" name="telefono" :value="$empresa->telefono" />
                        <x-field label="Correo electrónico" name="email" type="email" :value="$empresa->email" />
                        <x-field label="Sitio web" name="sitio_web" :value="$empresa->sitio_web" />
                    </div>
                </div>
            </div>

            <div class="panel">
                <div class="panel-head"><h3 class="panel-title">Moneda e impuestos</h3></div>
                <div class="panel-body space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <x-field label="Símbolo" name="moneda" :value="$empresa->moneda ?? 'S/'" required maxlength="10" />
                        <div>
                            <label class="field-label" for="f-codigo_moneda">Moneda <span class="text-red-500">*</span></label>
                            <select id="f-codigo_moneda" name="codigo_moneda" required class="input">
                                @foreach(['PEN'=>'Sol peruano (PEN)','USD'=>'Dólar (USD)','EUR'=>'Euro (EUR)','MXN'=>'Peso mexicano (MXN)','COP'=>'Peso colombiano (COP)','ARS'=>'Peso argentino (ARS)','CLP'=>'Peso chileno (CLP)','BOB'=>'Boliviano (BOB)','VES'=>'Bolívar (VES)'] as $cod => $nom)
                                    <option value="{{ $cod }}" @selected(($empresa->codigo_moneda ?? 'PEN') == $cod)>{{ $nom }}</option>
                                @endforeach
                            </select>
                        </div>
                        <x-field label="Impuesto (%)" name="impuesto" type="number" :value="$empresa->impuesto ?? 18" required step="0.01" />
                    </div>
                    <label class="flex items-center gap-2.5 text-sm text-slate-700"><input type="hidden" name="impuesto_incluido" value="0"><input type="checkbox" name="impuesto_incluido" value="1" @checked($empresa->impuesto_incluido ?? true)> Los precios ya incluyen impuesto</label>
                </div>
            </div>

            <div class="panel">
                <div class="panel-head"><h3 class="panel-title">Mensajes del ticket</h3></div>
                <div class="panel-body space-y-4">
                    <x-field label="Mensaje de despedida" name="mensaje_ticket" :value="$empresa->mensaje_ticket ?? '¡Gracias por su compra!'" />
                    <x-field label="Términos y condiciones" name="terminos_condiciones" type="textarea" :value="$empresa->terminos_condiciones" rows="3" />
                </div>
            </div>
            <div class="flex justify-end"><button class="btn btn-primary"><i class="fas fa-save"></i>Guardar datos de la empresa</button></div>
        </form>

        {{-- General --}}
        <form x-show="tab=='general'" x-cloak method="POST" action="{{ route('configuracion.general') }}" class="panel">
            @csrf
            <div class="panel-head"><h3 class="panel-title">Parámetros generales</h3></div>
            <div class="panel-body space-y-4">
                <div><label class="field-label">Puntos por unidad de moneda gastada</label><input type="number" step="0.01" name="config[puntos_por_moneda]" value="{{ $configs['puntos_por_moneda'] ?? '0.1' }}" class="input"><p class="field-help">Ejemplo: 0.1 equivale a 1 punto por cada 10 unidades gastadas.</p></div>
                <div><label class="field-label">Días de aviso por vencimiento</label><input type="number" name="config[dias_aviso_vencimiento]" value="{{ $configs['dias_aviso_vencimiento'] ?? '30' }}" class="input"></div>
                <div><label class="field-label">Stock mínimo predeterminado</label><input type="number" name="config[stock_minimo_default]" value="{{ $configs['stock_minimo_default'] ?? '5' }}" class="input"></div>
                <div class="flex justify-end"><button class="btn btn-primary"><i class="fas fa-save"></i>Guardar</button></div>
            </div>
        </form>

        {{-- Facturación --}}
        <form x-show="tab=='facturacion'" x-cloak method="POST" action="{{ route('configuracion.general') }}" class="panel">
            @csrf
            <div class="panel-head"><div><h3 class="panel-title">Series de comprobantes</h3><p class="panel-sub">Prefijo de numeración de cada documento</p></div></div>
            <div class="panel-body space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div><label class="field-label">Serie de ticket</label><input name="config[serie_ticket]" value="{{ $configs['serie_ticket'] ?? 'T001' }}" class="input"></div>
                    <div><label class="field-label">Serie de boleta</label><input name="config[serie_boleta]" value="{{ $configs['serie_boleta'] ?? 'B001' }}" class="input"></div>
                    <div><label class="field-label">Serie de factura</label><input name="config[serie_factura]" value="{{ $configs['serie_factura'] ?? 'F001' }}" class="input"></div>
                </div>
                <div class="flex justify-end"><button class="btn btn-primary"><i class="fas fa-save"></i>Guardar</button></div>
            </div>
        </form>

        {{-- Ticket --}}
        <form x-show="tab=='ticket'" x-cloak method="POST" action="{{ route('configuracion.general') }}" class="panel">
            @csrf
            <div class="panel-head"><h3 class="panel-title">Impresión de tickets</h3></div>
            <div class="panel-body space-y-4">
                <div class="max-w-xs"><label class="field-label">Ancho del papel</label>
                    <select name="config[ancho_ticket]" class="input">
                        @foreach([58,80] as $ancho)<option value="{{ $ancho }}" @selected(($configs['ancho_ticket'] ?? 80) == $ancho)>{{ $ancho }} mm</option>@endforeach
                    </select>
                </div>
                <label class="flex items-center gap-2.5 text-sm text-slate-700"><input type="hidden" name="config[imprimir_auto]" value="0"><input type="checkbox" name="config[imprimir_auto]" value="1" @checked(!empty($configs['imprimir_auto']))> Abrir el ticket automáticamente al cobrar</label>
                <label class="flex items-center gap-2.5 text-sm text-slate-700"><input type="hidden" name="config[mostrar_logo_ticket]" value="0"><input type="checkbox" name="config[mostrar_logo_ticket]" value="1" @checked(!empty($configs['mostrar_logo_ticket']))> Mostrar el logo en el ticket</label>
                <div class="flex justify-end"><button class="btn btn-primary"><i class="fas fa-save"></i>Guardar</button></div>
            </div>
        </form>
    </div>
</div>
@endsection
