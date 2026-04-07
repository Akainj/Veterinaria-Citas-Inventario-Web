<?php

namespace Database\Seeders;

use App\Models\Mascota;
use App\Models\Cliente;
use App\Models\Raza;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class MascotaSeeder extends Seeder
{
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        Mascota::truncate();
        Schema::enableForeignKeyConstraints();

        $clientesIds = Cliente::pluck('id')->toArray();
        $razasIds = Raza::pluck('id')->toArray();

        if (empty($clientesIds) || empty($razasIds)) {
            return;
        }

        $nombres = [
            'Luna', 'Thor', 'Coco', 'Max', 'Bella', 'Toby', 'Simba', 'Milo', 'Lola', 'Rocky',
            'Kira', 'Pancho', 'Bimba', 'Bruno', 'Zeus', 'Maya', 'Nala', 'Lucas', 'Pipo', 'Daisy',
            'Rocco', 'Chispa', 'Blanquita', 'Blacky', 'Gala', 'Bethoven', 'Odin', 'Frida', 'Sasha', 'Paco',
            'Blue', 'Rex', 'Minnie', 'Goku', 'Kiara', 'Boby', 'Canela', 'Cookie', 'Dante', 'Duke',
            'Hulk', 'Jack', 'Kenai', 'Kyra', 'Layla', 'Lucky', 'Mia', 'Nemo', 'Otto', 'Pepe'
        ];

        $sexos = ['macho', 'hembra'];
        $descripciones = ['Mascota sana', 'Muy dócil', 'Energética', 'Tranquila', 'Veterana', 'Atleta', 'Cariñosa', 'Independiente'];

        for ($i = 0; $i < 150; $i++) {
            $fechaRegistro = now()->subDays(rand(0, 180))->subMinutes(rand(0, 1440));
            
            $nombreFinal = isset($nombres[$i]) ? $nombres[$i] : 'Mascota ' . ($i + 1);

            Mascota::create([
                'nombre' => $nombreFinal,
                'sexo' => $sexos[array_rand($sexos)],
                'peso' => rand(1, 40) + (rand(0, 99) / 100),
                'descripcion' => $descripciones[array_rand($descripciones)],
                'fecha_nacimiento' => now()->subYears(rand(1, 12))->subMonths(rand(0, 11))->toDateString(),
                'cliente_id' => $clientesIds[array_rand($clientesIds)],
                'raza_id' => $razasIds[array_rand($razasIds)],
                'visibilidad' => 'visible',
                'created_at' => $fechaRegistro,
                'updated_at' => $fechaRegistro
            ]);
        }
    }
}