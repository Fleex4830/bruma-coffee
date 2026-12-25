<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    // Mostrar formulario de registro
    public function register()
    {
        return view('auth.register');
    }

    // Procesar el registro
    public function store(Request $request)
    {
        // Validar los datos del formulario
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'last_name' => ['nullable', 'string', 'max:150'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        // Crear el usuario en la base de datos
        $user = User::create([
            'name' => $validated['name'],
            'last_name' => $validated['last_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'address' => $validated['address'],
            'password' => $validated['password'],
        ]);


        // Iniciar sesión automáticamente
            Auth::login($user);

            // Regenerar la sesión por seguridad
            $request->session()->regenerate();

            // Redirigir al inicio
            return redirect()->route('home');
    }

    // Mostrar formulario de inicio de sesion
    public function login()
    {
    return view('auth.login');
    }


    // proceso de login
    public function authenticate(Request $request)
    {
        // Validar los datos del formulario
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        
        if (Auth::attempt($credentials)) {
            //esto regenera la sesion
            $request->session()->regenerate();

            // Redirigir al inicio
            return redirect()->route('home');
        }

        // Si las credenciales son incorrectas
        //tambien devolvemos solo el email para la persitencia del formulario
        return back()->withErrors([
            'email' => 'El correo electrónico o la contraseña no son correctos.',
        ])->onlyInput('email');
    }

    // este es el encargado de logout
    public function logout(Request $request)
    {
        //cerramos la sesion actual 
        Auth::logout();

        // Invalidar la sesión actual
        $request->session()->invalidate();

        // Regenerar el token CSRF
        $request->session()->regenerateToken();

        // Redirigir al inicio
        return redirect()->route('home');
    }
}