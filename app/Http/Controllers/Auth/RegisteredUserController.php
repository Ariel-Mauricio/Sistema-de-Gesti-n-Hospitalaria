<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create()
    {
        $doctors = Doctor::all(); // Obtenemos todos los doctores
        return view('auth.register', compact('doctors'));
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request)
    {
        // Validación del formulario de registro, incluyendo el código
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'codigo' => ['required'], // Asegúrate de que el código esté presente
        ]);

        // Verificar que el código existe en la tabla `doctors`
        $doctor = Doctor::where('codigo', $request->codigo)->first();
        if (!$doctor) {
            return redirect()->back()->withErrors(['codigo' => 'Código de doctor inválido.']);
        }

        // Crear el usuario y asociarlo al doctor encontrado
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'user',
            'doctor_id' => $doctor->id, // Asigna el ID del doctor encontrado
        ]);

        // Autenticar al usuario y redirigir
        Auth::login($user);

        return redirect(RouteServiceProvider::HOME);
    }
}
