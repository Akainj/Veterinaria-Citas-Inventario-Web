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
        Animales::create([
            'nombre'=>'Perro'
        ]);
        Animales::create([
            'nombre'=>'Gato'
        ]);
        Animales::create([
            'nombre'=>'Iguana'
        ]);
        Animales::create([
            'nombre'=>'Tortuga'
        ]);
        Animales::create([
            'nombre'=>'Camaleón'
        ]);
        Animales::create([
            'nombre'=>'Conejo'
        ]);
        Animales::create([
            'nombre'=>'Hámster'
        ]);
        Animales::create([
            'nombre'=>'Cuy'
        ]);
        Animales::create([
            'nombre'=>'Hurón'
        ]);
        Animales::create([
            'nombre'=>'Perico'
        ]);
        Animales::create([
            'nombre'=>'Loro'
        ]);
        Animales::create([
            'nombre'=>'Canario'
        ]);
        Animales::create([
            'nombre'=>'Serpiente'
        ]);
        Animales::create([
            'nombre'=>'Erizo'
        ]);
        Animales::create([
            'nombre'=>'Oveja'
        ]);
        Animales::create([
            'nombre'=>'Vaca'
        ]);
        Animales::create([
            'nombre'=>'Cerdo',
            'visibilidad'=>'invisible'
        ]);

    }
}
