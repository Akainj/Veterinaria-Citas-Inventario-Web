<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        User::truncate();
        Schema::enableForeignKeyConstraints();

        $admins = [
            ['email' => 'admin@example.com', 'nombre' => 'Admin General'],
            ['email' => 'fandepxndx2012@yahoo.com', 'nombre' => 'Astorga'],
            ['email' => 'emomoreno@hotmail.com', 'nombre' => 'Cesar'],
            ['email' => 'ernesto666tuntunsahur@hotmail.com', 'nombre' => 'Ernesto'],
            ['email' => 'erizo@hotmail.com', 'nombre' => 'Mario'],
            ['email' => 'alejandro@hotmail.com', 'nombre' => 'Alejandro'],
        ];

        foreach ($admins as $admin) {
            User::create([
                'email' => $admin['email'],
                'nombre' => $admin['nombre'],
                'telefono' => '111111' . rand(1000, 9999),
                'password' => Hash::make('123456789'),
                'rol_id' => 3, // Admin
                'estado' => 'registrado',
                'email_verified_at' => now()
            ]);
        }

        $staffNames = [
            'Juan Pérez', 'Dra. Elena Méndez', 'Dr. Carlos Ruiz', 
            'Dra. Sofía Luna', 'Luis Alberto Gómez', 'Dra. Martha Soto'
        ];

        foreach ($staffNames as $index => $name) {
            User::create([
                'email' => 'trabajador' . ($index + 1) . '@nairobi.com',
                'nombre' => $name,
                'telefono' => '552222000' . $index,
                'password' => Hash::make('123456789'),
                'rol_id' => 2, // Trabajador
                'estado' => 'registrado',
                'email_verified_at' => now()
            ]);
        }

        $clientNames = [
            'Ana García', 'José Martínez', 'Luisa Rodríguez', 'Miguel Hernández', 'Carmen López',
            'Pedro Sánchez', 'Laura Torres', 'David Ramírez', 'Sofia Morales', 'Alejandro Díaz',
            'Isabel Vargas', 'Roberto Castro', 'Elena Ortiz', 'Francisco Mendoza', 'Patricia Ruiz',
            'Javier Silva', 'Mónica Reyes', 'Alberto Navarro', 'Verónica Gómez', 'Ricardo Flores',
            'Gabriela Cruz', 'Sergio Ramos', 'Natalia Iglesias', 'Óscar Delgado', 'Andrea Romero',
            'Daniel Serrano', 'Paula Blanco', 'Enrique Molina', 'Teresa Campos', 'Hugo Guerrero',
            'Lidia Acosta', 'Raúl Domínguez', 'Beatriz Lozano', 'Víctor Peña', 'Clara Rubio',
            'Manuel Gil', 'Rosa Vidal', 'Ignacio Caro', 'Pilar Roldán', 'Adrián Soler',
            'María José Luna', 'Fernando Nieves', 'Celia Paredes', 'Iker Bravo', 'Noelia Montero',
            'Salvador Duque', 'Eva Palacios', 'Marcela Redondo', 'Tomás Velasco', 'Lorena Zamorano'
        ];

        foreach ($clientNames as $index => $name) {
            User::create([
                'email' => 'cliente' . $index . '@gmail.com',
                'nombre' => $name,
                'telefono' => '55' . rand(10000000, 99999999),
                'password' => Hash::make('123456789'),
                'rol_id' => 1,
                'estado' => 'registrado',
                'email_verified_at' => now(),
                'created_at' => now()->subDays(rand(0, 180))
            ]);
        }
    }
}