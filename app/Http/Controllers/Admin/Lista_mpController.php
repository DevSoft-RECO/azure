<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Http\Request;
use App\Models\Lista_mp;
use App\Models\TipoIdentidad;
use App\Traits\FiltroFechas;

class Lista_mpController extends Controller
{

    use FiltroFechas;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('listamp.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $tiposIdentidad = TipoIdentidad::pluck('nombre'); // solo nombres
        return view('listamp.create', compact('tiposIdentidad'));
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
            'fiscalia' => 'nullable|string|max:255',
            'oficio' => 'nullable|string|max:100',
            'tipo_p' => 'nullable|string|max:50',
            'fecha_cooperativa' => 'nullable|date',
            'fecha_cumplimiento' => 'nullable|date',
        ]);

        Lista_mp::create($request->all());

        return redirect()->route('listamp.index')
                         ->with('success', 'Registro creado correctamente');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $tiposIdentidad = TipoIdentidad::pluck('nombre');
        $item = Lista_mp::findOrFail($id);
        return view('listamp.edit', compact('item','tiposIdentidad'));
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
            'fiscalia' => 'nullable|string|max:255',
            'oficio' => 'nullable|string|max:100',
            'tipo_p' => 'nullable|string|max:50',
            'fecha_cooperativa' => 'nullable|date',
            'fecha_cumplimiento' => 'nullable|date',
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


public function getFilteredData(Request $request)
{
    $query = Lista_mp::query();

    // 🔍 Filtro global de búsqueda (DataTables 2.x)
    $search = $request->input('search', []);
    $searchValue = $search['value'] ?? null;

    if ($searchValue) {
        $palabras = array_filter(explode(' ', strtolower(trim($searchValue))));
        $query->where(function ($q) use ($palabras) {
            foreach ($palabras as $palabra) {
                $q->orWhereRaw('LOWER(nombre) LIKE ?', ["%{$palabra}%"])
                  ->orWhereRaw('LOWER(cui) LIKE ?', ["%{$palabra}%"])
                  ->orWhereRaw('LOWER(nit) LIKE ?', ["%{$palabra}%"]);
            }
        });
    }

    // 📅 Filtro por rango de fechas
        // ⭐ APLICAR TRAIT DE FECHAS
        $query = $this->FiltrarporFechas(
            $query,
            $request->fecha_inicio,
            $request->fecha_fin,
            'updated_at'
        );

    // ⚙️ Ordenamiento
    if ($request->has('order')) {
        $order = $request->input('order')[0];
        $columns = $request->input('columns');
        $columnName = $columns[$order['column']]['data'] ?? 'iddatos';
        $direction = $order['dir'] ?? 'asc';
        $query->orderBy($columnName, $direction);
    }

    // ✅ Devuelve los datos listos para DataTables
    return DataTables::eloquent($query)
        ->addColumn('acciones', function ($item) {
            return '
                <div class="flex justify-center space-x-3">
                    <a href="' . route('listamp.edit', $item->iddatos) . '" 
                       class="text-blue-600 hover:text-blue-800 font-semibold">
                        Editar
                    </a>
                </div>
            ';
        })
        ->rawColumns(['acciones'])
        ->toJson();
}

}
