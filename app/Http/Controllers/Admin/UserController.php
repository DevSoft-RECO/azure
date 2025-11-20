<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Agencia;
use Illuminate\Support\Facades\Hash;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::with('agencia')->get();
        return view('users.index', compact('users'));
        
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $agencias = Agencia::all();
        return view('users.create', compact('agencias'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'idagencia' => 'required|exists:agencias,id',
            'nombre' => 'required|string|max:255',
            'codigo' => 'nullable|string|max:50',
            'tipo_de_usuario' => 'required|string|max:50',
            'login' => 'required|string|max:50|unique:users,login',
            'clave' => 'required|string|min:6',
            // 'condicion' => 'required|boolean', // ya no es necesario
        ]);

        $user = new User();
        $user->idagencia = $request->idagencia;
        $user->nombre = $request->nombre;
        $user->codigo = $request->codigo;
        $user->tipo_de_usuario = $request->tipo_de_usuario;
        $user->login = $request->login;
        $user->clave = $request->clave;      // texto plano
        $user->password = $request->clave;   // hash automático gracias al mutator
        $user->condicion = 1; // valor por defecto activo
        $user->save();

        return redirect()->route('users.index')->with('success', 'Usuario creado correctamente');
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        $agencias = Agencia::all();
        return view('users.edit', compact('user', 'agencias'));
    }

    /**
     * Update the specified resource in storage.
     */

    public function update(Request $request, User $user)
    {
        $request->validate([
            'idagencia' => 'required|exists:agencias,id',
            'nombre' => 'required|string|max:255',
            'codigo' => 'nullable|string|max:50',
            'tipo_de_usuario' => 'required|string|max:50',
            'login' => 'required|string|max:50|unique:users,login,' . $user->id,
            'clave' => 'nullable|string|min:6', // opcional: si se deja vacío no cambia
            'condicion' => 'required|boolean',
        ]);

        $user->idagencia = $request->idagencia;
        $user->nombre = $request->nombre;
        $user->codigo = $request->codigo;
        $user->tipo_de_usuario = $request->tipo_de_usuario;
        $user->login = $request->login;
        $user->condicion = $request->condicion;

        if ($request->filled('clave')) {
            $user->clave = $request->clave;
            $user->password = $request->clave; // hash automático
        }

        $user->save();

        return redirect()->route('users.index')->with('success', 'Usuario actualizado correctamente');
    }


        public function toggleStatus(User $user)
    {
        $user->condicion = !$user->condicion;
        $user->save();

        $status = $user->condicion ? 'activado' : 'desactivado';
        return redirect()->route('users.index')->with('success', "Usuario $status correctamente");
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('users.index')->with('success', 'Usuario eliminado correctamente');
    }

    /**
     * Mostrar la contraseña en texto plano
     */
    public function showClave(User $user)
    {
        return view('users.show-clave', ['user' => $user]);
    }


public function getData()
{
    try {
        // Obtener usuarios con su agencia - importante para serverSide
        $users = User::with('agencia')->select('users.*');

        return DataTables::eloquent($users)
            ->addColumn('agencia', function($user) {
                return $user->agencia->nombre ?? '—';
            })
            ->addColumn('condicion', function($user) {
                return $user->condicion
                    ? '<span class="px-2 py-1 rounded-full bg-green-100 text-green-700 text-xs font-semibold">Activo</span>'
                    : '<span class="px-2 py-1 rounded-full bg-red-100 text-red-700 text-xs font-semibold">Inactivo</span>';
            })
            ->addColumn('acciones', function($user) {
                return '
                    <div class="flex justify-center space-x-3">
                        <a href="'.route('usuarios.roles.edit', $user->id).'" 
                            class="px-3 py-1.5 bg-teal-600 hover:bg-teal-700 text-white text-xs rounded-lg transition">
                            Asignar Rol
                        </a>
                        <a href="'.route('users.edit', $user).'" 
                           class="text-blue-600 hover:text-blue-800 font-semibold transition-colors duration-200">
                            Editar
                        </a>
                        <a href="'.route('users.show-clave', $user).'" 
                           class="text-gray-600 hover:text-gray-900 font-semibold transition-colors duration-200">
                            Ver
                        </a>
                    </div>
                ';
            })
            ->rawColumns(['condicion', 'acciones'])
            ->make(true);
            
    } catch (\Exception $e) {
        \Log::error('Error en getData(): ' . $e->getMessage());
        return response()->json(['error' => 'Error al cargar los datos'], 500);
    }
}


}
