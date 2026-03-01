<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Raza;
class RazaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Raza::create([
            'nombre' => 'Labrador Retriever',
            'animal_id' => 1,
            'visibilidad' => 'visible'
        ]);
        
        Raza::create([
            'nombre' => 'bulldog',
            'animal_id' => 1,
            'visibilidad' => 'visible'
        ]);

        Raza::create([
            'nombre' => 'Persa',
            'animal_id' => 2,
            'visibilidad' => 'visible'
        ]);

        Raza::create([
            'nombre' => 'Siamés',
            'animal_id' => 2,
            'visibilidad' => 'visible'
        ]);
        
    }
}
