<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Cache;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use App\Models\Lista_mp;
use App\Models\SolicitudAutorizacion; // 💡 AGREGADO: Modelo de Solicitud de Autorización
use App\Traits\ValidacionDocumentos;
use Illuminate\Support\Facades\File; // 💡 AGREGADO: Para manejo de archivos y directorios
use Illuminate\Support\Facades\Storage;
use App\Models\ConsultaSinResultado;


class ReportesController extends Controller
{
    use ValidacionDocumentos;

    public function index()
    {
        return view('reportes.lista_mp');
    }

    // ... (Métodos create, store, show, edit, update, destroy se mantienen igual)
    // ...

    /** =========================================================
     * 🔹 SERVIDOR DE DATATABLES (Compatible con jQuery + DT2)
     * ========================================================= */
    // public function getFilteredData(Request $request)
    // {
    //     // 1️⃣ Total general sin filtros
    //     $totalAllRecords = Lista_mp::count();

    //     // 2️⃣ Query base
    //     $query = Lista_mp::select('iddatos', 'nombre', 'cui', 'pasaporte','nit');

    //     // 3️⃣ Filtro de búsqueda (usando "search.value" de DataTables 2.x)
    //     $searchValue = $request->input('search.value');

    //     if ($searchValue) {
    //         // ✅ REUTILIZACIÓN: Usar el Model Scope
    //         $query->searchFilter($searchValue); 
    //     }

    //     // 4️⃣ Total filtrado
    //     $totalFilteredRecords = $query->count();

    //     // 5️⃣ Paginación (start/length) usada por DataTables
    //     $start = $request->input('start', 0);
    //     $length = $request->input('length', 10);

    //     // 6️⃣ Aplicar paginación y obtener los datos actuales
    //     $data = $query->skip($start)->take($length)->get();

    //     // 7️⃣ Devolver el formato estándar de DataTables
    //     return response()->json([
    //         'draw' => intval($request->input('draw')),
    //         'recordsTotal' => $totalAllRecords,
    //         'recordsFiltered' => $totalFilteredRecords,
    //         'data' => $data,
    //     ]);
    // }

    public function getFilteredData(Request $request)
{
    // 1️⃣ Total sin filtros (cacheable)
    $totalAllRecords = Lista_mp::count();

    // 2️⃣ Query base
    $query = Lista_mp::select('iddatos', 'nombre', 'cui', 'pasaporte', 'nit');

    // 3️⃣ Filtro de búsqueda
    $searchValue = $request->input('search.value');

    if ($searchValue && strlen($searchValue) >= 6) {
        $query->searchFilter($searchValue);
    }

    // 4️⃣ Total filtrado (optimizado)
    $totalFilteredRecords = (clone $query)->count();

    // 5️⃣ Paginación estándar DT
    $start = intval($request->input('start', 0));
    $length = intval($request->input('length', 10));

    // 6️⃣ Obtener datos paginados
    $data = $query->skip($start)
                  ->take($length)
                  ->get();

    // 7️⃣ Respuesta en formato DataTables
    return response()->json([
        'draw' => intval($request->input('draw')),
        'recordsTotal' => $totalAllRecords,
        'recordsFiltered' => $totalFilteredRecords,
        'data' => $data,
    ]);
}


public function getFilteredDataForValidation(Request $request)
{
    $searchValue = trim($request->input('search', ''));

    if (!$searchValue || mb_strlen($searchValue) < 6) {
        return response()->json(['registros' => []]);
    }

    // Query base
    $base = Lista_mp::select('iddatos', 'nombre', 'cui', 'pasaporte', 'nit');

    // 1) Intento rápido: buscamos usando el scope tal como fue diseñado (usa prefix donde sea posible)
    $fastQuery = (clone $base)->searchFilter($searchValue);

    // Limitar para comprobar si hay resultados rápidos
    $fastCount = $fastQuery->limit(1)->count();

    if ($fastCount > 0) {
        // Obtenemos el set paginado/limitado de la búsqueda rápida
        $registros = $fastQuery->limit(50)->get();

        return response()->json(['registros' => $registros]);
    }

    // 2) Fallback: búsqueda más amplia (garantiza encontrar coincidencias aunque sea más lenta)
    // Construimos manualmente un where con LIKE '%word%' por cada palabra.
    $words = array_filter(preg_split('/\s+/u', mb_strtolower($searchValue)));
    $fallbackQuery = clone $base;

    $fallbackQuery->where(function ($q) use ($words) {
        foreach ($words as $w) {
            if (mb_strlen($w) < 2) continue;
            // Buscamos que el nombre contenga cada palabra (AND)
            $q->whereRaw('LOWER(nombre) LIKE ?', ['%' . $w . '%']);
        }
    });

    // También incluir coincidencias en campos indexados (cui/pasaporte/nit)
    if (preg_match('/^\d+$/', $searchValue)) {
        $fallbackQuery->orWhere(function ($q) use ($searchValue) {
            $q->where('cui', 'LIKE', $searchValue . '%')
              ->orWhere('pasaporte', 'LIKE', $searchValue . '%')
              ->orWhere('nit', 'LIKE', $searchValue . '%');
        });
    }

    $registros = $fallbackQuery->limit(50)->get();

    return response()->json(['registros' => $registros]);
}

