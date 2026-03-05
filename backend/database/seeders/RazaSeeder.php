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
        // PERROS (animal_id: 1)
        Raza::create([
            'nombre' => 'Labrador Retriever',
            'animal_id' => 1,
            'visibilidad' => 'visible'
        ]);
        
        Raza::create([
            'nombre' => 'Bulldog',
            'animal_id' => 1,
            'visibilidad' => 'visible'
        ]);

        Raza::create([
            'nombre' => 'Golden Retriever',
            'animal_id' => 1,
            'visibilidad' => 'visible'
        ]);

        Raza::create([
            'nombre' => 'Pastor Alemán',
            'animal_id' => 1,
            'visibilidad' => 'visible'
        ]);

        Raza::create([
            'nombre' => 'Poodle',
            'animal_id' => 1,
            'visibilidad' => 'visible'
        ]);

        Raza::create([
            'nombre' => 'Beagle',
            'animal_id' => 1,
            'visibilidad' => 'visible'
        ]);

        Raza::create([
            'nombre' => 'Chihuahua',
            'animal_id' => 1,
            'visibilidad' => 'visible'
        ]);
        
        // GATOS (animal_id: 2)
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

        Raza::create([
            'nombre' => 'Maine Coon',
            'animal_id' => 2,
            'visibilidad' => 'visible'
        ]);

        Raza::create([
            'nombre' => 'British Shorthair',
            'animal_id' => 2,
            'visibilidad' => 'visible'
        ]);

        Raza::create([
            'nombre' => 'Ragdoll',
            'animal_id' => 2,
            'visibilidad' => 'visible'
        ]);

        // CONEJOS (animal_id: 6)
        Raza::create([
            'nombre' => 'Holland Lop',
            'animal_id' => 6,
            'visibilidad' => 'visible'
        ]);

        Raza::create([
            'nombre' => 'Mini Rex',
            'animal_id' => 6,
            'visibilidad' => 'visible'
        ]);

        // HURONES (animal_id: 9)
        Raza::create([
            'nombre' => 'Hurón Estándar',
            'animal_id' => 9,
            'visibilidad' => 'visible'
        ]);

        // AVES - Perico (animal_id: 10)
        Raza::create([
            'nombre' => 'Perico Australiano',
            'animal_id' => 10,
            'visibilidad' => 'visible'
        ]);

        // AVES - Loro (animal_id: 11)
        Raza::create([
            'nombre' => 'Loro Gris',
            'animal_id' => 11,
            'visibilidad' => 'visible'
        ]);

        // AVES - Canario (animal_id: 12)
        Raza::create([
            'nombre' => 'Canario Amarillo',
            'animal_id' => 12,
            'visibilidad' => 'visible'
        ]);

        // REPTILES - Iguana (animal_id: 3)
        Raza::create([
            'nombre' => 'Iguana Verde',
            'animal_id' => 3,
            'visibilidad' => 'visible'
        ]);

        // REPTILES - Tortuga (animal_id: 4)
        Raza::create([
            'nombre' => 'Tortuga Terrestre',
            'animal_id' => 4,
            'visibilidad' => 'visible'
        ]);

        // REPTILES - Camaleón (animal_id: 5)
        Raza::create([
            'nombre' => 'Camaleón Velado',
            'animal_id' => 5,
            'visibilidad' => 'visible'
        ]);

        // REPTILES - Serpiente (animal_id: 13)
        Raza::create([
            'nombre' => 'Serpiente Maíz',
            'animal_id' => 13,
            'visibilidad' => 'visible'
        ]);

        // PEQUEÑOS MAMÍFEROS - Hámster (animal_id: 7)
        Raza::create([
            'nombre' => 'Hámster Sirio',
            'animal_id' => 7,
            'visibilidad' => 'visible'
        ]);

        // PEQUEÑOS MAMÍFEROS - Cuy (animal_id: 8)
        Raza::create([
            'nombre' => 'Cuy Peruano',
            'animal_id' => 8,
            'visibilidad' => 'visible'
        ]);

        // PEQUEÑOS MAMÍFEROS - Erizo (animal_id: 14)
        Raza::create([
            'nombre' => 'Erizo Africano',
            'animal_id' => 14,
            'visibilidad' => 'visible'
        ]);

        // GRANJERO - Oveja (animal_id: 15)
        Raza::create([
            'nombre' => 'Oveja Suffolk',
            'animal_id' => 15,
            'visibilidad' => 'visible'
        ]);

        // GRANJERO - Vaca (animal_id: 16)
        Raza::create([
            'nombre' => 'Vaca Holstein',
            'animal_id' => 16,
            'visibilidad' => 'visible'
        ]);
    }
}
