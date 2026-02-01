<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appointment;
use App\Models\Doctor;
use Illuminate\Support\Facades\Log;

class AppointmentController extends Controller
{
    // Método para editar una cita
    public function edit($id)
    {
        // Buscar la cita por ID
        $appointment = Appointment::findOrFail($id);

        // Verificar que el doctor autenticado tenga permiso para editar la cita
        if ($appointment->doctor_id != auth()->id()) {
            return redirect()->route('medico.dashboard')->withErrors(['error' => 'No tienes permiso para editar esta cita.']);
        }

        // Mostrar la vista con la cita
        return view('medico.editcita', compact('appointment'));
    }

    // Método para actualizar una cita
    public function update(Request $request, $id)
    {
        // Buscar la cita por ID
        $appointment = Appointment::findOrFail($id);

        // Verificar que el doctor autenticado tenga permiso para actualizar la cita
        if ($appointment->doctor_id != auth()->id()) {
            return redirect()->route('medico.dashboard')->withErrors(['error' => 'No tienes permiso para actualizar esta cita.']);
        }

        // Validación de los datos de la cita
        $request->validate([
            'appointment_time' => 'required|date|after:now', // Solo fechas futuras
            'status' => 'required|in:pending,completed,cancelled',  // Validación de estado
        ]);

        // Actualizar la cita
        $appointment->update($request->only(['appointment_time', 'status']));

        // Redirigir con mensaje de éxito
        return redirect()->route('medico.dashboard')->with('success', 'Cita actualizada correctamente.');
    }

    // Método para eliminar una cita
    public function destroy($id)
    {
        try {
            // Buscar la cita por ID
            $appointment = Appointment::findOrFail($id);

            // Verificar que el doctor autenticado tenga permiso para eliminar la cita
            if ($appointment->doctor_id != auth()->id()) {
                return redirect()->route('medico.dashboard')->withErrors(['error' => 'No tienes permiso para eliminar esta cita.']);
            }

            // Eliminar la cita
            $appointment->delete();

            // Redirigir con mensaje de éxito
            return redirect()->route('medico.dashboard')->with('success', 'Cita eliminada exitosamente.');
            
        } catch (\Exception $e) {
            // Si ocurre un error, redirigir con un mensaje de error
            return redirect()->route('medico.dashboard')->withErrors(['error' => 'Hubo un error al intentar eliminar la cita.']);
        }
    }

    // Método para cancelar una cita
    public function cancel($id)
    {
        // Buscar la cita por ID
        $appointment = Appointment::findOrFail($id);

        // Verificar que el doctor autenticado tenga permiso para cancelar la cita
        if ($appointment->doctor_id != auth()->id()) {
            return back()->withErrors(['error' => 'No tienes permiso para cancelar esta cita.']);
        }

        // Cambiar el estado de la cita a 'cancelled'
        $appointment->status = 'cancelled';
        $appointment->save();

        // Redirigir con mensaje de éxito
        return redirect()->route('medico.dashboard')->with('success', 'Cita cancelada exitosamente.');
    }

    // Método para mostrar el formulario de creación de citas
    public function showCreateForm()
    {
        // Pasar los doctores disponibles para la creación de citas
        $doctors = Doctor::all();
        return view('medico.create', compact('doctors'));
    }

    // Método para crear una cita
    public function create(Request $request)
    {
        // Validación de los datos de la cita
        $request->validate([
            'doctor_id' => 'required|exists:doctors,id',  // Validación de existencia de doctor
            'appointment_time' => 'required|date|after:now', // Solo fechas futuras
        ]);

        // Verificar si la cita ya existe en el horario seleccionado
        $exists = Appointment::where('doctor_id', $request->doctor_id)
            ->where('appointment_time', $request->appointment_time)
            ->exists();

        if ($exists) {
            return back()->withErrors(['appointment_time' => 'Este horario ya está ocupado.']);
        }

        // Crear la cita
        Appointment::create([
            'user_id' => auth()->id(),
            'doctor_id' => $request->doctor_id,
            'appointment_time' => $request->appointment_time,
            'status' => 'pending',  // Estado inicial de la cita
        ]);

        // Redirigir con mensaje de éxito
        return redirect()->back()->with('success', 'Cita agendada exitosamente.');
    }

    // Método para almacenar una cita (similar a create, se puede combinar si es necesario)
    

public function store(Request $request)
{
    Log::info('Datos recibidos:', $request->all()); // Registro de datos

    $request->validate([
        'doctor_id' => 'required|exists:doctors,id',
        'appointment_time' => 'required|date|after:now',
    ]);

    Appointment::create([
        'user_id' => auth()->id(),
        'doctor_id' => $request->doctor_id,
        'appointment_time' => $request->appointment_time,
        'status' => 'pending',
    ]);

    return redirect()->back()->with('success', 'Cita agendada correctamente.');
}

}
