<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolesSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('roles')->insert([
            ['nombre' => 'Administrador'],
            ['nombre' => 'Doctor'],
            ['nombre' => 'Enfermera'],
            ['nombre' => 'Secretaria'],
            ['nombre' => 'Paciente'],
        ]);
    }
}
