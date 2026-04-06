<?php

namespace Database\Seeders;

use App\Models\Cliente;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ClienteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        /*
        Cliente::firstOrCreate([
            'municipio'=>'Ciudad de México',
            'colonia'=>'Centro',
            'calle'=>'Av. Reforma',
            'numero_exterior'=>'123',
            'user_id'=>3,
            'codigo_postal'=>'06000',
        ]);
        */
        Cliente::firstOrCreate([
            'municipio'=>'Ciudad de México',
            'colonia'=>'Centro',
            'calle'=>'Av. Reforma',
            'numero_exterior'=>'123',
            'user_id'=>4,
            'codigo_postal'=>'06000',
        ]);
    }
}
