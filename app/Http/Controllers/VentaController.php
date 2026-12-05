<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Venta;
use App\Models\VentaDetalle;
use App\Models\Producto;
use App\Models\Cliente;
use App\Models\TurnoCaja;
use App\Models\MovimientoInventario;
use App\Models\Empresa;
use App\Models\PuntoFidelidad;
use App\Models\Configuracion;
use Carbon\Carbon;

/** Controlador del punto de venta y de las ventas (CU10 Registrar venta, CU11 Anular venta, CU25 Consultar ventas). */
class VentaController extends Controller
{
    public function index(Request $request)
    {
        $query = Venta::with(['cliente', 'user']);

        if ($request->filled('buscar')) {
            $b = $request->buscar;
            $query->where('numero_ticket', 'LIKE', "%$b%");
        }
        if ($request->filled('fecha_desde')) {
            $query->whereDate('fecha_venta', '>=', $request->fecha_desde);
        }
        if ($request->filled('fecha_hasta')) {
            $query->whereDate('fecha_venta', '<=', $request->fecha_hasta);
        }
        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        $ventas = $query->orderByDesc('fecha_venta')->paginate(20);
        return view('ventas.index', compact('ventas'));
    }

    public function pos()
    {
        // Para vender, el usuario debe tener un turno de caja abierto
        $turnoActivo = TurnoCaja::where('user_id', auth()->id())
            ->where('estado', 'abierto')->first();

        if (!$turnoActivo) {
            return redirect()->route('caja.index')
                ->with('warning', 'Debe abrir un turno de caja antes de realizar ventas');
        }

        $productos = Producto::with('categoria')
            ->where('activo', true)
            ->orderByDesc('destacado')
            ->orderBy('nombre')
            ->limit(400)->get();

        $categorias = \App\Models\Categoria::where('activo', true)->orderBy('nombre')->get();
        $clientes = Cliente::where('activo', true)->orderBy('nombres')->limit(50)->get();

        return view('ventas.pos', compact('productos', 'categorias', 'clientes', 'turnoActivo'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'cliente_id' => 'nullable|exists:clientes,id',
            // Formas de pago de una venta: efectivo, tarjeta o transferencia
            'forma_pago' => 'required|in:efectivo,tarjeta,transferencia',
            'monto_recibido' => 'required|numeric|min:0',
            'descuento' => 'nullable|numeric|min:0',
            'observaciones' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.producto_id' => 'required|exists:productos,id',
            'items.*.cantidad' => 'required|numeric|min:0.001',
            'items.*.precio_unitario' => 'required|numeric|min:0',
        ]);

        $turnoActivo = TurnoCaja::where('user_id', auth()->id())
            ->where('estado', 'abierto')->first();

        if (!$turnoActivo) {
            return response()->json(['error' => 'No hay turno de caja abierto'], 400);
        }

        $empresa = Empresa::first();
        // Tasa de impuesto (IGV) configurada en los datos de la empresa
        $tasaImpuesto = $empresa ? $empresa->impuesto / 100 : 0;
        $impuestoIncluido = $empresa ? $empresa->impuesto_incluido : true;

        // Validaciones del servidor (las mismas que hace la pantalla del POS)
        $cantidades = [];
        foreach ($data['items'] as $item) {
            $cantidades[$item['producto_id']] = ($cantidades[$item['producto_id']] ?? 0) + $item['cantidad'];
        }
        foreach ($cantidades as $productoId => $cantidad) {
            $producto = Producto::find($productoId);
            // No se puede vender más de lo que hay en stock
            if ($producto->controla_stock && $cantidad > $producto->stock) {
                $mensaje = $producto->stock > 0
                    ? 'Solo quedan ' . rtrim(rtrim(number_format($producto->stock, 3, '.', ''), '0'), '.') . ' unidades de "' . $producto->nombre . '".'
                    : '"' . $producto->nombre . '" está agotado.';
                return response()->json(['error' => $mensaje], 422);
            }
        }

        // Transacción: venta, detalles, stock, turno y puntos se guardan juntos o no se guarda nada
        DB::beginTransaction();
        try {
            $subtotal = 0;
            $baseGravada = 0;

            foreach ($data['items'] as $item) {
                $producto = Producto::find($item['producto_id']);
                $itemSubtotal = $item['cantidad'] * $item['precio_unitario'];
                $subtotal += $itemSubtotal;
                if ($producto->aplica_impuesto) {
                    $baseGravada += $itemSubtotal;
                }
            }

            $descuento = $data['descuento'] ?? 0;
            // El descuento no puede superar el subtotal
            if ($descuento > $subtotal) {
                DB::rollBack();
                return response()->json(['error' => 'El descuento no puede ser mayor que el subtotal de la venta.'], 422);
            }

            // El descuento se reparte en proporción; el impuesto solo se calcula sobre los productos que lo aplican
            $factor = $subtotal > 0 ? ($subtotal - $descuento) / $subtotal : 0;
            $baseGravada = $baseGravada * $factor;
            $impuestoTotal = $impuestoIncluido
                ? $baseGravada - ($baseGravada / (1 + $tasaImpuesto))
                : $baseGravada * $tasaImpuesto;
            $total = $subtotal - $descuento + ($impuestoIncluido ? 0 : $impuestoTotal);

            // En efectivo, el monto recibido debe cubrir el total
            if ($data['forma_pago'] === 'efectivo' && round($data['monto_recibido'], 2) < round($total, 2)) {
                DB::rollBack();
                return response()->json(['error' => 'El monto recibido no cubre el total de la venta.'], 422);
            }

            $cambio = $data['monto_recibido'] - $total;
            if ($cambio < 0) $cambio = 0;

            // Generar número de ticket con la serie de Configuración > Facturación (por defecto T001)
            $serie = Configuracion::get('serie_ticket', 'T001') ?: 'T001';
            $ultimoTicket = Venta::where('serie', $serie)->orderByDesc('id')->first();
            $numero = $ultimoTicket ? ((int) substr($ultimoTicket->numero_ticket, -8)) + 1 : 1;
            // Número de ticket correlativo: T001-00000001, T001-00000002, ...
            $numeroTicket = $serie . '-' . str_pad($numero, 8, '0', STR_PAD_LEFT);

            $venta = Venta::create([
                'numero_ticket' => $numeroTicket,
                'tipo_comprobante' => 'TICKET',
                'serie' => $serie,
                'fecha_venta' => now(),
                'cliente_id' => $data['cliente_id'] ?? null,
                'user_id' => auth()->id(),
                'turno_caja_id' => $turnoActivo->id,
                'subtotal' => $impuestoIncluido ? $subtotal - $impuestoTotal : $subtotal,
                'descuento' => $descuento,
                'impuesto' => $impuestoTotal,
                'total' => $total,
                'monto_recibido' => $data['monto_recibido'],
                'cambio' => $cambio,
                'forma_pago' => $data['forma_pago'],
                'estado' => 'completada',
                'observaciones' => $data['observaciones'] ?? null,
            ]);

            foreach ($data['items'] as $item) {
                $producto = Producto::find($item['producto_id']);
                $itemSubtotal = $item['cantidad'] * $item['precio_unitario'];
                $itemImpuesto = ($producto->aplica_impuesto && !$impuestoIncluido)
                    ? $itemSubtotal * $factor * $tasaImpuesto : 0;

                VentaDetalle::create([
                    'venta_id' => $venta->id,
                    'producto_id' => $producto->id,
                    'codigo' => $producto->codigo,
                    'descripcion' => $producto->nombre,
                    'cantidad' => $item['cantidad'],
                    'precio_unitario' => $item['precio_unitario'],
                    'descuento' => 0,
                    'impuesto' => $itemImpuesto,
                    'subtotal' => $itemSubtotal,
                    'total' => $itemSubtotal + $itemImpuesto,
                ]);

                // Se descuenta el stock y se registra la salida en el kardex
                if ($producto->controla_stock) {
                    $stockAnterior = $producto->stock;
                    $stockNuevo = max(0, $stockAnterior - $item['cantidad']);
                    $producto->update(['stock' => $stockNuevo]);

                    MovimientoInventario::create([
                        'producto_id' => $producto->id,
                        'user_id' => auth()->id(),
                        'tipo' => 'salida',
                        'motivo' => 'Venta #' . $numeroTicket,
                        'cantidad' => $item['cantidad'],
                        'stock_anterior' => $stockAnterior,
                        'stock_nuevo' => $stockNuevo,
                        'referencia_tipo' => 'venta',
                        'referencia_id' => $venta->id,
                        'fecha' => now(),
                    ]);
                }
            }

            // Actualizar totales del turno
            $turnoActivo->increment('total_ventas', $total);
            $turnoActivo->increment('cantidad_ventas');
            if ($data['forma_pago'] === 'efectivo') {
                $turnoActivo->increment('total_efectivo', $total);
            } elseif ($data['forma_pago'] === 'tarjeta') {
                $turnoActivo->increment('total_tarjeta', $total);
            } else {
                $turnoActivo->increment('total_otros', $total);
            }

            // Puntos de fidelidad según Configuración > General (0.1 = 1 punto por cada S/ 10)
            if (!empty($data['cliente_id'])) {
                $cliente = Cliente::find($data['cliente_id']);
                $puntosPorMoneda = (float) Configuracion::get('puntos_por_moneda', 0.1);
                $puntos = floor(round($total * $puntosPorMoneda, 6));
                if ($puntos > 0) {
                    $saldoAnterior = $cliente->puntos_fidelidad;
                    $cliente->increment('puntos_fidelidad', $puntos);
                    PuntoFidelidad::create([
                        'cliente_id' => $cliente->id,
                        'venta_id' => $venta->id,
                        'tipo' => 'ganado',
                        'puntos' => $puntos,
                        'saldo_anterior' => $saldoAnterior,
                        'saldo_nuevo' => $saldoAnterior + $puntos,
                        'descripcion' => 'Venta ' . $numeroTicket,
                    ]);
                }
            }

            // Se confirman todos los cambios y se devuelve la ruta del ticket
            DB::commit();
            return response()->json([
                'success' => true,
                'venta_id' => $venta->id,
                'numero_ticket' => $numeroTicket,
                'redirect' => route('ventas.ticket', $venta->id),
            ]);

        } catch (\Exception $e) {
            // Si algo falla se deshacen todos los cambios
            DB::rollBack();
            return response()->json(['error' => 'Error al procesar venta: ' . $e->getMessage()], 500);
        }
    }

