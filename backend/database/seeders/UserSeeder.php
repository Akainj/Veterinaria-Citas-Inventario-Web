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
        User::create([
            'nombre'=>'astorga',
            'telefono'=>'1111111111',
            'email'=>'fandepxndx2012@yahoo.com',
            'password'=>Hash::make('123456789'),
            'rol_id'=>3,
            'estado'=>'registrado',
            'email_verified_at'=>now()
        ]);

        User::create([
            'nombre'=>'cesar',
            'telefono'=>'1111111112',
            'email'=>'emomoreno@hotmail.com',
            'password'=>Hash::make('123456789'),
            'rol_id'=>3,
            'estado'=>'registrado',
            'email_verified_at'=>now()
        ]);

        User::create([
            'nombre'=>'ernesto',
            'telefono'=>'1111111113',
            'email'=>'ernesto666tuntunsahur@hotmail.com',
            'password'=>Hash::make('123456789'),
            'rol_id'=>3,
            'estado'=>'registrado',
            'email_verified_at'=>now()
        ]);

        User::create([
            'nombre'=>'mario',
            'telefono'=>'1111111114',
            'email'=>'erizo@hotmail.com',
            'password'=>Hash::make('123456789'),
            'rol_id'=>3,
            'estado'=>'registrado',
            'email_verified_at'=>now()
        ]);

        User::create([
            'nombre'=>'alejandro',
            'telefono'=>'1111111115',
            'email'=>'alejandro@hotmail.com',
            'password'=>Hash::make('123456789'),
            'rol_id'=>3,
            'estado'=>'registrado',
            'email_verified_at'=>now()
        ]);
    }
}
