<?php

namespace App\Http\Controllers\Solicitud;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SolicitudAutorizacion;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Traits\FiltroFechas;

class SolicitudAutorizacionController extends Controller
{
    use FiltroFechas;
    
public function index()
{
    return view('solicitudes.index');
}

public function getSolicitudes(Request $request)
{
    $user = auth()->user();
    $destinatario = $request->input('destinatario');
    $fechaInicio = $request->input('fecha_inicio');
    $fechaFin = $request->input('fecha_fin');

    // =====================================================
    // 🔹 BASE QUERY
    // =====================================================
    $query = SolicitudAutorizacion::with(['usuario.agencia'])
        ->where(function ($q) {
            $q->whereNull('estado_cumplimiento')
              ->orWhere('estado_cumplimiento', 'pendiente')
              ->orWhereNull('estado_gerencia')
              ->orWhere('estado_gerencia', 'pendiente');
        });


    // =====================================================
    // 🔹 FILTRO MANUAL POR DESTINATARIO (si usuario lo usa)
    // =====================================================
    if (!empty($destinatario) && $destinatario !== 'todos') {
        $query->whereRaw("LOWER(TRIM(destinatario)) = ?", [strtolower(trim($destinatario))]);
    }

    // =====================================================
    // 🔹 FILTRO POR RANGO DE FECHAS
    // =====================================================
    if ($request->filled('fecha_inicio') && $request->filled('fecha_fin')) {
        try {
            $query->whereBetween('created_at', [
                \Carbon\Carbon::parse($request->fecha_inicio)->startOfDay(),
                \Carbon\Carbon::parse($request->fecha_fin)->endOfDay()
            ]);
        } catch (\Exception $e) {}
    }

    // =====================================================
    // 🔹 PERMISOS (SALTAR SI ES SUPER ADMIN)
    // =====================================================
// =====================================================
// 🔹 PERMISOS (SALTAR SI ES SUPER ADMIN)
// =====================================================
if (!$user->hasRole('Super Admin')) {

    // Si no tiene ningún permiso → no ve nada
    if (
        !$user->can('Ver-todas-solicitudes-entrantes') &&
        !$user->can('Ver-solicitudes-cumplimiento') &&
        !$user->can('Ver-solicitudes-agencia')
    ) {
        return response()->json(['data' => []]);
    }

    // -------------------------------------------------
    // 1️⃣ Ver-todas-solicitudes-entrantes → ve todo
    // -------------------------------------------------
    if ($user->can('Ver-todas-solicitudes-entrantes')) {
        // No aplicar restricciones
    } else {

        // -------------------------------------------------
        // 2️⃣ Acumulador de destinatarios permitidos
        // -------------------------------------------------
        $destinatariosPermitidos = [];

        // Permiso de cumplimiento
        if ($user->can('Ver-solicitudes-cumplimiento')) {
            $destinatariosPermitidos[] = 'cumplimiento';
            $destinatariosPermitidos[] = 'ambos';
        }

        // Permiso de agencia
        if ($user->can('Ver-solicitudes-agencia')) {
            $destinatariosPermitidos[] = 'gerencia';
            $destinatariosPermitidos[] = 'ambos';
        }

        // Aplicar filtro acumulado
        if (!empty($destinatariosPermitidos)) {
            $query->whereIn(
                \DB::raw("LOWER(TRIM(destinatario))"),
                array_unique($destinatariosPermitidos)
            );
        }

        // -------------------------------------------------
        // 3️⃣ Jefe de Agencia → filtrar por su agencia
        // -------------------------------------------------
        if ($user->can('Ver-solicitudes-agencia') && $user->hasRole('Jefe de Agencia')) {
            $query->where('agencia_id', $user->idagencia);

        }
    }
}


    // =====================================================
    // 🔹 OBTENER RESULTADOS
    // =====================================================
    $solicitudes = $query->latest()->get();

    // =====================================================
    // 🔹 FORMATO PARA DATATABLES
    // =====================================================
    $data = $solicitudes->map(function ($s) {
        return [
            'id' => $s->id,
            'login' => $s->usuario->login ?? 'N/A',
            'tipo_de_usuario' => $s->usuario->tipo_de_usuario ?? 'N/A',
            'nombre' => $s->agencia->nombre ?? 'Sin agencia',
            'destinatario' => $s->destinatario ?? '---',
            'estado_cumplimiento' => ucfirst($s->estado_cumplimiento ?? 'Pendiente'),
            'estado_gerencia' => ucfirst($s->estado_gerencia ?? 'Pendiente'),
            'created_at' => $s->created_at 
                ? $s->created_at->format('d/m/Y H:i')
                : 'N/A',

            'acciones' => '
                <div class="flex justify-center gap-2">
                    <a href="' . route('solicitudes.show', $s->id) . '" 
                       class="px-3 py-1 rounded-lg bg-[#013d7b] text-white hover:bg-blue-800 transition">
                       Ver
                    </a>
                </div>
            ',
        ];
    });

    return response()->json(['data' => $data]);
}


public function show(SolicitudAutorizacion $solicitud)
{
    $user = auth()->user();

    // ==========================================
    // 🔐 SUPER ADMIN Y PERMISOS GLOBALES
    // ==========================================
    if ($user->hasRole('Super Admin') || $user->can('Ver-todas-solicitudes-entrantes')) {
        return $this->renderShowView($solicitud, $user);
    }

    $dest = strtolower($solicitud->destinatario);

    // ==========================================
    // 🔵 1. Solicitudes para CUMPLIMIENTO
    // ==========================================
    if (in_array($dest, ['cumplimiento', 'ambos'])) {

        // Permiso directo
        if ($user->can('Ver-solicitudes-cumplimiento')) {
            return $this->renderShowView($solicitud, $user);
        }

        // Jefe de Agencia → validar agencia de la solicitud (HISTÓRICA)
        if ($user->hasRole('Jefe de Agencia')) {
            if ($solicitud->agencia_id == $user->idagencia) {
                return $this->renderShowView($solicitud, $user);
            }
        }
    }

    // ==========================================
    // 🟢 2. Solicitudes para GERENCIA / AGENCIA
    // ==========================================
    if (in_array($dest, ['gerencia', 'ambos'])) {

        if ($user->can('Ver-solicitudes-agencia')) {

            // Jefe de Agencia → validar agencia almacenada en la solicitud
            if ($user->hasRole('Jefe de Agencia')) {
                if ($solicitud->agencia_id != $user->idagencia) {
                    abort(403, 'No tienes permiso para ver esta solicitud.');
                }
            }

            return $this->renderShowView($solicitud, $user);
        }
    }

    // ==========================================
    // ❌ ACCESO DENEGADO
    // ==========================================
    abort(404, 'No tienes permiso para ver esta solicitud.');
}



/**
 * Renderiza la vista show con las variables necesarias
 */
private function renderShowView($solicitud, $user)
{
    $puedeAutorizarCumplimiento = $user->can('actualizar-solicitudes-cumplimiento') &&
        ($solicitud->estado_cumplimiento === null || $solicitud->estado_cumplimiento === 'pendiente');

    $puedeAutorizarGerencia = $user->can('actualizar-solicitudes-agencia') &&
        ($solicitud->estado_gerencia === null || $solicitud->estado_gerencia === 'pendiente');

    return view('solicitudes.show', compact(
        'solicitud',
        'puedeAutorizarCumplimiento',
        'puedeAutorizarGerencia'
    ));
}



