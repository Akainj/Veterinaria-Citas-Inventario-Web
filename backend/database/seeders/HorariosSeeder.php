<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HorariosSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('horarios')->insert([
            ['inicio_hora' => '06:00:00', 'final_hora' => '08:00:00', 'created_at' => now(), 'updated_at' => now()],
            ['inicio_hora' => '08:00:00', 'final_hora' => '10:00:00', 'created_at' => now(), 'updated_at' => now()],
            ['inicio_hora' => '10:00:00', 'final_hora' => '12:00:00', 'created_at' => now(), 'updated_at' => now()],
            ['inicio_hora' => '12:00:00', 'final_hora' => '14:00:00', 'created_at' => now(), 'updated_at' => now()],
            ['inicio_hora' => '14:00:00', 'final_hora' => '16:00:00', 'created_at' => now(), 'updated_at' => now()],
            ['inicio_hora' => '16:00:00', 'final_hora' => '18:00:00', 'created_at' => now(), 'updated_at' => now()],
            ['inicio_hora' => '18:00:00', 'final_hora' => '19:00:00', 'created_at' => now(), 'updated_at' => now()],
            ['inicio_hora' => '19:00:00', 'final_hora' => '20:00:00', 'created_at' => now(), 'updated_at' => now()],
            ['inicio_hora' => '20:00:00', 'final_hora' => '21:00:00', 'created_at' => now(), 'updated_at' => now()],
            ['inicio_hora' => '21:00:00', 'final_hora' => '23:00:00', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}