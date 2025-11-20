<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Yajra\DataTables\Facades\DataTables;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use App\Models\Lista_mp;
use Illuminate\Support\Facades\Auth;



class Lista_mpController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // $lista_mp = Lista_mp::all();
        // return view('listamp.index', compact('lista_mp'));
            return view('listamp.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('listamp.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
            $request->validate([
            'nombre' => 'required|string|max:255',
            'tipo_identificacion' => 'nullable|string|max:50',
            'registro' => 'nullable|string|max:100',
            'cui' => 'nullable|string|max:20',
            'pasaporte' => 'nullable|string|max:20',
            'lugar_origen' => 'nullable|string|max:100',
            'fecha_respuesta' => 'required|date',
            'nit' => 'nullable|string|max:20',
            'fecha_of' => 'nullable|date',
            'oficio' => 'nullable|string|max:100',
            'tipo_p' => 'nullable|string|max:50',
        ]);

        Lista_mp::create($request->all());

        return redirect()->route('listamp.index')
                         ->with('success', 'Registro creado correctamente');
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
        $item = Lista_mp::findOrFail($id);
        return view('listamp.edit', compact('item'));
    }

    /**
     * Update the specified resource in storage.
     */
public function update(Request $request, $id)
{
    $request->validate([
        'nombre' => 'required|string|max:255',
        'tipo_identificacion' => 'nullable|string|max:50',
        'registro' => 'nullable|string|max:100',
        'cui' => 'nullable|string|max:20',
        'pasaporte' => 'nullable|string|max:20',
        'lugar_origen' => 'nullable|string|max:100',
        'fecha_respuesta' => 'required|date',
        'nit' => 'nullable|string|max:20',
        'fecha_of' => 'nullable|date',
        'oficio' => 'nullable|string|max:100',
        'tipo_p' => 'nullable|string|max:50',
    ]);

    $item = Lista_mp::findOrFail($id);
    $item->update($request->all());

    return redirect()->route('listamp.index')
                     ->with('success', 'Registro actualizado correctamente');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
    try {
        $item = Lista_mp::findOrFail($id);
        $item->delete();

        return redirect()->route('listamp.index')
                         ->with('success', 'Registro eliminado correctamente');
    } catch (\Exception $e) {
        \Log::error('Error eliminando Lista MP: ' . $e->getMessage());
        return redirect()->route('listamp.index')
                         ->with('error', 'Ocurrió un error al eliminar el registro');
    }
    }

// FUNCION PARA DATA TABLE
        public function getFilteredData(Request $request)
{
    $query = Lista_mp::query();

    if($search = $request->input('search.value')) {
        $palabras = array_filter(explode(' ', strtolower(trim($search))));
        $query->where(function($q) use ($palabras) {
            foreach($palabras as $palabra) {
                $q->orWhere('nombre', 'LIKE', "%{$palabra}%");
            }
        });
    }

    return DataTables::eloquent($query)
        ->addColumn('acciones', fn($item) => '
            <div class="flex justify-center space-x-3">
                <a href="'.route('listamp.edit', $item->iddatos).'" class="text-blue-600 hover:text-blue-800 font-semibold">Editar</a>
            </div>
        ')
        ->rawColumns(['acciones'])
        ->toJson();
}



public function generarPDF(Request $request)
{
    $request->validate([
        'nombre_buscado' => 'nullable|string',
        'registros' => 'nullable|string',
        'cui' => 'nullable|string',
        'tipo_identificacion' => 'nullable|string',
    ]);

    $usuario = Auth::user();
    $agencia_usuario = $usuario->agencia ? $usuario->agencia->nombre : 'N/A';

    // Decodificar registros de DataTables filtrados
    $coincidencias = $request->registros ? collect(json_decode($request->registros)) : collect();

    // Normalizar CUI ingresado
    $cuiIngresado = $request->cui ? str_replace(' ', '', $request->cui) : null;

    $mensajeExtra = null;

    if ($cuiIngresado) {
        // Buscar en registros filtrados
        $registroCoincidente = $coincidencias->first(function($item) use ($cuiIngresado) {
            $cuiRegistro = isset($item->cui) ? str_replace(' ', '', $item->cui) : '';
            return $cuiRegistro === $cuiIngresado;
        });

        // Si no hay coincidencia, buscar en toda la base de datos
        if (!$registroCoincidente) {
            $registroCoincidenteDB = Lista_mp::all()->first(function($item) use ($cuiIngresado) {
                $cuiRegistroDB = $item->cui ? str_replace(' ', '', $item->cui) : '';
                return $cuiRegistroDB === $cuiIngresado;
            });

            if ($registroCoincidenteDB) {
                $coincidencias = collect([$registroCoincidenteDB]);
            } else {
                // No existe CUI, pero queremos mostrar el nombre consultado
                $coincidencias = collect();
                $mensajeExtra = "No se encontraron registros asociados al CUI/DPI ingresado, pero la persona '$request->nombre_buscado' está registrada.";
            }
        } else {
            $coincidencias = collect([$registroCoincidente]);
        }
    } else {
        // Si no ingresó CUI y no hay coincidencias, dejar mensaje
        if ($coincidencias->isEmpty() && $request->nombre_buscado) {
            $mensajeExtra = "No se encontraron registros asociados al nombre '$request->nombre_buscado'.";
        }
    }

    $data = [
        'titulo' => 'REPORTE LISTA MP',
        'nombre_consultado' => $request->nombre_buscado ?? 'N/A',
        'tipo_identificacion' => $request->tipo_identificacion ?? 'Nombre/CUI',
        'nombre_usuario' => $usuario->nombre,
        'tipo_usuario' => $usuario->tipo_de_usuario ?? 'N/A',
        'agencia_usuario' => $agencia_usuario,
        'fecha_consulta' => now()->format('d/m/Y'),
        'hora_consulta' => now()->format('H:i:s'),
        'coincidencias' => $coincidencias,
        'hay_resultados' => $coincidencias->isNotEmpty(),
        'mensaje_extra' => $mensajeExtra,
    ];

    $pdf = Pdf::loadView('listamp.reporte', $data)->setPaper('a4', 'portrait');
    return $pdf->stream('reporte_lista_mp.pdf');
}



}