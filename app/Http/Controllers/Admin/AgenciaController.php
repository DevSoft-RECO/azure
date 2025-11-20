<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Http\Request;
use App\Models\Agencia;

class AgenciaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $agencias = Agencia::all();
        return view('agencias.index', compact('agencias'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('agencias.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
            $request->validate([
            'numero_agencia' => 'required|integer|unique:agencias,numero_agencia',
            'nombre' => 'required|string|max:255',
            'ubicacion' => 'nullable|string|max:255',
            'gerente' => 'nullable|string|max:255',
        ]);

        Agencia::create($request->all());

        return redirect()->route('agencias.index')
                         ->with('success', 'Agencia creada correctamente.');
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
    public function edit(Agencia $agencia)
    {
        return view('agencias.edit', compact('agencia'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Agencia $agencia)
    {
        $request->validate([
            'numero_agencia' => 'required|integer|unique:agencias,numero_agencia,' . $agencia->id,
            'nombre' => 'required|string|max:255',
            'ubicacion' => 'nullable|string|max:255',
            'gerente' => 'nullable|string|max:255',
        ]);

        $agencia->update($request->all());

        return redirect()->route('agencias.index')
                         ->with('success', 'Agencia actualizada correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Agencia $agencia)
    {
        $agencia->delete();

        return redirect()->route('agencias.index')
                         ->with('success', 'Agencia eliminada correctamente.');
    }



public function getData()
{
    try {
        // Obtener todas las agencias
        $agencias = Agencia::select('id', 'numero_agencia', 'nombre', 'ubicacion');

        return DataTables::eloquent($agencias)
            ->addColumn('acciones', function($agencia) {
                return '
                    <div class="flex justify-center space-x-3">
                        <a href="'.route('agencias.edit', $agencia).'" 
                           class="text-blue-600 hover:text-blue-800 font-semibold transition-colors duration-200">
                            Editar
                        </a>
                        <form action="'.route('agencias.destroy', $agencia).'" method="POST" onsubmit="return confirm(\'¿Seguro que deseas eliminar esta agencia?\')" style="display:inline;">
                            '.csrf_field().method_field('DELETE').'
                            <button type="submit" class="text-red-600 hover:text-red-800 font-semibold transition-colors duration-200">
                                Eliminar
                            </button>
                        </form>
                    </div>
                ';
            })
            ->rawColumns(['acciones'])
            ->make(true);

    } catch (\Exception $e) {
        \Log::error('Error en getData() Agencias: ' . $e->getMessage());
        return response()->json(['error' => 'Error al cargar los datos de agencias'], 500);
    }
}

}
