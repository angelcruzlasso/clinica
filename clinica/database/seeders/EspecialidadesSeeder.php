<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EspecialidadesSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('especialidad')->insert([
            ['nombre' => 'Medicina General'],
            ['nombre' => 'Pediatría'],
            ['nombre' => 'Ginecología'],
            ['nombre' => 'Cardiología'],
            ['nombre' => 'Dermatología'],
        ]);
    }
}
