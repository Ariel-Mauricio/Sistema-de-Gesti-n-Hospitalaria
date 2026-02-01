<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\MedicoController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\HistorialClinicoController;
use App\Http\Controllers\PrescriptionController;
use App\Http\Controllers\HistorialController;

// Ruta principal
Route::get('/', function () {
    return view('welcome');
});

// Ruta general para dashboard
Route::get('/dashboard', function () {
    $role = auth()->user()->role;
    switch ($role) {
        case 'admin':
            return redirect()->route('admin.dashboard');
        case 'medico':
            return redirect()->route('medico.dashboard');
        case 'golden':
            return redirect()->route('golden.dashboard');
        case 'user':
            return redirect()->route('user.dashboard');
        default:
            return view('dashboard');
    }
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'role:medico'])->group(function () {
    Route::get('/usuarios/{user}/historial', [HistorialClinicoController::class, 'show'])->name('historial.show');
    Route::get('/historial/{user}', [HistorialClinicoController::class, 'showForm'])->name('historial.form');
    Route::post('/historial/{user}', [HistorialClinicoController::class, 'store'])->name('historial.store');
    
    // Rutas para edición
    Route::get('/historial/{user}/edit', [HistorialClinicoController::class, 'edit'])->name('historial.edit');
    Route::patch('/historial/{user}', [HistorialClinicoController::class, 'update'])->name('historial.update');
    Route::get('/medico/historial/{id}', [HistorialController::class, 'show'])->name('medico.historial.show');
});

//rutas para recetas
Route::get('usuarios/{user}/prescriptions/create', [PrescriptionController::class, 'create'])->name('prescriptions.create');
Route::post('usuarios/{user}/prescriptions', [PrescriptionController::class, 'store'])->name('prescriptions.store');
Route::get('usuarios/{user}/prescriptions', [PrescriptionController::class, 'show'])->name('prescriptions.show');
Route::delete('/prescripciones/{id}', [PrescriptionController::class, 'destroy'])->name('prescripciones.destroy');

// Rutas de Registro
Route::get('/register', [RegisteredUserController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisteredUserController::class, 'store']);

// **Rutas para Médicos**
Route::middleware(['auth', 'role:medico'])->group(function () {
    // Dashboard del médico
    Route::get('/medico/dashboard', [MedicoController::class, 'index'])->name('medico.dashboard');
    
    // Edición de cita
    Route::get('/medico/edit/{id}', [MedicoController::class, 'edit'])->name('medico.edit');
    Route::patch('/medico/update/{id}', [MedicoController::class, 'update'])->name('medico.update');
    Route::delete('/medico/cita/{id}', [MedicoController::class, 'destroy'])->name('appointments.destroy');
    
    // Cancelar cita
    Route::patch('/medico/cita/{id}/cancelar', [MedicoController::class, 'cancel'])->name('appointments.cancel');
    // Gestión de citas del médico
    Route::get('/appointments', [AppointmentController::class, 'index'])->name('appointments.index');
    Route::get('/appointments/create', [AppointmentController::class, 'showCreateForm'])->name('appointments.createForm');
    Route::post('/appointments', [AppointmentController::class, 'store'])->name('appointments.store');
    Route::delete('/medico/citas/{id}', [MedicoController::class, 'destroy'])->name('medico.destroy');
    Route::patch('/appointments/{id}/cancel', [AppointmentController::class, 'cancel'])->name('appointments.cancel');
    Route::delete('/appointments/{id}', [AppointmentController::class, 'destroy'])->name('appointments.destroy');  
    Route::post('/appointments', [AppointmentController::class, 'store'])->name('appointments.store');
});

// **Rutas para Golden Users**
Route::middleware(['auth', 'role:golden'])->group(function () {
    Route::get('/golden/dashboard', function () {
        return view('golden.dashboard');
    })->name('golden.dashboard');

    Route::get('/golden/dashboard', [UserController::class, 'goldenDashboard'])->name('golden.dashboard');

    Route::get('/golden/appointments/create', [AppointmentController::class, 'showCreateForm'])
        ->name('golden.appointments.createForm');
    Route::post('/golden/appointments', [AppointmentController::class, 'store'])
        ->name('golden.appointments.create');

    // Nueva ruta para ver recetas
    Route::get('/golden/mis-recetas', [PrescriptionController::class, 'viewPrescriptionsgolden'])
        ->name('golden.prescriptions.view');
    Route::get('/golden/historial/{id}', [HistorialController::class, 'show'])->name('golden.historial.show');
});

// **Rutas para Usuarios**
Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/user/dashboard', [UserController::class, 'dashboard'])->name('user.dashboard');
    Route::patch('/user/update', [UserController::class, 'update'])->name('user.update');

    Route::get('/user/appointments/create', [AppointmentController::class, 'showCreateForm'])
        ->name('user.appointments.createForm');
    Route::post('/user/appointments', [AppointmentController::class, 'store'])
        ->name('user.appointments.create');
    Route::get('/mis-recetas', [PrescriptionController::class, 'viewPrescriptions'])->name('user.prescriptions.view');
    Route::get('/user/historial/{id}', [HistorialController::class, 'show'])->name('user.historial.show');
});

// **Rutas para Administradores**
Route::middleware(['auth', 'role:admin'])->group(function () {
    // Dashboard del administrador
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    
    // Gestión de usuarios
    Route::get('/admin/users', [AdminController::class, 'manageUsers'])->name('admin.manageUsers');
    Route::get('/admin/users/edit/{id}', [AdminController::class, 'editUser'])->name('admin.editUser');
    Route::patch('/admin/users/edit/{id}', [AdminController::class, 'updateUser'])->name('admin.updateUser');
    Route::delete('/admin/users/{id}', [AdminController::class, 'deleteUser'])->name('admin.deleteUser'); // Ruta para eliminar usuario

    // Gestión de médicos
    Route::get('/admin/doctors', [AdminController::class, 'manageDoctors'])->name('admin.doctors');
    Route::get('/admin/create', [AdminController::class, 'createDoctor'])->name('admin.create');
    Route::post('/admin/store', [AdminController::class, 'storeDoctor'])->name('admin.store');
    Route::get('/admin/editdoc/{id}', [AdminController::class, 'editDoctor'])->name('admin.edit');
    Route::patch('/admin/update/{id}', [AdminController::class, 'updateDoctor'])->name('admin.update');
    Route::delete('/admin/delete/{id}', [AdminController::class, 'deleteDoctor'])->name('admin.delete'); // Ruta para eliminar médico
});

// **Rutas para el Perfil (todos los roles)**
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::get('/historial/{id}', [HistorialController::class, 'show'])->name('historial.show');
