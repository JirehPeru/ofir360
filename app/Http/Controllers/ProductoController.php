<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;
use App\Models\Configuracion;
use App\Models\Categoria;
use App\Models\Proveedor;
use App\Models\MovimientoInventario;

/** Controlador del módulo Productos e inventario (CU03 Registrar producto, CU04 Ajustar stock, CU05 Buscar producto). */
class ProductoController extends Controller
{
    public function index(Request $request)
    {
        $query = Producto::with(['categoria', 'proveedor']);

        if ($request->filled('buscar')) {
            $b = $request->buscar;
            $query->where(function($q) use ($b) {
                $q->where('nombre', 'LIKE', "%$b%")
                  ->orWhere('codigo', 'LIKE', "%$b%")
                  ->orWhere('codigo_barras', 'LIKE', "%$b%");
            });
        }

        if ($request->filled('categoria_id')) {
            $query->where('categoria_id', $request->categoria_id);
        }

        if ($request->filled('estado')) {
            if ($request->estado === 'activo') $query->where('activo', true);
            if ($request->estado === 'inactivo') $query->where('activo', false);
            if ($request->estado === 'stock_bajo') {
                // Stock bajo: el stock actual es menor o igual al stock mínimo
                $query->where('controla_stock', true)->whereColumn('stock', '<=', 'stock_minimo');
            }
        }

        $productos = $query->orderBy('nombre')->paginate(15);
        $categorias = Categoria::where('activo', true)->orderBy('nombre')->get();

        return view('productos.index', compact('productos', 'categorias'));
    }

    public function create()
    {
        $categorias = Categoria::where('activo', true)->orderBy('nombre')->get();
        $proveedores = Proveedor::where('activo', true)->orderBy('razon_social')->get();
        // Código sugerido del nuevo producto: P000001, P000002, ...
        $codigo = 'P' . str_pad(Producto::count() + 1, 6, '0', STR_PAD_LEFT);

        // Stock mínimo sugerido para el producto nuevo (Configuración > General)
        $stockMinimoDefault = Configuracion::get('stock_minimo_default', 5);
        return view('productos.create', compact('categorias', 'proveedores', 'codigo', 'stockMinimoDefault'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            // Validación del formulario: el código no se puede repetir y los precios no pueden ser negativos
            'codigo' => 'required|string|max:50|unique:productos,codigo',
            'codigo_barras' => 'nullable|string|max:50',
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'categoria_id' => 'nullable|exists:categorias,id',
            'proveedor_id' => 'nullable|exists:proveedores,id',
            'unidad_medida' => 'required|string|max:20',
            'precio_compra' => 'required|numeric|min:0',
            'precio_venta' => 'required|numeric|min:0',
            'precio_mayoreo' => 'nullable|numeric|min:0',
            'cantidad_mayoreo' => 'nullable|integer|min:0',
            'stock' => 'required|numeric|min:0',
            'stock_minimo' => 'required|numeric|min:0',
            'stock_maximo' => 'nullable|numeric|min:0',
            'controla_stock' => 'nullable|boolean',
            'aplica_impuesto' => 'nullable|boolean',
            'fecha_vencimiento' => 'nullable|date',
            'lote' => 'nullable|string|max:50',
            'ubicacion' => 'nullable|string|max:100',
            'imagen' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'destacado' => 'nullable|boolean',
        ]);

        $data['controla_stock'] = $request->boolean('controla_stock', true);
        $data['aplica_impuesto'] = $request->boolean('aplica_impuesto', true);
        $data['destacado'] = $request->boolean('destacado');
        $data['activo'] = true;

        if ($request->hasFile('imagen')) {
            // La imagen se recorta a 600x600 px para que todas se vean iguales
            $data['imagen'] = $this->guardarImagenEstandar($request->file('imagen'));
        }

        $producto = Producto::create($data);

        // El stock inicial queda registrado como un movimiento de entrada en el kardex
        if ($producto->stock > 0) {
            MovimientoInventario::create([
                'producto_id' => $producto->id,
                'user_id' => auth()->id(),
                'tipo' => 'entrada',
                'motivo' => 'Stock inicial',
                'cantidad' => $producto->stock,
                'stock_anterior' => 0,
                'stock_nuevo' => $producto->stock,
                'fecha' => now(),
            ]);
        }

        return redirect()->route('productos.index')->with('success', 'Producto creado correctamente');
    }

    public function show(Producto $producto)
    {
        $producto->load(['categoria', 'proveedor']);
        // Últimos 20 movimientos de inventario del producto
        $movimientos = MovimientoInventario::with('user')
            ->where('producto_id', $producto->id)
            ->orderByDesc('fecha')
            ->limit(20)
            ->get();

        return view('productos.show', compact('producto', 'movimientos'));
    }

    public function edit(Producto $producto)
    {
        $categorias = Categoria::where('activo', true)->orderBy('nombre')->get();
        $proveedores = Proveedor::where('activo', true)->orderBy('razon_social')->get();
        return view('productos.edit', compact('producto', 'categorias', 'proveedores'));
    }

