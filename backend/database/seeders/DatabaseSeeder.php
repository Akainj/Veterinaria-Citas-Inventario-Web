<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            
            RolSeeder::class,
            AdminSeeder::class,
            UserSeeder::class,
            UsuariosSeeder::class,
            
            
            HorarioSeeder::class,
            //HorariosSeeder::class,
            
            ProductosSeeder::class,
            ServiciosSeeder::class,
            ProductosSeeder::class,
            AnimalSeeder::class,
            
            
            TrabajadorSeeder::class,
            ClienteSeeder::class,
            
            
            RazaSeeder::class,
            MascotaSeeder::class,
            
            
            HorarioTrabajadorSeeder::class,
            
            
          //  CitaSeeder::class,
           // ConsultaSeeder::class,
        ]);
    }
}

