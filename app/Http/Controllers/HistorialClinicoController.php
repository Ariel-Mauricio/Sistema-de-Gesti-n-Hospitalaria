<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class HistorialClinicoController extends Controller
{
    public function showForm(User $user)
    {
        return view('medico.historial_form', compact('user'));
    }

    public function show(User $user)
    {
        $historial = $user->historialClinico; // Obtiene el historial asociado al usuario

        if (!$historial) {
            return redirect()->back()->with('error', 'El usuario no tiene un historial clínico registrado.');
        }

        return view('medico.ver_historial', compact('user', 'historial'));
    }

    public function store(Request $request, User $user)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'tipo_documento' => 'required|string',
            'numero_documento' => 'required|string|max:255',
            'fecha_nacimiento' => 'required|date',
            'sexo' => 'required|string',
            'edad' => 'required|integer',
            'ocupacion' => 'nullable|string|max:255',
            'pais' => 'nullable|string|max:255',
            'provincia' => 'nullable|string|max:255',
            'domicilio' => 'nullable|string|max:255',
            'telefono' => 'nullable|string|max:15',
            'telefono_familiares' => 'nullable|string|max:15',
            'enfermedades' => 'nullable|string',
            'alergias' => 'nullable|string',
            'cirugias' => 'nullable|string',
            'traumatismos' => 'nullable|string',
            'medicamentos' => 'nullable|string',
            'tabaquismo' => 'nullable|string',
            'alcoholismo' => 'nullable|string',
            'toxicomanias' => 'nullable|string',
            'actividad_fisica' => 'nullable|string',
            'alimentacion' => 'nullable|string',
            'padre' => 'nullable|string',
            'madre' => 'nullable|string',
            'hermanos' => 'nullable|string',
            'abuelos' => 'nullable|string',
            'otros' => 'nullable|string',
            'peso' => 'nullable|numeric|between:0,999.99',
            'altura' => 'nullable|numeric|between:0,999.99',
            'presion_sistolica' => 'nullable|integer|min:0',
            'presion_diastolica' => 'nullable|integer|min:0',
            'frecuencia_cardiaca' => 'nullable|integer|min:0',
            'frecuencia_respiratoria' => 'nullable|integer|min:0',
            'temperatura' => 'nullable|numeric|between:0,999.99',
        ]);

        // Guardar los datos en la tabla `historiales_clinicos`.
        $user->historialClinico()->create($validated);

        return redirect()->back()->with('success', 'Historial clínico guardado exitosamente.');
    }
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'tipo_documento' => 'required|string',
            'numero_documento' => 'required|string|max:255',
            'fecha_nacimiento' => 'required|date',
            'sexo' => 'required|string',
            'edad' => 'required|integer',
            'ocupacion' => 'nullable|string|max:255',
            'pais' => 'nullable|string|max:255',
            'provincia' => 'nullable|string|max:255',
            'domicilio' => 'nullable|string|max:255',
            'telefono' => 'nullable|string|max:15',
            'telefono_familiares' => 'nullable|string|max:15',
            'enfermedades' => 'nullable|string',
            'alergias' => 'nullable|string',
            'cirugias' => 'nullable|string',
            'traumatismos' => 'nullable|string',
            'medicamentos' => 'nullable|string',
            'tabaquismo' => 'nullable|string',
            'alcoholismo' => 'nullable|string',
            'toxicomanias' => 'nullable|string',
            'actividad_fisica' => 'nullable|string',
            'alimentacion' => 'nullable|string',
            'padre' => 'nullable|string',
            'madre' => 'nullable|string',
            'hermanos' => 'nullable|string',
            'abuelos' => 'nullable|string',
            'otros' => 'nullable|string',
            'peso' => 'nullable|numeric|between:0,999.99',
            'altura' => 'nullable|numeric|between:0,999.99',
            'presion_sistolica' => 'nullable|integer|min:0',
            'presion_diastolica' => 'nullable|integer|min:0',
            'frecuencia_cardiaca' => 'nullable|integer|min:0',
            'frecuencia_respiratoria' => 'nullable|integer|min:0',
            'temperatura' => 'nullable|numeric|between:0,999.99',
        ]);

        // Actualizar los datos en la tabla `historiales_clinicos`.
        $user->historialClinico->update($validated);

        return redirect()->back()->with('success', 'Historial clínico guardado exitosamente.');
    }
    public function edit(User $user)
{
    $historial = $user->historialClinico; // Obtiene el historial asociado al usuario
    return view('medico.edit_historial', compact('user', 'historial'));
}







public function viewHistorial()
{
    $user = auth()->user();
    $historial = $user->historialClinico;

    return view('user.historial', compact('historial'));
}
public function viewHistorialgolden()
{
    $user = auth()->user();
    $historial = $user->historialClinico;

    return view('golden.historial', compact('historial'));
}




}