    public function show(Venta $venta)
    {
        $venta->load(['cliente', 'user', 'detalles.producto']);
        return view('ventas.show', compact('venta'));
    }

    public function ticket(Venta $venta)
    {
        $venta->load(['cliente', 'user', 'detalles']);
        return view('ventas.ticket', compact('venta'));
    }

    // Anular venta: devuelve el stock, descuenta el turno abierto y quita los puntos ganados
    public function anular(Venta $venta)
    {
        if ($venta->estado === 'anulada') {
            return back()->with('error', 'La venta ya está anulada');
        }

        DB::beginTransaction();
        try {
            // Devolver stock
            foreach ($venta->detalles as $detalle) {
                $producto = $detalle->producto;
                if ($producto && $producto->controla_stock) {
                    $stockAnterior = $producto->stock;
                    $stockNuevo = $stockAnterior + $detalle->cantidad;
                    $producto->update(['stock' => $stockNuevo]);

                    MovimientoInventario::create([
                        'producto_id' => $producto->id,
                        'user_id' => auth()->id(),
                        'tipo' => 'entrada',
                        'motivo' => 'Anulación venta #' . $venta->numero_ticket,
                        'cantidad' => $detalle->cantidad,
                        'stock_anterior' => $stockAnterior,
                        'stock_nuevo' => $stockNuevo,
                        'referencia_tipo' => 'venta_anulada',
                        'referencia_id' => $venta->id,
                        'fecha' => now(),
                    ]);
                }
            }

            // Si el turno sigue abierto, se descuenta la venta de sus totales para que el arqueo cuadre
            $turno = TurnoCaja::find($venta->turno_caja_id);
            if ($turno && $turno->estado === 'abierto') {
                $turno->decrement('total_ventas', $venta->total);
                $turno->decrement('cantidad_ventas');
                if ($venta->forma_pago === 'efectivo') {
                    $turno->decrement('total_efectivo', $venta->total);
                } elseif ($venta->forma_pago === 'tarjeta') {
                    $turno->decrement('total_tarjeta', $venta->total);
                } else {
                    $turno->decrement('total_otros', $venta->total);
                }
            }

            // Se quitan los puntos de fidelidad que el cliente ganó con esta venta
            $ganados = PuntoFidelidad::where('venta_id', $venta->id)->where('tipo', 'ganado')->sum('puntos');
            if ($venta->cliente_id && $ganados > 0) {
                $cliente = Cliente::find($venta->cliente_id);
                $saldoAnterior = $cliente->puntos_fidelidad;
                $quitar = min($ganados, $saldoAnterior);
                $cliente->decrement('puntos_fidelidad', $quitar);
                PuntoFidelidad::create([
                    'cliente_id' => $cliente->id,
                    'venta_id' => $venta->id,
                    'tipo' => 'ajuste',
                    'puntos' => -$quitar,
                    'saldo_anterior' => $saldoAnterior,
                    'saldo_nuevo' => $saldoAnterior - $quitar,
                    'descripcion' => 'Anulación venta ' . $venta->numero_ticket,
                ]);
            }

            // La venta no se borra: queda con estado 'anulada'
            $venta->update(['estado' => 'anulada']);
            DB::commit();

            return back()->with('success', 'Venta anulada correctamente');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error al anular: ' . $e->getMessage());
        }
    }
}
