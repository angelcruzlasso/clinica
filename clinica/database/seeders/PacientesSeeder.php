<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PacientesSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('pacientes')->insert([
            [
                'telefono' => '6000-0000',
                'direccion' => 'Ciudad de Panamá',
                'usuario_id' => 5, // paciente1
            ],
        ]);
    }
}
