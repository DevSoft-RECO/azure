<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ConsultaSinResultado; 
use Yajra\DataTables\Facades\DataTables;




class ConsultaSinResultadoController extends Controller
{
    // 🔹 Renderizar la vista
    public function index(Request $request)
    {
        $tipoReporte = $request->input('tipo_reporte', 'todas');

        return view('solicitudes.registro-sin-coincidencias', [
            'tipoReporteSeleccionado' => $tipoReporte
        ]);
    }

    // 🔹 Devolver datos para DataTables
    public function getFilteredData(Request $request)
    {
        $user = auth()->user();
        $tipoReporte = $request->input('tipo_reporte', 'todas');
        $fechaInicio = $request->input('fecha_inicio');
        $fechaFin = $request->input('fecha_fin');


        // Consulta base con relaciones
        $query = ConsultaSinResultado::with(['usuario.agencia'])
            ->orderByDesc('fecha_consulta');

        // Filtro por tipo de reporte
        if ($tipoReporte !== 'todas') {
            $query->where('tipo_reporte', $tipoReporte);
        }

        // 🔹 Filtro por rango de fechas
        if ($request->filled('fecha_inicio') && $request->filled('fecha_fin')) {
            try {
                $fechaInicio = \Carbon\Carbon::parse($request->fecha_inicio)->startOfDay();
                $fechaFin = \Carbon\Carbon::parse($request->fecha_fin)->endOfDay();

                $query->whereBetween('created_at', [$fechaInicio, $fechaFin]);
            } catch (\Exception $e) {
                // Si hay error de formato en la fecha, no aplica filtro
            }
    }

        // Filtro solo para Jefe de Agencia
        if ($user->hasRole('Jefe de Agencia')) {
            $query->where('agencia_id', $user->idagencia);

        }

        // Obtener registros
        $registros = $query->get();

        // Formatear datos para DataTables
        $data = $registros->map(function ($item) {

        $verificacionHtml = match ($item->verificacion) {
            'verificado' => '
                <span class="inline-flex items-center px-3 py-1 text-sm font-semibold text-white bg-azul-marino rounded-full shadow-sm">
                    <i class="fa-solid fa-circle-check mr-1"></i> Listo ✔️
                </span>',

            default => auth()->user()->can('Verificar Consultas')
                ? '
                <button 
                    class="btn-verificar inline-flex items-center px-3 py-1 text-sm font-semibold text-yellow-900 bg-orange-400 hover:bg-yellow-500 rounded-full shadow-sm transition" 
                    data-id="' . $item->id . '"
                >
                    <i class="fa-solid fa-check mr-1"></i> Verificar
                </button>'
                : '
                <span class="inline-flex items-center px-3 py-1 text-sm font-semibold text-gray-700 bg-gray-300 rounded-full shadow-sm">
                    <i class="fa-solid fa-circle-exclamation mr-1"></i>Pendiente
                </span>'
        };
        



            return [
                'id' => $item->id,
                'nombre_buscado' => $item->nombre_buscado,
                'tipo_documento' => $item->tipo_documento,
                'numero_documento' => $item->numero_documento,
                'tipo_reporte' => $item->tipo_reporte,
                'usuario' => $item->usuario->login ?? 'Sin usuario',
                // 'agencia' => $item->usuario->agencia->nombre ?? 'Sin agencia',
                'agencia' => $item->agencia->nombre ?? 'Sin agencia',
                'fecha_consulta' => $item->fecha_consulta,
                'verificacion' => $verificacionHtml,
                'acciones' => auth()->user()->can('Eliminar Consultas')
                    ? '
                        <button 
                            class="btn-eliminar bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700 transition" 
                            data-id="' . $item->id . '">
                            🗑️
                        </button>
                    '
                    : '',

                
            ];
        });

        return response()->json(['data' => $data->toArray()]);

    }

    /**
 * Cambiar el estado de verificación de un registro.
 * Solo se puede cambiar una vez (de "sin verificar" → "verificado").
 */
public function verificar($id)
{
    // Buscar el registro
    $registro = \App\Models\ConsultaSinResultado::find($id);

    if (!$registro) {
        return response()->json([
            'success' => false,
            'message' => 'Registro no encontrado.'
        ], 404);
    }

    // Verificar si ya está marcado como "verificado"
    if ($registro->verificacion === 'verificado') {
        return response()->json([
            'success' => false,
            'message' => 'Este registro ya fue verificado y no puede modificarse.'
        ], 400);
    }

    // Actualizar el estado
    $registro->update(['verificacion' => 'verificado']);

    return response()->json([
        'success' => true,
        'message' => 'Registro verificado correctamente.',
        'data' => [
            'id' => $registro->id,
            'verificacion' => $registro->verificacion,
        ]
    ]);
}



public function destroy($id)
{
    // Buscar registro
    $registro = ConsultaSinResultado::find($id);

    if (!$registro) {
        return response()->json([
            'success' => false,
            'message' => 'Registro no encontrado.'
        ], 404);
    }

    // Validar permiso
    if (!auth()->user()->can('Eliminar Consultas')) {
        return response()->json([
            'success' => false,
            'message' => 'No tienes permiso para eliminar este registro.'
        ], 403);
    }

    // Eliminar registro
    $registro->delete();

    return response()->json([
        'success' => true,
        'message' => 'Registro eliminado correctamente.',
        'id' => $id
    ]);
}


}