<?php

namespace App\Http\Controllers;

use App\Models\Prescription;
use App\Models\User;
use Illuminate\Http\Request;

class PrescriptionController extends Controller
{
    public function create(User $user)
    {
        return view('medico.create_prescription', compact('user'));
    }
    


public function destroy($id)
    {
        // Buscar la prescripción por su ID
        $prescription = Prescription::findOrFail($id);

        // Eliminar la prescripción
        $prescription->delete();

        // Redirigir con un mensaje de éxito
        return redirect()->back()->with('success', 'La prescripción ha sido eliminada exitosamente.');
    }

    public function store(Request $request, User $user)
    {
        $validated = $request->validate([
            'date' => 'required|date',
            'medication' => 'required|string|max:255',
            'description' => 'required|string',
            'steps_to_follow' => 'required|string',
        ]);

        Prescription::create([
            'user_id' => $user->id,
            'doctor_id' => $user->doctor_id, // Asegúrate de que $user->doctor_id tiene un valor válido
            'date' => $validated['date'],
            'medication' => $validated['medication'],
            'description' => $validated['description'],
            'steps_to_follow' => $validated['steps_to_follow'],
        ]);

        return redirect()->back()->with('success', 'Receta creada exitosamente.');
    }

    public function show(User $user)
    {
        $prescriptions = Prescription::where('user_id', $user->id)->get();
        return view('medico.prescriptions', compact('user', 'prescriptions'));
    }
    public function viewPrescriptions()
{
    $user = auth()->user();
    $prescriptions = Prescription::where('user_id', $user->id)->get();

    return view('user.prescriptions', compact('prescriptions'));
}
public function viewPrescriptionsgolden()
{
    $user = auth()->user();

    // Verificamos que el usuario tenga el rol "golden"
    if ($user->role !== 'golden') {
        abort(403, 'Acceso denegado.');
    }

    $prescriptions = Prescription::where('user_id', $user->id)->get();

    return view('golden.prescriptions', compact('prescriptions'));
}


}

