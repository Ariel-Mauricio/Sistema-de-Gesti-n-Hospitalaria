<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Doctor;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Crear usuario administrador
        $admin = User::updateOrCreate([
            'email' => 'admin@example.com', // Cambia el correo si es necesario
        ], [
            'name' => 'Admin',
            'password' => bcrypt('password'), // Cambia la contraseña si es necesario
            'role' => 'admin',
        ]);

        // Crear usuario médico
        $doctorUser = User::updateOrCreate([
            'email' => 'doctor@example.com', // Cambia el correo si es necesario
        ], [
            'name' => 'Doctor',
            'password' => bcrypt('password'), // Cambia la contraseña si es necesario
            'role' => 'medico',
        ]);

        // Crear entrada en la tabla doctors para el médico
        Doctor::updateOrCreate([
            'user_id' => $doctorUser->id,
        ], [
            'name' => 'Doctor',
            'specialization' => 'General Medicine', // Cambia la especialidad si es necesario
            'codigo'=> '1234'
        ]);
    }
}
