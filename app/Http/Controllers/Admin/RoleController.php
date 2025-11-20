<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role; 

class RoleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $roles = Role::all();
        return view('roles.lista', compact('roles'));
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

        $rol = Role::findOrFail($id);

        // 🔹 Agrupar permisos por la columna 'categoria'
        $permisos = Permission::all()->groupBy('categoria');

        $permisosAsignados = $rol->permissions->pluck('id')->toArray();

        return view('roles.edit', compact('rol', 'permisos', 'permisosAsignados'));
        // $rol = Role::findOrFail($id);
        // $permisos = Permission::all(); // TODOS los permisos disponibles
        // $permisosAsignados = $rol->permissions->pluck('id')->toArray(); // Permisos ya asignados
    
        // return view('roles.edit', compact('rol', 'permisos', 'permisosAsignados'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);
    
        $rol = Role::findOrFail($id);
    
        $rol->name = $request->name;
        $rol->guard_name = 'web';
        $rol->save();
    
        // Actualizar los permisos del rol
        $rol->syncPermissions($request->input('permissions', [])); // ← clave aquí
    
        return redirect()->route('roles.index')->with('success', 'Rol actualizado correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
