<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use App\Models\Lista_mp;
use App\Models\ListaCredito;
use App\Traits\ValidacionDocumentos;
use App\Models\SolicitudAutorizacion; 
use Illuminate\Support\Facades\File; // 💡 AGREGADO: Para manejo de archivos y directorios
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\ConsultaSinResultado;


class ReportesMpCreditosController extends Controller
{
// 2. Usar el Trait en la clase
    use ValidacionDocumentos;

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('reportesmpcreditos.lista_mp_creditos');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    // app/Http/Controllers/Admin/ReportesMpCreditosController.php

// ... (clase, use statements, use ValidacionDocumentos)

// app/Http/Controllers/Admin/ReportesMpCreditosController.php

/**
 * 🔹 Paso 1: Búsqueda de coincidencias en Lista MP.
 */
public function searchMP(Request $request)
{
    $searchValue = $request->input('search');

    // 1. Validación de entrada (mínimo 3 caracteres)
    if (!$searchValue || strlen($searchValue) < 3) {
        // Devolvemos un código de estado 400 Bad Request si es necesario, o un JSON vacío.
        return response()->json(['registros' => []], 200); 
    }

    // 2. Consulta y mapeo de datos
    $registros = Lista_mp::select('iddatos', 'nombre', 'cui', 'pasaporte','nit')
        ->searchFilter($searchValue)
        ->get()
        ->map(fn($item) => [
            'id' => $item->iddatos,
            'nombre' => $item->nombre,
            // Mapeamos 'cui' a 'documento'
            'documento' => $item->cui,
            'pasaporte' => $item->pasaporte, // Incluimos pasaporte por si la búsqueda fue por pasaporte
            'nit' => $item->nit,
            'source' => 'MP'
        ]);

    return response()->json(['registros' => $registros]);
}
// -----------------------------------------------------------------------------------
/**
 * 🔹 Paso 2: Búsqueda de coincidencias en Lista Créditos.
 */
public function searchCreditos(Request $request)
{
    $searchValue = $request->input('search');

    // 1. Validación de entrada (mínimo 3 caracteres)
    if (!$searchValue || strlen($searchValue) < 3) {
        return response()->json(['registros' => []], 200); 
    }

    // 2. Consulta y mapeo de datos
    // NOTA: Usamos el select sin alias y mapeamos el campo 'dpi'
    $registros = ListaCredito::select('id', 'nombre', 'dpi','motivo', 'descripcion') 
        ->searchFilter($searchValue)
        ->get()
        ->map(fn($item) => [
            'id' => $item->id,
            'nombre' => $item->nombre,
            // Mapeamos 'dpi' a 'documento'
            'documento' => $item->dpi, 
            'motivo' => $item->motivo, 
            'descripcion' => $item->descripcion, 
            'source' => 'CREDITOS'
        ]);

    return response()->json(['registros' => $registros]);
}

    
public function generarPDFDecision(Request $request)
{
    $request->validate([
        'documento' => 'nullable|string',
        'nombre_buscado' => 'required|string',
        'tipo_identificacion' => 'required|string',
        'registros_mp_busqueda' => 'nullable|string',
        'registros_creditos_busqueda' => 'nullable|string',
        // 🔹 NUEVO: Campos para observaciones (ahora obligatorios cuando hay coincidencias)
        'observacion_cumplimiento' => 'nullable|string',
        'observacion_gerencia' => 'nullable|string',
        'forzar_excepcion' => 'boolean',
        'destinatario' => 'nullable|in:cumplimiento,gerencia,ambos'
    ]);

    $documentoIngresado = trim($request->documento ?? '');
    $tipo_identificacion = strtoupper($request->tipo_identificacion ?? 'CUI');
    $nombreBuscado = trim($request->nombre_buscado ?? 'N/A');
    $usuario = Auth::user();

    // 🔹 Datos filtrados desde el frontend
    $registrosMPBusqueda = collect(json_decode($request->registros_mp_busqueda, true) ?? []);
    $registrosCreditosBusqueda = collect(json_decode($request->registros_creditos_busqueda, true) ?? []);

    // =====================================================
    // 🔹 VALIDACIÓN PRINCIPAL (MANTENIENDO TU LÓGICA EXACTA)
    // =====================================================
    if ($documentoIngresado && $tipo_identificacion === 'CUI') {
        [$registrosMPFinal, $registrosCreditosFinal, $mensajeValidacion] =
            $this->validarCombinadaPorCUIyDPI($documentoIngresado, $registrosMPBusqueda, $registrosCreditosBusqueda);

        // 🔹 Normalizar campos para el PDF
        $mapCampos = function ($coleccion) {
            return $coleccion->map(function ($item) {
                if (is_array($item)) {
                    $item['documento'] = $item['documento'] ?? $item['cui'] ?? '-';
                    $item['pasaporte'] = $item['pasaporte'] ?? '-';
                    $item['nit'] = $item['nit'] ?? '-';
                } elseif ($item instanceof \stdClass) {
                    $item->documento = $item->documento ?? $item->cui ?? '-';
                    $item->pasaporte = $item->pasaporte ?? '-';
                    $item->nit = $item->nit ?? '-';
                }
                return $item;
            });
        };

        $registrosMPFinal = $mapCampos($registrosMPFinal);
        $registrosCreditosFinal = $mapCampos($registrosCreditosFinal);
    } else {
        // Sin documento: SOLO para Lista_MP
        $registrosMPFinal = $registrosMPBusqueda;
        $registrosCreditosFinal = collect();
        $mensajeValidacion = $registrosMPFinal->isNotEmpty() 
            ? "Validación por nombre: se encontraron coincidencias sin validar CUI/DPI."
            : "No se ingresó documento y no hay coincidencias visibles.";
    }

    // =====================================================
    // 🔹 NUEVA LÓGICA MEJORADA
    // =====================================================
    $hayCoincidenciasMP = $registrosMPFinal->isNotEmpty();
    $hayCoincidenciasCreditos = $registrosCreditosFinal->isNotEmpty();
    
    $estadoFinal = ($hayCoincidenciasMP || $hayCoincidenciasCreditos) ? 'NO APTO' : 'APTO';

    // 🔹 NUEVO: Determinar destinatario
    $destinatario = $this->determinarDestinatario($hayCoincidenciasMP, $hayCoincidenciasCreditos);

    // 🔹 NUEVO: Procesar observaciones
    $forzarExcepcion = $request->boolean('forzar_excepcion', false);
    $observacionCumplimiento = $request->observacion_cumplimiento ?? '';
    $observacionGerencia = $request->observacion_gerencia ?? '';

    // Preparar datos para PDF
    $data = [
        'titulo' => 'REPORTE CONSOLIDADO DE RIESGO',
        'nombre_consultado' => $nombreBuscado,
        'documento' => $documentoIngresado,
        'usuario' => [
            'name' => $usuario->nombre ?? 'N/A',
            'role' => $usuario->tipo_de_usuario ?? 'N/A',
            'agency' => $usuario->agencia->nombre ?? 'N/A',
        ],
        'fecha_consulta' => now()->format('d/m/Y H:i:s'),
        'estado_final' => $estadoFinal,
        'mensaje_extra' => $mensajeValidacion,
        'registrosMP' => $registrosMPFinal,
        'registrosCreditos' => $registrosCreditosFinal,
        // 🔹 NUEVO: Datos de autorización
        'requiere_autorizacion' => ($hayCoincidenciasMP || $hayCoincidenciasCreditos),
        'destinatario' => $destinatario,
        'forzar_excepcion' => $forzarExcepcion,
        'observacion_cumplimiento' => $observacionCumplimiento,
        'observacion_gerencia' => $observacionGerencia,
    ];

    $requiereAutorizacion = $hayCoincidenciasMP || $hayCoincidenciasCreditos;

    if ($requiereAutorizacion) {
        // 🔹 NUEVO FLUJO: Validar que vengan las observaciones cuando se fuerza excepción
        $forzarExcepcion = $request->boolean('forzar_excepcion', false);
        
        if ($forzarExcepcion) {
            // 🔹 VALIDAR OBSERVACIONES OBLIGATORIAS SEGÚN DESTINATARIO
            if (($destinatario === 'cumplimiento' || $destinatario === 'ambos') && empty($observacionCumplimiento)) {
                return response()->json([
                    'status' => 'error',
                    'mensaje' => 'La observación para Cumplimiento es obligatoria.',
                ], 422);
            }
            
            if (($destinatario === 'gerencia' || $destinatario === 'ambos') && empty($observacionGerencia)) {
                return response()->json([
                    'status' => 'error',
                    'mensaje' => 'La observación para Jefe de Agencia es obligatoria.',
                ], 422);
            }

            // 🔹 GENERAR PDF CON OBSERVACIONES Y REGISTRAR SOLICITUD
            $pdf = PDF::loadView('reportesmpcreditos.reporte_consolidado', $data)
                ->setPaper('letter', 'portrait');

            // Guardar PDF
            $nombreArchivo = 'reporte_consolidado_' . time() . '_' . Str::slug($nombreBuscado) . '.pdf';
            $directorio = 'uploads/reportes_autorizacion';
            
            if (!File::exists(public_path($directorio))) {
                File::makeDirectory(public_path($directorio), 0755, true);
            }

            $pdfPath = $directorio . '/' . $nombreArchivo;
            $pdf->save(public_path($pdfPath));

            // 🔹 REGISTRAR SOLICITUD
            try {
                $solicitud = SolicitudAutorizacion::create([
                    'usuario_id' => $usuario->id,
                    'agencia_id' => $usuario->idagencia, 
                    'destinatario' => $destinatario,
                    'observacion_cumplimiento' => !empty($observacionCumplimiento) ? $observacionCumplimiento : null,
                    'observacion_gerencia' => !empty($observacionGerencia) ? $observacionGerencia : null,
                    'pdf_path' => $pdfPath,
                    'estado_cumplimiento' => $destinatario === 'gerencia' ? 'autorizado' : 'pendiente',
                    'estado_gerencia' => $destinatario === 'cumplimiento' ? 'autorizado' : 'pendiente',
                    'autorizacion_completa' => false,
                ]);

                return response()->json([
                    'status' => 'success_solicitud',
                    'mensaje' => 'Solicitud de autorización enviada correctamente. El PDF incluye sus observaciones.',
                    'solicitud_id' => $solicitud->id,
                    'pdf_path' => $pdfPath,
                ], 201);

            } catch (\Exception $e) {
                \Log::error('Error al registrar solicitud: ' . $e->getMessage());
                
                return response()->json([
                    'status' => 'error_solicitud',
                    'mensaje' => '✅ PDF generado pero error al registrar solicitud: ' . $e->getMessage(),
                    'pdf_path' => $pdfPath,
                ], 500);
            }

        } else {
            // 🔹 PRIMERA VEZ: Solo informar que requiere autorización (sin generar PDF)
            return response()->json([
                'status' => 'autorizacion_requerida',
                'mensaje' => 'Se detectaron coincidencias que requieren autorización.',
                'destinatario' => $destinatario,
                'nombre_consultado' => $nombreBuscado,
                'documento' => $documentoIngresado,
                'tipo_identificacion' => $tipo_identificacion,
                'coincidencias_mp' => $hayCoincidenciasMP,
                'coincidencias_creditos' => $hayCoincidenciasCreditos,
            ], 200);
        }

    } else {
        // OPCIÓN 2: DESCARGA DIRECTA (sin coincidencias)

                    // 🔹 Registrar búsqueda sin resultados
            $this->registrarBusquedaSinCoincidencias(
                $nombreBuscado,
                $tipo_identificacion,
                $documentoIngresado
            );
        $pdf = PDF::loadView('reportesmpcreditos.reporte_consolidado', $data)
            ->setPaper('letter', 'portrait');

        return $pdf->stream('reporte_mp_credito_consolidado.pdf');
    }
}

