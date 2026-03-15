<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
    /*
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);*/
        $this->call([
            RolSeeder::class,
            HorarioSeeder::class,
            ServiciosSeeder::class,
            ProductosSeeder::class,
            AnimalSeeder::class,
            RazaSeeder::class,
            UserSeeder::class,
            ClienteSeeder::class,
            MascotaSeeder::class,
            TrabajadorSeeder::class,
            HorarioTrabajadorSeeder::class,
            CitaSeeder::class,
            ConsultaSeeder::class,
        ]);
    }
}

