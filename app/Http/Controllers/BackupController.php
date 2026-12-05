<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Artisan;
use App\Models\Backup;

/** Controlador de copias de seguridad: crear, descargar, restaurar y reiniciar el sistema (CU22, CU23 y CU27). */
class BackupController extends Controller
{
    public function index()
    {
        $backups = Backup::with('user')->orderByDesc('created_at')->paginate(15);
        return view('backup.index', compact('backups'));
    }

    public function crear(Request $request)
    {
        try {
            $directorio = storage_path('app/backups');
            if (!is_dir($directorio)) mkdir($directorio, 0755, true);

            $nombreArchivo = 'backup_' . date('Y-m-d_His') . '.sql';
            $rutaArchivo = $directorio . DIRECTORY_SEPARATOR . $nombreArchivo;

            // La copia es un archivo .sql con la estructura y los datos de todas las tablas
            $sql = $this->generarSqlBackup();
            file_put_contents($rutaArchivo, $sql);

            $backup = Backup::create([
                'nombre' => $request->nombre ?? 'Backup ' . now()->format('d/m/Y H:i'),
                'archivo' => $nombreArchivo,
                'tamano' => filesize($rutaArchivo),
                'tipo' => 'manual',
                'user_id' => auth()->id(),
                'observaciones' => $request->observaciones,
            ]);

            return back()->with('success', 'Copia de seguridad creada: ' . $nombreArchivo);
        } catch (\Exception $e) {
            return back()->with('error', 'Error al crear backup: ' . $e->getMessage());
        }
    }

    public function descargar(Backup $backup)
    {
        $ruta = storage_path('app/backups/' . $backup->archivo);
        if (!file_exists($ruta)) {
            return back()->with('error', 'El archivo no existe');
        }
        return response()->download($ruta);
    }

    public function restaurar(Request $request)
    {
        $request->validate(['backup_id' => 'required|exists:backups,id']);

        try {
            $backup = Backup::findOrFail($request->backup_id);
            $ruta = storage_path('app/backups/' . $backup->archivo);

            if (!file_exists($ruta)) {
                return back()->with('error', 'Archivo de backup no encontrado');
            }

            $sql = file_get_contents($ruta);
            // Restaurar: se ejecuta el archivo .sql de la copia sobre la base de datos
            DB::unprepared($sql);

            $this->registrarCopiasDelDisco();
            return back()->with('success', 'Sistema restaurado correctamente desde el backup');
        } catch (\Exception $e) {
            return back()->with('error', 'Error al restaurar: ' . $e->getMessage());
        }
    }

    public function restaurarArchivo(Request $request)
    {
        $request->validate([
            'archivo' => 'required|file|mimes:sql,txt',
        ]);

        try {
            $sql = file_get_contents($request->file('archivo')->getRealPath());
            DB::unprepared($sql);
            $this->registrarCopiasDelDisco();
            return back()->with('success', 'Sistema restaurado correctamente desde el archivo subido');
        } catch (\Exception $e) {
            return back()->with('error', 'Error al restaurar: ' . $e->getMessage());
        }
    }

    public function eliminar(Backup $backup)
    {
        $ruta = storage_path('app/backups/' . $backup->archivo);
        if (file_exists($ruta)) @unlink($ruta);
        $backup->delete();
        return back()->with('success', 'Backup eliminado');
    }

