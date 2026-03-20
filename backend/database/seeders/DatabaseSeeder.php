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
            HorarioSeeder::class,
            HorariosSeeder::class,
            ServiciosSeeder::class,
            ProductosSeeder::class,
            AnimalSeeder::class,
            RazaSeeder::class,
            ClienteSeeder::class,
            TrabajadorSeeder::class,
            UserSeeder::class,
            UsuariosSeeder::class,
            MascotaSeeder::class,
            CitaSeeder::class,
            ConsultaSeeder::class,
            HorarioTrabajadorSeeder::class,
        ]);
    }
}
