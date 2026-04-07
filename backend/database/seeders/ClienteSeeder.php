<?php

namespace Database\Seeders;

use App\Models\Cliente;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class ClienteSeeder extends Seeder
{
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        Cliente::truncate();
        Schema::enableForeignKeyConstraints();

        $municipios = ['Ciudad de México', 'Guadalajara', 'Monterrey', 'Puebla', 'Tijuana', 'León', 'Juárez', 'Torreón', 'Toluca', 'Querétaro'];
        $colonias = ['Centro', 'Roma', 'Condesa', 'Polanco', 'Narvarte', 'Coyoacán', 'Iztapalapa', 'Gustavo A. Madero', 'Benito Juárez', 'Miguel Hidalgo'];

        $fechaEspecial = now()->subDays(rand(100, 180));
        Cliente::create([
            'municipio' => 'Ciudad de México',
            'colonia' => 'Centro',
            'calle' => 'Av. Reforma',
            'numero_exterior' => '123',
            'user_id' => 4,
            'codigo_postal' => '06000',
            'created_at' => $fechaEspecial,
            'updated_at' => $fechaEspecial
        ]);

        for ($i = 0; $i < 50; $i++) {
            $userId = 10 + $i;
            $fechaRegistro = now()->subDays(rand(0, 180))->subMinutes(rand(0, 1440));

            Cliente::create([
                'user_id' => $userId,
                'municipio' => $municipios[array_rand($municipios)],
                'colonia' => $colonias[array_rand($colonias)],
                'calle' => 'Calle Ficticia ' . rand(1, 500),
                'numero_exterior' => rand(100, 999),
                'codigo_postal' => sprintf('%05d', rand(10000, 99999)),
                'created_at' => $fechaRegistro,
                'updated_at' => $fechaRegistro
            ]);
        }
    }
}