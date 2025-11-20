<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use App\Models\Lista_mp;
use App\Models\ListaCredito;
use App\Traits\ValidacionDocumentos;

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

    
    /**
     * 🔹 Genera el reporte final de validación consolidada.
     */
public function generarPDFConsolidado(Request $request)
{
    $request->validate([
        'documento' => 'nullable|string',
        'nombre_buscado' => 'required|string',
        'tipo_identificacion' => 'required|string',
        'registros_mp_busqueda' => 'nullable|string',
        'registros_creditos_busqueda' => 'nullable|string',
    ]);

    $documentoIngresado = trim($request->documento ?? '');
    $tipo_identificacion = strtoupper($request->tipo_identificacion ?? 'CUI');
    $nombreBuscado = trim($request->nombre_buscado ?? 'N/A');
    $usuario = Auth::user();

    // 🔹 Datos filtrados desde el frontend
    $registrosMPBusqueda = collect(json_decode($request->registros_mp_busqueda, true) ?? []);
    $registrosCreditosBusqueda = collect(json_decode($request->registros_creditos_busqueda, true) ?? []);

    // =====================================================
    // 🔹 VALIDACIÓN PRINCIPAL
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
        // Sin documento: mostrar coincidencias por nombre
        $registrosMPFinal = $registrosMPBusqueda;
        $registrosCreditosFinal = $registrosCreditosBusqueda;
        $mensajeValidacion = $registrosMPFinal->isNotEmpty() || $registrosCreditosFinal->isNotEmpty()
            ? "Validación por nombre: se encontraron coincidencias sin validar CUI/DPI."
            : "No se ingresó documento y no hay coincidencias visibles.";
    }

    // =====================================================
    // 🔹 Estado final
    // =====================================================
    $hayCoincidencias = $registrosMPFinal->isNotEmpty() || $registrosCreditosFinal->isNotEmpty();
    $estadoFinal = $hayCoincidencias ? 'NO APTO' : 'APTO';
    $fechaConsulta = now()->format('d/m/Y H:i:s');

    $data = [
        'titulo' => 'REPORTE CONSOLIDADO DE RIESGO',
        'nombre_consultado' => $nombreBuscado,
        'documento' => $documentoIngresado,
        'usuario' => [
            'name' => $usuario->nombre ?? 'N/A',
            'role' => $usuario->tipo_de_usuario ?? 'N/A',
            'agency' => $usuario->agencia->nombre ?? 'N/A',
        ],
        'fecha_consulta' => $fechaConsulta,
        'estado_final' => $estadoFinal,
        'mensaje_extra' => $mensajeValidacion,
        'registrosMP' => $registrosMPFinal,
        'registrosCreditos' => $registrosCreditosFinal,
    ];

    return PDF::loadView('reportesmpcreditos.reporte_consolidado', $data)
        ->setPaper('letter', 'portrait')
        ->stream('reporte_mp_credito_consolidado.pdf');
}



}
