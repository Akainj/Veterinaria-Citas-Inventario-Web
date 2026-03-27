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
        User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'nombre'=>'Admin',
                'telefono'=>'0000000000',
                'password'=>Hash::make('123456789'),
                'rol_id'=>3,
                'estado'=>'registrado',
                'email_verified_at'=>now()
            ]
        );

        User::firstOrCreate(
            ['email' => 'trabajador@example.com'],
            [
                'nombre'=>'Trabajador',
                'telefono'=>'0000000001',
                'password'=>Hash::make('123456789'),
                'rol_id'=>2,
                'estado'=>'registrado',
                'email_verified_at'=>now()
            ]
        );

        User::firstOrCreate(
            ['email' => 'cliente@example.com'],
            [
                'nombre'=>'Cliente',
                'telefono'=>'0000000002',
                'password'=>Hash::make('123456789'),
                'rol_id'=>1,
                'estado'=>'registrado',
                'email_verified_at'=>now()
            ]
        );

        User::firstOrCreate(
            ['email' => 'cliente2@example.com'],
            [
                'nombre'=>'Cliente2',
                'telefono'=>'0000000003',
                'password'=>Hash::make('123456789'),
                'rol_id'=>1,
                'estado'=>'registrado',
                'email_verified_at'=>now()
            ]
        );
        User::firstOrCreate(
            ['email' => 'fandepxndx2012@yahoo.com'],
            [
                'nombre'=>'astorga',
                'telefono'=>'1111111111',
                'password'=>Hash::make('123456789'),
                'rol_id'=>3,
                'estado'=>'registrado',
                'email_verified_at'=>now()
            ]
        );

        User::firstOrCreate(
            ['email' => 'emomoreno@hotmail.com'],
            [
                'nombre'=>'cesar',
                'telefono'=>'1111111112',
                'password'=>Hash::make('123456789'),
                'rol_id'=>3,
                'estado'=>'registrado',
                'email_verified_at'=>now()
            ]
        );

        User::firstOrCreate(
            ['email' => 'ernesto666tuntunsahur@hotmail.com'],
            [
                'nombre'=>'ernesto',
                'telefono'=>'1111111113',
                'password'=>Hash::make('123456789'),
                'rol_id'=>3,
                'estado'=>'registrado',
                'email_verified_at'=>now()
            ]
        );

        User::firstOrCreate(
            ['email' => 'erizo@hotmail.com'],
            [
                'nombre'=>'mario',
                'telefono'=>'1111111114',
                'password'=>Hash::make('123456789'),
                'rol_id'=>3,
                'estado'=>'registrado',
                'email_verified_at'=>now()
            ]
        );

        User::firstOrCreate(
            ['email' => 'alejandro@hotmail.com'],
            [
                'nombre'=>'alejandro',
                'telefono'=>'1111111115',
                'password'=>Hash::make('123456789'),
                'rol_id'=>3,
                'estado'=>'registrado',
                'email_verified_at'=>now()
            ]
        );
    }
}
