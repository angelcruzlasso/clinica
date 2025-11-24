<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AlergiasSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('alergias')->insert([
            ['nombre' => 'Polen'],
            ['nombre' => 'Maní'],
            ['nombre' => 'Polvo'],
            ['nombre' => 'Gluten'],
            ['nombre' => 'Mariscos'],
        ]);
    }
}
