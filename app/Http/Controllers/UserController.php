<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    public function dashboard()
    {
        $user = auth()->user();
        $doctor = $user->doctor;
        $appointments = $user->appointments;

        return view('user.dashboard', compact('user', 'doctor', 'appointments'));
    }

    public function index()
    {
        return view('user\dashboard', compact('doctor'));
    }

    // Método para actualizar los datos del usuario (tipo de banco y comprobante)
    public function update(Request $request)
    {
        $request->validate([
            'bank_type' => 'required|string|max:255',
            'comprobante' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $user = auth()->user();
        $user->bank_type = $request->bank_type;

        // Manejo del comprobante (imagen)
        if ($request->hasFile('comprobante')) {
            $comprobantePath = $request->file('comprobante')->store('comprobantes', 'public');
            $user->comprobante = $comprobantePath;
        }

        $user->save();

        return redirect()->route('user.dashboard')->with('success', 'Datos actualizados exitosamente.');
    }

    public function goldenDashboard()
    {
        $user = auth()->user();

        // Cargar la relación del doctor si existe
        $doctor = $user->doctor;
        $appointments = $user->appointments;
        return view('golden.dashboard', compact('user', 'doctor', 'appointments'));
    }

    public function showHistorial($id)
    {
        $user = User::findOrFail($id);
        $historial = $user->historialClinico;

        return view('user.historial', compact('user', 'historial'));
    }
}