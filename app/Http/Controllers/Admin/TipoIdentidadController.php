<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TipoIdentidad;

class TipoIdentidadController extends Controller
{
    public function index()
    {
        $tipos = TipoIdentidad::orderBy('nombre')->get();

        return view('tipo_identidad.index', compact('tipos'));
    }

    /**
     * Muestra el formulario para crear un nuevo tipo de identidad.
     */
    public function create()
    {
        return view('tipo_identidad.create');
    }

    /**
     * Guarda un nuevo tipo de identidad en la base de datos.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:150|unique:tipo_identidad,nombre',
        ]);

        TipoIdentidad::create([
            'nombre' => $request->nombre,
        ]);

        return redirect()->route('tipo_identidad.index')
            ->with('success', 'Tipo de identidad creado correctamente.');
    }

    /**
     * Muestra el formulario para editar un tipo de identidad existente.
     */
    public function edit(TipoIdentidad $tipoIdentidad)
    {
        return view('tipo_identidad.edit', compact('tipoIdentidad'));
    }

    /**
     * Actualiza un tipo de identidad existente.
     */
    public function update(Request $request, TipoIdentidad $tipoIdentidad)
    {
        $request->validate([
            'nombre' => 'required|string|max:150|unique:tipo_identidad,nombre,' . $tipoIdentidad->id,
        ]);

        $tipoIdentidad->update([
            'nombre' => $request->nombre,
        ]);

        return redirect()->route('tipo_identidad.index')
            ->with('success', 'Tipo de identidad actualizado correctamente.');
    }
}
