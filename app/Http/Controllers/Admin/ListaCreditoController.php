<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Http\Request;
use App\Models\ListaCredito;
use App\Traits\FiltroFechas;

class ListaCreditoController extends Controller
{

     use FiltroFechas;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
    return view('listacredito.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('listacredito.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $request->validate([
            'id_usuario' => 'nullable|string|max:20',
            'dpi' => 'nullable|string|max:20',
            'nombre' => 'required|string|max:255',
            'motivo' => 'nullable|string|max:255',
            'descripcion' => 'nullable|string',
        ]);

        ListaCredito::create($request->all());

        return redirect()
            ->route('listaCredito.index')
            ->with('success', 'Registro agregado correctamente.');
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
    public function edit($id)
    {
        $credito = ListaCredito::findOrFail($id);
        return view('listacredito.edit', compact('credito'));
    }


    /**
     * Update the specified resource in storage.
     */
     public function update(Request $request, $id)
    {
        $request->validate([
            'id_usuario' => 'nullable|string|max:20',
            'dpi' => 'nullable|string|max:20',
            'nombre' => 'required|string|max:255',
            'motivo' => 'nullable|string|max:255',
            'descripcion' => 'nullable|string',
        ]);

        $credito = ListaCredito::findOrFail($id);
        $credito->update($request->all());

        return redirect()
            ->route('listaCredito.index')
            ->with('success', 'Registro actualizado correctamente.');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $credito = ListaCredito::findOrFail($id);
        $credito->delete();

        return redirect()
            ->route('listaCredito.index')
            ->with('success', 'Registro eliminado correctamente.');
    }


        public function getData(Request $request)
            {
                if (!$request->ajax()) {
                    return abort(404);
                }

                $query = ListaCredito::select([
                    'id',
                    'id_usuario',
                    'dpi',
                    'nombre',
                    'motivo',
                    'descripcion',
                    // Agrega solo los campos necesarios para mejorar el rendimiento
                ]);

                    // 🔹 Filtro por rango de fechas
        // ⭐ APLICAR TRAIT DE FECHAS
        $query = $this->FiltrarporFechas(
            $query,
            $request->fecha_inicio,
            $request->fecha_fin,
            'updated_at'
        );

                return DataTables::eloquent($query)
                    ->addColumn('acciones', function ($item) {
                        return view('components.tablalistacredito.acciones', compact('item'))->render();
                    })
                    ->escapeColumns([]) // Permite HTML optimizado sin usar rawColumns
                    ->orderColumn('id', 'id $1') // Mejora ordenamiento por ID
                    ->make(true);
            }


    // public function getData(Request $request)
    // {
    //     // Verifica que la petición sea AJAX
    //     if ($request->ajax()) {
    //         $query = ListaCredito::query();

    //         return DataTables::eloquent($query)
    //             ->addColumn('acciones', function ($item) {
    //                 return '
    //                     <div class="flex justify-center space-x-3">
    //                         <a href="'.route('listaCredito.edit', $item->id).'" class="text-blue-600 hover:text-blue-800 font-semibold">Editar</a>
    //                         <form action="'.route('listaCredito.destroy', $item->id).'" method="POST" onsubmit="return confirm(\'¿Seguro que deseas eliminar este registro?\')" style="display:inline;">
    //                             '.csrf_field().method_field('DELETE').'
    //                             <button type="submit" class="text-red-600 hover:text-red-800 font-semibold">Eliminar</button>
    //                         </form>
    //                     </div>
    //                 ';
    //             })
    //             ->rawColumns(['acciones'])
    //             ->make(true);
    //     }

    //     // Si no es AJAX, retornamos vacío o redirigimos
    //     return abort(404);
    // }
}
