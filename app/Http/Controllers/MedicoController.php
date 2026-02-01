<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Doctor;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Carbon\Carbon;

class MedicoController extends Controller
{
    /**
     * Muestra el dashboard del médico.
     */
    public function index()
    {
        // Obtener el doctor autenticado
        $doctor = Doctor::where('user_id', auth()->id())->first();

        // Verificar si el doctor existe
        if (!$doctor) {
            return redirect()->route('dashboard')->with('error', 'Doctor no encontrado.');
        }

        // Obtener los usuarios asignados al doctor
        $users = User::where('doctor_id', $doctor->id)->get();

        // Obtener las citas asignadas al doctor, ordenadas por fecha más cercana
        $appointments = Appointment::where('doctor_id', $doctor->id)
            ->with('user')
            ->orderBy('appointment_time', 'asc')
            ->get();

        // Pasar las variables a la vista
        return view('medico.dashboard', compact('users', 'appointments'));
    }

    /**
     * Muestra el formulario de edición para una cita específica.
     *
     * @param int $id ID de la cita
     */
    public function edit($id)
    {
        $appointment = Appointment::find($id);

        if (!$appointment) {
            return redirect()->route('medico.dashboard')->with('error', 'Cita no encontrada.');
        }

        $doctor = Doctor::where('user_id', auth()->id())->first();
        if (!$doctor || $appointment->doctor_id !== $doctor->id) {
            return redirect()->route('medico.dashboard')->with('error', 'No tienes autorización para editar esta cita.');
        }

        $appointment->appointment_time = Carbon::parse($appointment->appointment_time)->format('Y-m-d\TH:i');

        return view('medico.editcita', compact('appointment'));
    }

    /**
     * Actualiza una cita existente.
     *
     * @param Request $request
     * @param int $id ID de la cita
     */
    public function update(Request $request, $id)
    {
        $appointment = Appointment::findOrFail($id);

        $doctor = Doctor::where('user_id', auth()->id())->first();
        if (!$doctor || $appointment->doctor_id !== $doctor->id) {
            return redirect()->route('medico.dashboard')->with('error', 'No tienes autorización para actualizar esta cita.');
        }

        $request->validate([
            'appointment_time' => 'required|date|after:now',
            'comment' => 'nullable|string|max:255',
        ]);

        $appointment->update([
            'appointment_time' => Carbon::parse($request->input('appointment_time'))->format('Y-m-d H:i:s'),
            'comment' => $request->input('comment'),
        ]);

        return redirect()->route('medico.dashboard')->with('success', 'Cita actualizada con éxito');
    }

    /**
     * Elimina una cita existente.
     *
     * @param int $id ID de la cita
     */
    public function destroy($id)
    {
        $appointment = Appointment::find($id);

        if (!$appointment) {
            return redirect()->route('medico.dashboard')->with('error', 'Cita no encontrada.');
        }

        $doctor = Doctor::where('user_id', auth()->id())->first();
        if (!$doctor || $appointment->doctor_id !== $doctor->id) {
            return redirect()->route('medico.dashboard')->with('error', 'No tienes autorización para eliminar esta cita.');
        }

        try {
            $appointment->delete();
            return redirect()->route('medico.dashboard')->with('success', 'Cita eliminada con éxito.');
        } catch (\Exception $e) {
            return redirect()->route('medico.dashboard')->with('error', 'Hubo un problema al eliminar la cita.');
        }
    }
}
