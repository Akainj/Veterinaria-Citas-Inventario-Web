<?php

namespace Database\Seeders;

use App\Models\Animales;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AnimalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Animales::firstOrCreate(
            ['nombre' => 'Perro'],
            ['visibilidad' => 'visible']
        );
        Animales::firstOrCreate(
            ['nombre' => 'Gato'],
            ['visibilidad' => 'visible']
        );
        Animales::firstOrCreate(
            ['nombre' => 'Iguana'],
            ['visibilidad' => 'visible']
        );
        Animales::firstOrCreate(
            ['nombre' => 'Tortuga'],
            ['visibilidad' => 'visible']
        );
        Animales::firstOrCreate(
            ['nombre' => 'Camaleón'],
            ['visibilidad' => 'visible']
        );
        Animales::firstOrCreate(
            ['nombre' => 'Conejo'],
            ['visibilidad' => 'visible']
        );
        Animales::firstOrCreate(
            ['nombre' => 'Hámster'],
            ['visibilidad' => 'visible']
        );
        Animales::firstOrCreate(
            ['nombre' => 'Cuy'],
            ['visibilidad' => 'visible']
        );
        Animales::firstOrCreate(
            ['nombre' => 'Hurón'],
            ['visibilidad' => 'visible']
        );
        Animales::firstOrCreate(
            ['nombre' => 'Perico'],
            ['visibilidad' => 'visible']
        );
        Animales::firstOrCreate(
            ['nombre' => 'Loro'],
            ['visibilidad' => 'visible']
        );
        Animales::firstOrCreate(
            ['nombre' => 'Canario'],
            ['visibilidad' => 'visible']
        );
        Animales::firstOrCreate(
            ['nombre' => 'Serpiente'],
            ['visibilidad' => 'visible']
        );
        Animales::firstOrCreate(
            ['nombre' => 'Erizo'],
            ['visibilidad' => 'visible']
        );
        Animales::firstOrCreate(
            ['nombre' => 'Oveja'],
            ['visibilidad' => 'visible']
        );
        Animales::firstOrCreate(
            ['nombre' => 'Vaca'],
            ['visibilidad' => 'visible']
        );
        Animales::firstOrCreate(
            ['nombre' => 'Cerdo'],
            ['visibilidad' => 'invisible']
        );

    }
}