    private function registrarBusquedaSinCoincidencias($nombreBuscado, $tipoDocumento, $numeroDocumento)
        {
            $usuario = Auth::user();

            ConsultaSinResultado::create([
                'nombre_buscado' => $nombreBuscado ?? 'N/A',
                'tipo_documento' => $tipoDocumento ?? 'N/A',
                'numero_documento' => $numeroDocumento ?? 'N/A',
                'user_id' => $usuario->id ?? null,
                'agencia_id' => $usuario->idagencia ?? null,
                'tipo_reporte' => 'Lista Mixta',
                'fecha_consulta' => now(),
            ]);
        }

/**
 * 🔹 ELIMINADO: registrarSolicitudConsolidada - Ahora se hace automáticamente en generarPDFDecision
 */
// public function generarPDFDecision(Request $request)
// {
//     $request->validate([
//         'documento' => 'nullable|string',
//         'nombre_buscado' => 'required|string',
//         'tipo_identificacion' => 'required|string',
//         'registros_mp_busqueda' => 'nullable|string',
//         'registros_creditos_busqueda' => 'nullable|string',
//     ]);

//     $documentoIngresado = trim($request->documento ?? '');
//     $tipo_identificacion = strtoupper($request->tipo_identificacion ?? 'CUI');
//     $nombreBuscado = trim($request->nombre_buscado ?? 'N/A');
//     $usuario = Auth::user();

//     // 🔹 Datos filtrados desde el frontend
//     $registrosMPBusqueda = collect(json_decode($request->registros_mp_busqueda, true) ?? []);
//     $registrosCreditosBusqueda = collect(json_decode($request->registros_creditos_busqueda, true) ?? []);

//     // =====================================================
//     // 🔹 VALIDACIÓN PRINCIPAL (MANTENIENDO TU LÓGICA EXACTA)
//     // =====================================================
//     if ($documentoIngresado && $tipo_identificacion === 'CUI') {
//         // USAMOS TU MÉTODO ACTUAL SIN MODIFICACIONES
//         [$registrosMPFinal, $registrosCreditosFinal, $mensajeValidacion] =
//             $this->validarCombinadaPorCUIyDPI($documentoIngresado, $registrosMPBusqueda, $registrosCreditosBusqueda);

//         // 🔹 Normalizar campos para el PDF (MANTENIENDO TU NORMALIZACIÓN)
//         $mapCampos = function ($coleccion) {
//             return $coleccion->map(function ($item) {
//                 if (is_array($item)) {
//                     $item['documento'] = $item['documento'] ?? $item['cui'] ?? '-';
//                     $item['pasaporte'] = $item['pasaporte'] ?? '-';
//                     $item['nit'] = $item['nit'] ?? '-';
//                 } elseif ($item instanceof \stdClass) {
//                     $item->documento = $item->documento ?? $item->cui ?? '-';
//                     $item->pasaporte = $item->pasaporte ?? '-';
//                     $item->nit = $item->nit ?? '-';
//                 }
//                 return $item;
//             });
//         };

//         $registrosMPFinal = $mapCampos($registrosMPFinal);
//         $registrosCreditosFinal = $mapCampos($registrosCreditosFinal);
//     } else {
//         // Sin documento: SOLO para Lista_MP (manteniendo tu lógica)
//         $registrosMPFinal = $registrosMPBusqueda;
//         $registrosCreditosFinal = collect(); // Créditos vacío si no hay documento
//         $mensajeValidacion = $registrosMPFinal->isNotEmpty() 
//             ? "Validación por nombre: se encontraron coincidencias sin validar CUI/DPI."
//             : "No se ingresó documento y no hay coincidencias visibles.";
//     }

//     // =====================================================
//     // 🔹 NUEVA LÓGICA MEJORADA: DECISIÓN AUTORIZACIÓN vs DESCARGA DIRECTA
//     // =====================================================
//     $hayCoincidenciasMP = $registrosMPFinal->isNotEmpty();
//     $hayCoincidenciasCreditos = $registrosCreditosFinal->isNotEmpty();
    
//     // Estado final según validaciones existentes
//     $estadoFinal = ($hayCoincidenciasMP || $hayCoincidenciasCreditos) ? 'NO APTO' : 'APTO';

//     // Preparar datos para PDF (igual en ambos casos)
//     $data = [
//         'titulo' => 'REPORTE CONSOLIDADO DE RIESGO',
//         'nombre_consultado' => $nombreBuscado,
//         'documento' => $documentoIngresado,
//         'usuario' => [
//             'name' => $usuario->nombre ?? 'N/A',
//             'role' => $usuario->tipo_de_usuario ?? 'N/A',
//             'agency' => $usuario->agencia->nombre ?? 'N/A',
//         ],
//         'fecha_consulta' => now()->format('d/m/Y H:i:s'),
//         'estado_final' => $estadoFinal,
//         'mensaje_extra' => $mensajeValidacion,
//         'registrosMP' => $registrosMPFinal,
//         'registrosCreditos' => $registrosCreditosFinal,
//     ];

//     // 🔹 CRITERIO MEJORADO: Detectar claramente cuándo requiere autorización
//     $requiereAutorizacion = $hayCoincidenciasMP || $hayCoincidenciasCreditos;

//     if ($requiereAutorizacion) {
//         // OPCIÓN 1: REQUIERE AUTORIZACIÓN (hay coincidencias)
        
//         $pdf = PDF::loadView('reportesmpcreditos.reporte_consolidado', $data)
//             ->setPaper('letter', 'portrait');

//         // Guardar PDF temporalmente
//         $nombreArchivo = 'reporte_consolidado_' . time() . '_' . Str::slug($nombreBuscado) . '.pdf';
//         $directorio = 'uploads/reportes_autorizacion';
        
//         if (!File::exists(public_path($directorio))) {
//             File::makeDirectory(public_path($directorio), 0755, true);
//         }

//         $pdfPath = $directorio . '/' . $nombreArchivo;
//         $pdf->save(public_path($pdfPath));

//         // Determinar destinatario basado en tipo de coincidencia
//         $destinatario = $this->determinarDestinatario($hayCoincidenciasMP, $hayCoincidenciasCreditos);

//         // 🔹 IMPORTANTE: Siempre devolver JSON cuando hay autorización requerida
//         return response()->json([
//             'status' => 'autorizacion_requerida',
//             'mensaje' => 'Se detectaron coincidencias que requieren autorización.',
//             'pdf_path' => $pdfPath,
//             'destinatario' => $destinatario,
//             'nombre_consultado' => $nombreBuscado,
//             'documento' => $documentoIngresado,
//             'tipo_identificacion' => $tipo_identificacion,
//             'coincidencias_mp' => $hayCoincidenciasMP,
//             'coincidencias_creditos' => $hayCoincidenciasCreditos,
//             'debug_info' => [ // 🔹 INFO DE DEBUG (opcional)
//                 'registros_mp_count' => $registrosMPFinal->count(),
//                 'registros_creditos_count' => $registrosCreditosFinal->count(),
//                 'estado_final' => $estadoFinal,
//             ]
//         ], 200, ['Content-Type' => 'application/json']); // 🔹 FORZAR tipo de contenido

//     } else {
//         // OPCIÓN 2: DESCARGA DIRECTA (sin coincidencias en ninguna tabla)
        
//         // 🔹 IMPORTANTE: Devolver el PDF directamente para descarga
//         $pdf = PDF::loadView('reportesmpcreditos.reporte_consolidado', $data)
//             ->setPaper('letter', 'portrait');

//         return $pdf->stream('reporte_mp_credito_consolidado.pdf');
//     }
// }

// /**
//  * 🔹 REGISTRAR SOLICITUD DE AUTORIZACIÓN (Para cuando hay coincidencias)
//  */
// public function registrarSolicitudConsolidada(Request $request)
// {
//     $usuario = Auth::user();
    
//     $request->validate([
//         'nombre_consultado' => 'required|string',
//         'documento' => 'nullable|string',
//         'pdf_path' => 'required|string',
//         'destinatario' => 'required|in:cumplimiento,gerencia,ambos',
//         'observacion_cumplimiento' => 'nullable|string',
//         'observacion_gerencia' => 'nullable|string',
//         'forzar_excepcion' => 'boolean',
//     ]);

//     // Solo enviar observaciones si se fuerza excepción
//     $observacionCumplimiento = $request->forzar_excepcion ? $request->observacion_cumplimiento : null;
//     $observacionGerencia = $request->forzar_excepcion ? $request->observacion_gerencia : null;

//     // Determinar estados iniciales según destinatario
//     $estadoCumplimiento = $request->destinatario === 'gerencia' ? 'autorizado' : 'pendiente';
//     $estadoGerencia = $request->destinatario === 'cumplimiento' ? 'autorizado' : 'pendiente';

//     try {
//         $solicitud = SolicitudAutorizacion::create([
//             'usuario_id' => $usuario->id,
//             'destinatario' => $request->destinatario,
//             'observacion_cumplimiento' => $observacionCumplimiento,
//             'observacion_gerencia' => $observacionGerencia,
//             'pdf_path' => $request->pdf_path,
//             'estado_cumplimiento' => $estadoCumplimiento,
//             'estado_gerencia' => $estadoGerencia,
//             'autorizacion_completa' => false,
//         ]);

//         return response()->json([
//             'status' => 'success_solicitud',
//             'solicitud_id' => $solicitud->id,
//             'mensaje' => '✅ Solicitud de autorización enviada correctamente.',
//         ], 201);

//     } catch (\Exception $e) {
//         return response()->json([
//             'status' => 'error',
//             'mensaje' => '❌ Error al registrar la solicitud: ' . $e->getMessage(),
//         ], 500);
//     }
// }

/**
 * 🔹 DETERMINAR DESTINATARIO BASADO EN COINCIDENCIAS
 */
private function determinarDestinatario($coincidenciasMP, $coincidenciasCreditos)
{
    if ($coincidenciasMP && $coincidenciasCreditos) {
        return 'ambos';
    } elseif ($coincidenciasMP) {
        return 'cumplimiento';
    } elseif ($coincidenciasCreditos) {
        return 'gerencia';
    }
    
    return 'ninguno'; // No debería llegar aquí si hay coincidencias
}



}
