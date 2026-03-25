<?php

namespace Database\Seeders;

use App\Models\Cita;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CitaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Cita::firstOrCreate([
            'fecha'=>'2026-02-20',
            'mascota_id'=>1,
            'estado'=>'agendada',
            'tipo'=>'medico',
            'descripcion'=>'Primera consulta de control anual',
            'horario_trabajador_id'=>1
        ]);

        Cita::firstOrCreate([
            'fecha'=>'2026-02-21',
            'mascota_id'=>2,
            'estado'=>'en_proceso',
            'tipo'=>'medico',
            'descripcion'=>'El perro presenta herida en la pata',
            'horario_trabajador_id'=>5
        ]);

        Cita::firstOrCreate([
            'fecha'=>'2026-02-22',
            'mascota_id'=>1,
            'estado'=>'realizada',
            'tipo'=>'medico',
            'descripcion'=>'Seguimiento de tratamiento',
            'horario_trabajador_id'=>10
        ]);

        Cita::firstOrCreate([
            'fecha'=>'2026-02-23',
            'mascota_id'=>2,
            'estado'=>'cancelada',
            'tipo'=>'medico',
            'descripcion'=>'Chequeo general',
            'horario_trabajador_id'=>15
        ]);

        Cita::firstOrCreate([
            'fecha'=>'2026-02-24',
            'mascota_id'=>1,
            'estado'=>'agendada',
            'tipo'=>'medico',
            'descripcion'=>'Vacunación',
            'horario_trabajador_id'=>20
        ]);
    }
}