    public function actualizarEstado(Request $request, SolicitudAutorizacion $solicitud)
    {
        $request->validate([
            'estado' => 'required|in:autorizado,rechazado',
            'tipo' => 'required|in:cumplimiento,gerencia',
            'comentario' => 'nullable|string|max:2000',
        ]);

        $estado = $request->estado;
        $tipo = $request->tipo;
        $comentario = trim($request->comentario);

        // 🔹 CUMPLIMIENTO
        if ($tipo === 'cumplimiento' && auth()->user()->can('actualizar-solicitudes-cumplimiento')) {
            $solicitud->estado_cumplimiento = $estado;

            if ($estado === 'autorizado') {
                $solicitud->mensaje_autorizacionC = $comentario;
            } elseif ($estado === 'rechazado') {
                $solicitud->mensaje_rechazadoC = $comentario;
            }

            if ($solicitud->destinatario === 'cumplimiento') {
                $solicitud->estado_gerencia = $estado;
            }
        }

        // 🔹 GERENCIA
        if ($tipo === 'gerencia' && auth()->user()->can('actualizar-solicitudes-agencia')) {
            $solicitud->estado_gerencia = $estado;

            if ($estado === 'autorizado') {
                $solicitud->mensaje_autorizacionJ = $comentario;
            } elseif ($estado === 'rechazado') {
                $solicitud->mensaje_rechazadoJ = $comentario;
            }

            if ($solicitud->destinatario === 'gerencia') {
                $solicitud->estado_cumplimiento = $estado;
            }
        }

        $solicitud->autorizacion_completa =
            $solicitud->estado_cumplimiento === 'autorizado' &&
            $solicitud->estado_gerencia === 'autorizado';

        $solicitud->save();

        return redirect()->back()->with('success', 'Estado y comentario actualizados correctamente.');
    }