    public function resetear(Request $request)
    {
        $request->validate([
            'confirmacion' => 'required|in:RESETEAR',
            'password' => 'required',
        ]);

        // Para reiniciar se exige escribir RESETEAR y la contraseña del administrador
        if (!\Hash::check($request->password, auth()->user()->password)) {
            return back()->with('error', 'Contraseña incorrecta');
        }

        try {
            // Crear backup automático antes de resetear
            $directorio = storage_path('app/backups');
            if (!is_dir($directorio)) mkdir($directorio, 0755, true);
            $nombreArchivo = 'backup_pre_reset_' . date('Y-m-d_His') . '.sql';
            file_put_contents($directorio . DIRECTORY_SEPARATOR . $nombreArchivo, $this->generarSqlBackup());

            Backup::create([
                'nombre' => 'Backup automático pre-reset',
                'archivo' => $nombreArchivo,
                'tamano' => filesize($directorio . DIRECTORY_SEPARATOR . $nombreArchivo),
                'tipo' => 'automatico',
                'user_id' => auth()->id(),
                'observaciones' => 'Generado automáticamente antes de resetear el sistema',
            ]);

            // Resetear datos transaccionales
            $tablasResetear = [
                'venta_detalles', 'ventas',
                'compra_detalles', 'compras',
                'movimientos_inventario', 'movimientos_caja',
                'turnos_caja', 'puntos_fidelidad',
                'productos', 'clientes', 'proveedores',
                'categorias', 'promociones',
            ];

            // Se vacían las tablas de operación; se conservan usuarios, roles, configuración y empresa
            DB::statement('SET FOREIGN_KEY_CHECKS=0');
            foreach ($tablasResetear as $tabla) {
                if (Schema::hasTable($tabla)) {
                    DB::table($tabla)->truncate();
                }
            }
            DB::statement('SET FOREIGN_KEY_CHECKS=1');

            return redirect()->route('dashboard')
                ->with('success', 'Sistema reseteado. Se ha conservado: usuarios, configuración y empresa.');
        } catch (\Exception $e) {
            return back()->with('error', 'Error al resetear: ' . $e->getMessage());
        }
    }

    /**
     * Al restaurar, la tabla de copias vuelve al estado de la copia: se vuelven a listar
     * las copias que siguen guardadas en el disco para que se puedan descargar o eliminar.
     */
    private function registrarCopiasDelDisco(): void
    {
        $directorio = storage_path('app/backups');
        if (!is_dir($directorio)) return;
        foreach (glob($directorio . DIRECTORY_SEPARATOR . '*.sql') as $ruta) {
            $archivo = basename($ruta);
            if (!Backup::where('archivo', $archivo)->exists()) {
                Backup::create([
                    'nombre' => 'Copia ' . $archivo,
                    'archivo' => $archivo,
                    'tamano' => filesize($ruta),
                    'tipo' => str_contains($archivo, 'pre_reset') ? 'automatico' : 'manual',
                    'user_id' => null,
                ]);
            }
        }
    }

    private function generarSqlBackup(): string
    {
        $sql = "-- Ofir360 - Copia de seguridad\n";
        $sql .= "-- Fecha: " . now()->format('Y-m-d H:i:s') . "\n";
        $sql .= "-- Usuario: " . auth()->user()->name . "\n\n";
        $sql .= "SET FOREIGN_KEY_CHECKS=0;\n\n";

        $tablas = DB::select('SHOW TABLES');
        $dbName = DB::getDatabaseName();
        $key = "Tables_in_$dbName";

        foreach ($tablas as $t) {
            $tabla = $t->$key;
            $sql .= "DROP TABLE IF EXISTS `$tabla`;\n";
            $createRow = DB::select("SHOW CREATE TABLE `$tabla`");
            $sql .= $createRow[0]->{'Create Table'} . ";\n\n";

            $rows = DB::table($tabla)->get();
            foreach ($rows as $row) {
                $values = [];
                foreach ((array)$row as $val) {
                    if ($val === null) {
                        $values[] = 'NULL';
                    } else {
                        $values[] = "'" . str_replace(['\\', "'"], ['\\\\', "\\'"], $val) . "'";
                    }
                }
                $sql .= "INSERT INTO `$tabla` VALUES (" . implode(',', $values) . ");\n";
            }
            $sql .= "\n";
        }

        $sql .= "SET FOREIGN_KEY_CHECKS=1;\n";
        return $sql;
    }
}