    // public function getFilteredDataForValidation(Request $request)
    // {
    //     $searchValue = $request->input('search');

    //     if (!$searchValue || strlen($searchValue) < 3) {
    //         return response()->json(['registros' => []]);
    //     }

    //     // 1. Query base
    //     $query = Lista_mp::select('iddatos', 'nombre', 'cui', 'pasaporte','nit');

    //     // ✅ REUTILIZACIÓN: Usar el Model Scope
    //     $query->searchFilter($searchValue);
        
    //     // 2. Obtener TODOS los resultados filtrados, sin paginación.
    //     $registrosFiltrados = $query->get();

    //     // 3. Devolver la respuesta en un formato simple
    //     return response()->json([
    //         'registros' => $registrosFiltrados,
    //     ]);
    // }


    /** =========================================================
     * 🔹 GENERAR PDF (DECISIÓN: Descarga Directa vs. Solicitud)
     * ========================================================= */
    public function generarPDF(Request $request)
    {
        // 1. Validación de los campos del Paso 1
        $request->validate([
            'nombre_buscado' => 'nullable|string',
            'registros' => 'nullable|string',
            'documento' => 'nullable|string',
            'tipo_identificacion' => 'nullable|string',
        ]);

        $usuario = Auth::user();
        $agencia_usuario = $usuario->agencia->nombre ?? 'N/A';

        // Decodificar registros del DataTables (Se mantiene igual)
        $registrosVisibles = $request->registros
            ? collect(json_decode($request->registros, true))
            : collect();

        $documentoIngresado = $request->documento
            ? preg_replace('/[\s-]+/', '', $request->documento)
            : null;

        $tipo_identificacion = $request->tipo_identificacion ?? null;

        $coincidencias = collect();
        $mensajeExtra = '';
        $cui_consultado = null;
        $pasaporte_consultado = null;
        $nit_consultado = null;

        // 2. LÓGICA DE VALIDACIÓN (Se mantiene sin cambios, el resultado está en $coincidencias)
        if ($documentoIngresado && $tipo_identificacion === 'CUI') {
            [$coincidencias, $mensajeExtra, $cui_consultado, $pasaporte_consultado, $nit_consultado] =
                $this->validarPorCUI($documentoIngresado, $registrosVisibles);

        } elseif ($documentoIngresado && $tipo_identificacion === 'Pasaporte') {
            [$coincidencias, $mensajeExtra, $cui_consultado, $pasaporte_consultado, $nit_consultado] =
                $this->validarPorPasaporte($documentoIngresado, $registrosVisibles);
                
        } elseif ($documentoIngresado && $tipo_identificacion === 'Nit') {
            [$coincidencias, $mensajeExtra, $cui_consultado, $pasaporte_consultado, $nit_consultado] =
                $this->validarPorNIT($documentoIngresado, $registrosVisibles);
                
        } else {
            $nombre_buscado = trim($request->nombre_buscado ?? '');

            if ($nombre_buscado && $registrosVisibles->isNotEmpty()) {
                $coincidenciaExacta = $registrosVisibles->first(function ($item) use ($nombre_buscado) {
                    return mb_strtolower(trim($item['nombre'])) === mb_strtolower(trim($nombre_buscado));
                });

                if ($coincidenciaExacta) {
                    $coincidencias = collect([$coincidenciaExacta]);
                    $mensajeExtra = "Coincidencia exacta con el nombre '{$coincidenciaExacta['nombre']}'.";
                } else {
                    $coincidencias = $registrosVisibles;
                    $mensajeExtra = "No hay coincidencia exacta, se muestran los registros actuales.";
                }
            } else {
                $coincidencias = collect();
                $mensajeExtra = "No se encontraron registros relacionados con la persona buscada.";
            }
        }
        
        if (($documentoIngresado && in_array($tipo_identificacion, ['CUI', 'Pasaporte', 'Nit'])) && $coincidencias->isEmpty()) {
            $coincidencias = $registrosVisibles;
            $mensajeExtra = "No se encontró **NINGUNA** coincidencia con la identificación por **{$tipo_identificacion}** ingresada. Se muestran **todos** los registros de la tabla."; 
        }
        
        // ---
        
        // 3. Datos finales del PDF (Se mantiene igual)
        $data = [
            'titulo' => 'REPORTE LISTA MP',
            'nombre_consultado' => $request->nombre_buscado ?? 'N/A',
            'tipo_identificacion' => $tipo_identificacion ?? 'Nombre/CUI',
            'documento_ingresado' => $documentoIngresado,
            'cui_consultado' => $cui_consultado,
            'pasaporte_consultado' => $pasaporte_consultado,
            'nit_consultado' => $nit_consultado,
            'nombre_usuario' => $usuario->nombre,
            'tipo_usuario' => $usuario->tipo_de_usuario ?? 'N/A',
            'agencia_usuario' => $agencia_usuario,
            'fecha_consulta' => now()->format('d/m/Y'),
            'hora_consulta' => now()->format('H:i:s'),
            'coincidencias' => $coincidencias,
            'hay_resultados' => $coincidencias->isNotEmpty(),
            'mensaje_extra' => $mensajeExtra,
        ];

        // 4. PUNTO CRÍTICO DE DECISIÓN: Autorización vs. Descarga Directa
        
        // Indicador crucial: ¿Hubo coincidencia detectada por las validaciones?
        $hayCoincidenciaReal = $coincidencias->isNotEmpty() && (
            ($documentoIngresado && in_array($tipo_identificacion, ['CUI', 'Pasaporte', 'Nit']) && $coincidencias->count() > $registrosVisibles->count()) ||
            (!$documentoIngresado && $coincidencias->count() === 1) // Coincidencia exacta por nombre
        );

        // Simplificación: si la colección de coincidencias NO está vacía, requerimos autorización.
        if ($coincidencias->isNotEmpty()) {
            // Opción 1: HAY Coincidencias -> REQUIERE Autorización (Paso 2)
            
            // a. Creamos y guardamos el PDF en el servidor
            $pdf = Pdf::loadView('reportes.reporte', $data)->setPaper('a4', 'portrait');
            
            $documentoSlug = $documentoIngresado ?? preg_replace('/[^A-Za-z0-9]/', '', $request->nombre_buscado);
            $nombreArchivo = 'reporte_' . time() . '_' . $documentoSlug . '.pdf';
            $directorio = 'uploads/reportes_autorizacion';
            
            // Aseguramos que el directorio exista
            if (!File::exists(public_path($directorio))) {
                File::makeDirectory(public_path($directorio), 0755, true);
            }

            $rutaCompleta = public_path($directorio . '/' . $nombreArchivo);
            $pdf->save($rutaCompleta);
            $pdfPath = $directorio . '/' . $nombreArchivo;
            
            // b. Retornar JSON para activar el Paso 2 del frontend
            return response()->json([
                'status' => 'autorizacion_requerida',
                'mensaje' => 'Coincidencias detectadas. Requiere autorización.',
                'pdf_path' => $pdfPath,
                'nombre_consultado' => $request->nombre_buscado,
                'documento' => $documentoIngresado,
                'tipo_identificacion' => $tipo_identificacion,
            ], 200);

        } else {
            // Opción 2: NO hay Coincidencias -> Descarga Directa
                // 🔹 Registrar automáticamente la búsqueda sin coincidencias
                
            $this->registrarBusquedaSinCoincidencias(
                $request->nombre_buscado,
                $tipo_identificacion,
                $documentoIngresado   
                
            );
            
            // Generar y descargar el PDF directamente (flujo original)
            $pdf = Pdf::loadView('reportes.reporte', $data)
                ->setPaper('a4', 'portrait');

            return $pdf->stream('reporte_lista_mp.pdf');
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
                'tipo_reporte' => 'Lista MP',
                'fecha_consulta' => now(),
            ]);
        }


    /** =========================================================
     * 🔹 REGISTRAR SOLICITUD (Petición del Paso 2 del Frontend)
     * ========================================================= */
    public function registrarSolicitud(Request $request)
    {
        $usuario = Auth::user();
        
        // 1. Validación de los datos finales del Paso 2
        $request->validate([
            'nombre_consultado' => 'required|string',
            'documento' => 'nullable|string',
            'pdf_path' => 'required|string', // Ruta donde ya guardamos el PDF
            'observacion_cumplimiento' => 'nullable|string',
            'tipo_identificacion' => 'required|string',
        ]);
        
        $obsCumplimiento = $request->observacion_cumplimiento;
        
        // 2. Determinar Destinatario
        // En este flujo, asumimos que toda coincidencia es Lista MP, por lo tanto, Cumplimiento
        // Si hay lógica para Gerencia, debe ser añadida aquí.
        $destinatario = 'cumplimiento'; 
        
        // 3. Crear el Registro de Solicitud en la DB
        try {
            $solicitud = SolicitudAutorizacion::create([
                'usuario_id' => $usuario->id,
                'agencia_id' => $usuario->idagencia, 
                'destinatario' => $destinatario,
                'observacion_cumplimiento' => $obsCumplimiento,
                'pdf_path' => $request->pdf_path,
                // Estados iniciales
                'estado_cumplimiento' => 'pendiente',
                'estado_gerencia' => 'pendiente', // Si solo se necesita Cumplimiento, Gerencia inicia aprobado
                'autorizacion_completa' => false,
            ]);
        } catch (\Exception $e) {
            // Manejo de error si la inserción falla
            return response()->json([
                'status' => 'error',
                'mensaje' => '❌ Error al registrar la solicitud: ' . $e->getMessage(),
            ], 500);
        }

        // 4. Respuesta JSON final
        return response()->json([
            'status' => 'success_solicitud',
            'solicitud_id' => $solicitud->id,
            'mensaje' => 'Solicitud de autorización enviada correctamente. El área de Cumplimiento la revisará.',
        ], 201);
    }
}