    public function autorizadas()
{
    // Solo devuelve la vista Blade
    return view('solicitudes.autorizadas');
}

public function getSolicitudesAutorizadas(Request $request)
{
    $user = auth()->user();
    $destinatario = $request->input('destinatario');
    $fechaInicio = $request->input('fecha_inicio');
    $fechaFin = $request->input('fecha_fin');

    // 🔹 Base query: solicitudes autorizadas
    $query = SolicitudAutorizacion::with(['usuario.agencia'])
        ->where('estado_cumplimiento', 'autorizado')
        ->where('estado_gerencia', 'autorizado');

    // 🔹 Filtro por destinatario
    if (!empty($destinatario) && $destinatario !== 'todos') {
        $query->whereRaw("LOWER(TRIM(destinatario)) = ?", [strtolower(trim($destinatario))]);
    }

    // 🔹 Filtro por rango de fechas
        // ⭐ APLICAR TRAIT DE FECHAS
        $query = $this->FiltrarporFechas(
            $query,
            $request->fecha_inicio,
            $request->fecha_fin,
            'updated_at'
        );

    // =====================================================
    // 🔹 PERMISOS Y ROLES (SALTAR SI ES SUPER ADMIN)
    // =====================================================
    if (!$user->hasRole('Super Admin')) {

        // Si no tiene ningún permiso → no ve nada
        if (
            !$user->can('Ver-todas-solicitudes-entrantes') &&
            !$user->can('Ver-solicitudes-cumplimiento-autorizadas') &&
            !$user->can('Ver-solicitudes-agencia-autorizadas')
        ) {
            return response()->json(['data' => []]);
        }

        // 1️⃣ Si tiene permiso global → ve todo
        if ($user->can('Ver-todas-solicitudes-entrantes')) {
            // No aplicar restricciones
        } else {

            // 2️⃣ Acumulador de destinatarios permitidos
            $destinatariosPermitidos = [];

            // Cumplimiento
            if ($user->can('Ver-solicitudes-cumplimiento-autorizadas')) {
                $destinatariosPermitidos[] = 'cumplimiento';
                $destinatariosPermitidos[] = 'ambos';
            }

            // Agencia (Gerencia)
            if ($user->can('Ver-solicitudes-agencia-autorizadas')) {
                $destinatariosPermitidos[] = 'gerencia';
                $destinatariosPermitidos[] = 'ambos';
            }

            // Aplicar filtro acumulado de destinatarios
            if (!empty($destinatariosPermitidos)) {
                $query->whereIn(
                    \DB::raw("LOWER(TRIM(destinatario))"),
                    array_unique($destinatariosPermitidos)
                );
            }

            // 3️⃣ Filtro exclusivo del Jefe de Agencia
            if ($user->can('Ver-solicitudes-agencia-autorizadas') && $user->hasRole('Jefe de Agencia')) {
                $query->where('agencia_id', $user->idagencia);
            }

            
        }
    }

    // 🔹 Ejecutar consulta
    $solicitudes = $query->latest()->get();

    // 🔹 Dar formato al JSON para DataTables
    $data = $solicitudes->map(function ($s) {
        $estadoC = strtolower($s->estado_cumplimiento ?? 'pendiente');
        $estadoG = strtolower($s->estado_gerencia ?? 'pendiente');

        $badgeC = match ($estadoC) {
            'autorizado' => 'bg-green-100 text-green-700 dark:bg-green-900/40 dark:text-green-300',
            'rechazado' => 'bg-red-100 text-red-700 dark:bg-red-900/40 dark:text-red-300',
            default => 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900/40 dark:text-yellow-300',
        };

        $badgeG = match ($estadoG) {
            'autorizado' => 'bg-green-100 text-green-700 dark:bg-green-900/40 dark:text-green-300',
            'rechazado' => 'bg-red-100 text-red-700 dark:bg-red-900/40 dark:text-red-300',
            default => 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900/40 dark:text-yellow-300',
        };

        $acciones = '
            <div class="flex justify-center gap-2">
                <a href="' . route('solicitudes.show', $s->id) . '" 
                   class="flex items-center px-3 py-1.5 rounded-lg bg-[#013d7b] text-white hover:bg-blue-900 transition-all text-xs font-medium shadow-sm">
                   <i class="fa-solid fa-eye mr-1.5"></i> Ver detalle
                </a>';

        if ($s->autorizacion_completa) {
            $acciones .= '
                <a href="' . route('solicitudes.descargar', $s->id) . '" 
                   class="flex items-center px-3 py-1.5 rounded-lg bg-[#5aba03] text-white hover:bg-green-700 transition-all text-xs font-medium shadow-sm">
                   <i class="fa-solid fa-file-arrow-down mr-1.5"></i> PDF
                </a>';
        }

        $acciones .= '</div>';

        return [
            'id' => $s->id,
            'login' => $s->usuario->login ?? 'N/A',
            'tipo_de_usuario' => $s->usuario->tipo_de_usuario ?? 'N/A',
            'nombre' => $s->agencia->nombre ?? 'N/A',
            'destinatario' => $s->destinatario ?? '---',
            'estado_cumplimiento' => '<span class="px-2 py-1 rounded-full text-xs font-semibold '.$badgeC.'">'
                                        . ucfirst($s->estado_cumplimiento ?? 'Pendiente') . '</span>',
            'estado_gerencia' => '<span class="px-2 py-1 rounded-full text-xs font-semibold '.$badgeG.'">'
                                        . ucfirst($s->estado_gerencia ?? 'Pendiente') . '</span>',
            'created_at' => $s->created_at 
                ? \Carbon\Carbon::parse($s->created_at)->format('d/m/Y H:i') 
                : 'N/A',
            'updated_at' => $s->updated_at 
                ? \Carbon\Carbon::parse($s->updated_at)->format('d/m/Y H:i') 
                : 'N/A',
            'acciones' => $acciones,
        ];
    });

    return response()->json(['data' => $data]);
}




