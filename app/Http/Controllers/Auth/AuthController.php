<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    /**
     * Mostrar formulario de login
     */
    public function login()
    {
        if (Auth::check()) {
            return redirect()->intended('mp/panel_principal');
        }
        return view('auth.login');
    }

    /**
     * Autenticar usuario
     */
    public function auth_login(Request $request)
    {
        // Validación de campos
        $request->validate([
            'login' => 'required|string',
            'clave' => 'required|string'
        ]);

        $remember = $request->has('remember');

        // Buscar usuario activo
        $user = User::where('login', $request->login)
                    ->where('condicion', 1)
                    ->first();

        if (!$user || !Hash::check($request->clave, $user->password)) {
            return back()->with('error', 'Por favor revise las credenciales');
        }

        // Autenticación exitosa
        Auth::login($user, $remember);
        $request->session()->regenerate();

        return redirect()->intended('mp/panel_principal');
    }

    /**
     * Cerrar sesión
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
