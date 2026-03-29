<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Trabajador;
class TrabajadorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Trabajador::firstOrCreate(
            ['user_id' => 1]
        );
        
        Trabajador::firstOrCreate(
            ['user_id' => 2]
        );
    }
}