    public function update(Request $request, Producto $producto)
    {
        $data = $request->validate([
            'codigo' => 'required|string|max:50|unique:productos,codigo,' . $producto->id,
            'codigo_barras' => 'nullable|string|max:50',
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'categoria_id' => 'nullable|exists:categorias,id',
            'proveedor_id' => 'nullable|exists:proveedores,id',
            'unidad_medida' => 'required|string|max:20',
            'precio_compra' => 'required|numeric|min:0',
            'precio_venta' => 'required|numeric|min:0',
            'precio_mayoreo' => 'nullable|numeric|min:0',
            'cantidad_mayoreo' => 'nullable|integer|min:0',
            'stock_minimo' => 'required|numeric|min:0',
            'stock_maximo' => 'nullable|numeric|min:0',
            'fecha_vencimiento' => 'nullable|date',
            'lote' => 'nullable|string|max:50',
            'ubicacion' => 'nullable|string|max:100',
            'imagen' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $data['controla_stock'] = $request->boolean('controla_stock', true);
        $data['aplica_impuesto'] = $request->boolean('aplica_impuesto', true);
        $data['destacado'] = $request->boolean('destacado');
        $data['activo'] = $request->boolean('activo', true);

        if ($request->hasFile('imagen')) {
            if ($producto->imagen && file_exists(public_path('uploads/productos/' . $producto->imagen))) {
                @unlink(public_path('uploads/productos/' . $producto->imagen));
            }
            $data['imagen'] = $this->guardarImagenEstandar($request->file('imagen'));
        }

        $producto->update($data);
        return redirect()->route('productos.index')->with('success', 'Producto actualizado correctamente');
    }

    public function destroy(Producto $producto)
    {
        // No se elimina el producto: se desactiva para no perder ventas y compras relacionadas
        $producto->update(['activo' => false]);
        return redirect()->route('productos.index')->with('success', 'Producto desactivado correctamente');
    }

    public function ajusteStock(Request $request, Producto $producto)
    {
        $data = $request->validate([
            'tipo' => 'required|in:entrada,salida,ajuste,merma',
            'cantidad' => 'required|numeric|min:0.001',
            'motivo' => 'required|string|max:100',
            'observaciones' => 'nullable|string',
        ]);

        // Ajuste de stock: entrada suma, salida y merma restan (sin bajar de 0) y ajuste fija el valor contado
        $stockAnterior = $producto->stock;
        $cantidad = $data['cantidad'];

        if ($data['tipo'] === 'entrada') {
            $stockNuevo = $stockAnterior + $cantidad;
        } elseif (in_array($data['tipo'], ['salida', 'merma'])) {
            $stockNuevo = max(0, $stockAnterior - $cantidad);
        } else {
            $stockNuevo = $cantidad;
        }

        $producto->update(['stock' => $stockNuevo]);

        // Todo cambio de stock queda registrado con el stock anterior, el nuevo y el usuario
        MovimientoInventario::create([
            'producto_id' => $producto->id,
            'user_id' => auth()->id(),
            'tipo' => $data['tipo'],
            'motivo' => $data['motivo'],
            'cantidad' => $cantidad,
            'stock_anterior' => $stockAnterior,
            'stock_nuevo' => $stockNuevo,
            'observaciones' => $data['observaciones'] ?? null,
            'fecha' => now(),
        ]);

        return back()->with('success', 'Movimiento de inventario registrado');
    }

    public function buscarApi(Request $request)
    {
        $b = $request->q;
        // Búsqueda para el punto de venta: por nombre, código o código de barras
        $productos = Producto::with('categoria')
            ->where('activo', true)
            ->where(function($q) use ($b) {
                $q->where('nombre', 'LIKE', "%$b%")
                  ->orWhere('codigo', 'LIKE', "%$b%")
                  ->orWhere('codigo_barras', 'LIKE', "%$b%");
            })
            ->limit(15)
            ->get();

        return response()->json($productos);
    }

    /**
     * Estándar de imagen de producto: cuadrada 1:1, 600x600 px, JPG, fondo blanco.
     * Recorta desde el centro, de modo que todas las fotos se vean uniformes.
     */
    private function guardarImagenEstandar(\Illuminate\Http\UploadedFile $archivo): string
    {
        $dir = public_path('uploads/productos');
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }
        $nombre = 'p_' . bin2hex(random_bytes(8)) . '.jpg';

        if (!function_exists('imagecreatetruecolor')) {
            // Sin la extensión GD: se guarda tal cual (ya validada como imagen)
            $nombre = 'p_' . bin2hex(random_bytes(8)) . '.' . $archivo->guessExtension();
            $archivo->move($dir, $nombre);
            return $nombre;
        }

        $ruta = $archivo->getRealPath();
        $info = getimagesize($ruta);
        $origen = match ($info[2] ?? null) {
            IMAGETYPE_JPEG => imagecreatefromjpeg($ruta),
            IMAGETYPE_PNG => imagecreatefrompng($ruta),
            IMAGETYPE_WEBP => function_exists('imagecreatefromwebp') ? imagecreatefromwebp($ruta) : false,
            default => false,
        };
        if (!$origen) {
            $archivo->move($dir, $nombre);
            return $nombre;
        }

        $w = imagesx($origen);
        $h = imagesy($origen);
        $lado = min($w, $h);
        $lienzo = imagecreatetruecolor(600, 600);
        imagefill($lienzo, 0, 0, imagecolorallocate($lienzo, 255, 255, 255));
        imagecopyresampled($lienzo, $origen, 0, 0, intdiv($w - $lado, 2), intdiv($h - $lado, 2), 600, 600, $lado, $lado);
        imagejpeg($lienzo, $dir . DIRECTORY_SEPARATOR . $nombre, 86);
        imagedestroy($origen);
        imagedestroy($lienzo);

        return $nombre;
    }
}
