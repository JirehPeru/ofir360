<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

/** Controlador del inicio y cierre de sesión (CU01 Iniciar sesión). */
class LoginController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        // Se puede ingresar con el nombre de usuario o con el correo electrónico
        $loginField = filter_var($request->username, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        $credentials = [
            $loginField => $request->username,
            'password' => $request->password,
            // Solo pueden ingresar los usuarios activos
            'activo' => true,
        ];

        // Auth::attempt compara la contraseña con el hash bcrypt guardado en la tabla users
        if (Auth::attempt($credentials, $request->filled('remember'))) {
            // Se regenera la sesión para evitar la fijación de sesión
            $request->session()->regenerate();
            $user = Auth::user();
            // Se registra la fecha y hora del último ingreso
            $user->update(['ultimo_login' => now()]);

            return redirect()->intended(route('dashboard'))
                ->with('success', '¡Bienvenido ' . $user->name . '!');
        }

        return back()->withErrors([
            'username' => 'Las credenciales son incorrectas o el usuario está inactivo.',
        ])->onlyInput('username');
    }

    public function logout(Request $request)
    {
        // Cerrar sesión: se invalida la sesión y se regenera el token CSRF
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('success', 'Sesión cerrada correctamente');
    }
}
