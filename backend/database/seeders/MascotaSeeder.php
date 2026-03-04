<?php

namespace Database\Seeders;

use App\Models\Mascota;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MascotaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Mascota::create([
            'nombre'=>'Firulais',
            'sexo'=>'Macho',
            'descripcion'=>'Un perro muy amigable',
            'fecha_nacimiento'=>'2020-01-01',
            'cliente_id'=>1,
            'raza_id'=>1,
            'visibilidad'=>'visible'
        ]);

        Mascota::create([
            'nombre'=>'sapito de la suerte',
            'sexo'=>'Macho',
            'descripcion'=>'Un perro muy amigable',
            'fecha_nacimiento'=>'2020-01-01',
            'cliente_id'=>2,
            'raza_id'=>1,
            'visibilidad'=>'visible'
        ]);
    }
}
