<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Doctor;
use App\Models\Appointment;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    // User Management (Admin)
    public function manageUsers()
    {
        $users = User::all();
        return view('admin.users', compact('users'));
    }

    public function editUser($id)
    {
        $user = User::findOrFail($id);
        return view('admin.edit-user', compact('user'));
    }

    public function updateUser(Request $request, $id)
    {
        // Validate the form data
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'role' => 'required|in:user,medico,admin,golden',
        ]);

        // Find user by ID
        $user = User::find($id);
        if (!$user) {
            return redirect()->route('admin.manageUsers')->with('error', 'Usuario no encontrado');
        }

        // Update user data
        $user->name = $request->name;
        $user->email = $request->email;
        $user->role = $request->role;
        $user->save();

        return redirect()->route('admin.manageUsers')->with('success', 'Usuario actualizado correctamente');
    }

    public function deleteUser($id)
    {
        User::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Usuario eliminado correctamente.');
    }

    public function dashboard()
    {
        $userCount = User::count();
        $doctorCount = Doctor::count();
        $appointmentCount = Appointment::count();

        return view('admin.dashboard', compact('userCount', 'doctorCount', 'appointmentCount'));
    }

    // Doctor Management (Admin)
    public function manageDoctors()
    {
        $doctors = Doctor::all();
        return view('admin.index', compact('doctors')); // Changed to 'admin.index'
    }

    public function createDoctor()
    {
        return view('admin.create'); // Changed to 'admin.create'
    }

    public function storeDoctor(Request $request)
    {
        // Validate form data
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'specialization' => 'required|string|max:255',
            'password' => 'required|string|min:8|confirmed',
            'codigo'=>'required|string|max:255'
        ]);

        // Create user in the users table with the role of 'medico'
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => 'medico',
        ]);

        // Create record in the doctors table with the corresponding user_id
        $doctor = Doctor::create([
            'name' => $request->name,
            'specialization' => $request->specialization,
            'user_id' => $user->id,
            'codigo'=>$request->codigo
        ]);

        // Assign the doctor_id to the newly created user in the users table
        $user->doctor_id = $doctor->id;
        $user->save();

        return redirect()->route('admin.doctors')->with('success', 'Médico creado exitosamente.');
    }

    public function editDoctor($id)
    {
        $doctor = Doctor::findOrFail($id);
        return view('admin.editdoc', compact('doctor')); // Changed to 'admin.edit'
    }

    public function updateDoctor(Request $request, $id)
    {
        // Validate form data
        $request->validate([
            'name' => 'required|string|max:255',
            'specialization' => 'required|string|max:255',
        ]);

        // Update doctor data
        $doctor = Doctor::findOrFail($id);
        $doctor->update([
            'name' => $request->name,
            'specialization' => $request->specialization,
        ]);

        // Update the corresponding user
        $user = User::where('doctor_id', $doctor->id)->first();
        if ($user) {
            $user->update([
                'name' => $request->name,
            ]);
        }

        return redirect()->route('admin.doctors')->with('success', 'Médico actualizado exitosamente.');
    }

    public function deleteDoctor($id)
    {
        $doctor = Doctor::findOrFail($id);
        $doctor->delete();

        // Also delete the corresponding user
        $user = User::where('doctor_id', $doctor->id)->first();
        if ($user) {
            $user->delete();
        }

        return redirect()->route('admin.doctors')->with('success', 'Médico eliminado exitosamente.');
    }
}