    // 📄 Vista principal (solo Blade)
public function rechazadas()
{
    return view('solicitudes.rechazadas');
}


public function getRechazadasData(Request $request)
{
    $user = auth()->user();

    $query = SolicitudAutorizacion::with(['usuario', 'usuario.agencia'])
        ->where('estado_cumplimiento', 'rechazado')
        ->where('estado_gerencia', 'rechazado');

    // FILTRO POR DESTINATARIO (si lo envían desde el frontend)
    if ($request->filled('destinatario') && $request->destinatario !== 'todos') {
        $query->whereRaw("LOWER(TRIM(destinatario)) = ?", [
            strtolower(trim($request->destinatario))
        ]);
    }

    // FILTRO POR FECHAS
    if ($request->filled('fecha_inicio') && $request->filled('fecha_fin')) {
        try {
            $fechaInicio = \Carbon\Carbon::parse($request->fecha_inicio)->startOfDay();
            $fechaFin = \Carbon\Carbon::parse($request->fecha_fin)->endOfDay();

            $query->whereBetween('updated_at', [$fechaInicio, $fechaFin]);
        } catch (\Exception $e) {}
    }

    // 🔥 FILTRO POR PERMISOS
    if (! $user->hasRole('Super Admin')) {

        if ($user->can('Ver-todas-solicitudes-entrantes')) {
            // No se aplica ningún filtro adicional
        } else {

            $query->where(function ($q) use ($user) {

                // ✔ Permiso cumplimiento
                if ($user->can('Ver-solicitudes-cumplimiento-rechazadas')) {
                    $q->orWhereIn(\DB::raw("LOWER(TRIM(destinatario))"), [
                        'cumplimiento', 'ambos'
                    ]);
                }

                // ✔ Permiso agencia
                if ($user->can('Ver-solicitudes-agencia-rechazadas')) {
                    $q->orWhereIn(\DB::raw("LOWER(TRIM(destinatario))"), [
                        'gerencia', 'ambos'
                    ]);
                }
            });

            // ✔ Si es Jefe de Agencia → solo las solicitudes de su agencia
            if ($user->hasRole('Jefe de Agencia')) {
                $query->where('agencia_id', $user->idagencia);

            }
        }
    }

    // OBTENER RESULTADOS
    $solicitudes = $query->latest()->get();


    // 🔹 Estructura para DataTables
    $data = $solicitudes->map(function ($s) {
        $estadoC = strtolower($s->estado_cumplimiento ?? 'pendiente');
        $estadoG = strtolower($s->estado_gerencia ?? 'pendiente');

        $badgeC = match ($estadoC) {
            'autorizado' => 'bg-green-100 text-green-700 dark:bg-green-900/40 dark:text-green-300',
            'rechazado' => 'bg-red-100 text-red-700 dark:bg-red-900/40 dark:text-red-300',
            default => 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900/40 dark:text-yellow-300',
        };

        $badgeG = match ($estadoG) {
            'autorizado' => 'bg-green-100 text-green-700 dark:bg-green-900/40 dark:text-green-300',
            'rechazado' => 'bg-red-100 text-red-700 dark:bg-red-900/40 dark:text-red-300',
            default => 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900/40 dark:text-yellow-300',
        };

        $acciones = '
            <div class="flex justify-center gap-2">
                <a href="' . route('solicitudes.show', $s->id) . '" 
                   class="flex items-center px-3 py-1.5 rounded-lg bg-[#013d7b] text-white hover:bg-blue-900 transition-all text-xs font-medium shadow-sm">
                   <i class=\'fa-solid fa-eye mr-1.5\'></i> Detalle
                </a>
            </div>';

        return [
            'id' => $s->id,
            'login' => $s->usuario->login ?? 'N/A',
            'tipo_de_usuario' => $s->usuario->tipo_de_usuario ?? 'N/A',
            'agencia' => $s->agencia->nombre ?? 'N/A',
            'destinatario' => $s->destinatario ?? '---',
            'estado_cumplimiento' => '<span class="px-2 py-1 rounded-full text-xs font-semibold '.$badgeC.'">'
                . ucfirst($s->estado_cumplimiento ?? 'Pendiente') . '</span>',
            'estado_gerencia' => '<span class="px-2 py-1 rounded-full text-xs font-semibold '.$badgeG.'">'
                . ucfirst($s->estado_gerencia ?? 'Pendiente') . '</span>',
            'acciones' => $acciones,
            'created_at' => $s->created_at 
                ? \Carbon\Carbon::parse($s->created_at)->format('d/m/Y H:i') 
                : 'N/A',
            'updated_at' => $s->updated_at 
                ? \Carbon\Carbon::parse($s->updated_at)->format('d/m/Y H:i') 
                : 'N/A',
        ];
    });

    return response()->json(['data' => $data]);
}




    public function descargarPDF(SolicitudAutorizacion $solicitud)
    {
        $user = auth()->user();

        if (!$user->can('descargar-solicitudes-pdf')) {
            abort(403, 'No tiene permiso para descargar este documento.');
        }

        if (!$solicitud->autorizacion_completa) {
            abort(403, 'La solicitud aún no ha sido completamente autorizada.');
        }

        $rutaCompleta = public_path($solicitud->pdf_path);

        if (!File::exists($rutaCompleta)) {
            abort(404, 'El archivo PDF no se encontró en la ruta esperada: ' . $solicitud->pdf_path);
        }

        return response()->download($rutaCompleta);
    }
}
