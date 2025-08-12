<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ], [
            'email.required' => 'Este campo es obligatorio',
            'email.email' => 'Correo inválido',
            'password.required' => 'Este campo es obligatorio'
        ]);

        $credentials = $request->only('email', 'password');

        if (!Auth::attempt($credentials)) {
            return back()->with('error', 'Credenciales incorrectas')->withInput();
        }

        $usuario = Auth::user();

        /* if ($usuario->verificacion_token == 0) {
            Auth::logout(); // opcional: forzar logout si no está verificado
            return back()->with('error', 'Por favor, verifica tu correo electrónico.');
        }*/

        // Regenera la sesión para evitar fixation
        $request->session()->regenerate();

        if ($usuario->admin) {
            return redirect()->route('productos.index');
        } else {
            // Si tienes una ruta para usuarios normales, ponla aquí. Por ejemplo:
            return redirect()->route('login.form'); // o dashboard de usuario
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login.form');
    }
}
