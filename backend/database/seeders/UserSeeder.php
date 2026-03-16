<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'nombre'=>'Admin',
            'telefono'=>'0000000000',
            'email'=>'admin@example.com',
            'password'=>Hash::make('123456789'),
            'rol_id'=>3,
            'estado'=>'registrado',
            'email_verified_at'=>now()
        ]);

        User::create([
            'nombre'=>'Trabajador',
            'telefono'=>'0000000001',
            'email'=>'trabajador@example.com',
            'password'=>Hash::make('123456789'),
            'rol_id'=>2,
            'estado'=>'registrado',
            'email_verified_at'=>now()
        ]);

        User::create([
            'nombre'=>'Cliente',
            'telefono'=>'0000000002',
            'email'=>'cliente@example.com',
            'password'=>Hash::make('123456789'),
            'rol_id'=>1,
            'estado'=>'registrado',
            'email_verified_at'=>now()
        ]);

        User::create([
            'nombre'=>'Cliente2',
            'telefono'=>'0000000003',
            'email'=>'cliente2@example.com',
            'password'=>Hash::make('123456789'),
            'rol_id'=>1,
            'estado'=>'registrado',
            'email_verified_at'=>now()
        ]);
    }
}
