<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UsuariosSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('usuarios')->insert([
            [
                'username' => 'admin',
                'password' => Hash::make('admin123'),
                'nombre' => 'Pedro',
                'apellido' => 'Ibarra',
                'edad' => 35,
                'fecha_nac' => '1990-01-01',
                'role_id' => 1, // Administrador
            ],
            [
                'username' => 'doctor1',
                'password' => Hash::make('doctor123'),
                'nombre' => 'Carlos',
                'apellido' => 'Mendoza',
                'edad' => 40,
                'fecha_nac' => '1985-02-15',
                'role_id' => 2, // Doctor
            ],
            [
                'username' => 'enfermera1',
                'password' => Hash::make('enfermera123'),
                'nombre' => 'María',
                'apellido' => 'Ramírez',
                'edad' => 30,
                'fecha_nac' => '1995-03-20',
                'role_id' => 3, // Enfermera
            ],
            [
                'username' => 'secretaria1',
                'password' => Hash::make('secretaria123'),
                'nombre' => 'Lucía',
                'apellido' => 'Pérez',
                'edad' => 28,
                'fecha_nac' => '1997-07-10',
                'role_id' => 4, // Secretaria
            ],
            [
                'username' => 'paciente1',
                'password' => Hash::make('paciente123'),
                'nombre' => 'Ana',
                'apellido' => 'López',
                'edad' => 25,
                'fecha_nac' => '2000-05-05',
                'role_id' => 5, // Paciente
            ],
        ]);
    }
}
