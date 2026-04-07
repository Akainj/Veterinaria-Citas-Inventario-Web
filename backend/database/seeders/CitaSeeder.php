<?php

namespace Database\Seeders;

use App\Models\Cita;
use App\Models\Mascota;
use App\Models\HorarioTrabajador;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class CitaSeeder extends Seeder
{
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        Cita::truncate();
        Schema::enableForeignKeyConstraints();

        $mascotasIds = Mascota::pluck('id')->toArray();
        $horariosIds = HorarioTrabajador::pluck('id')->toArray();

        if (empty($mascotasIds) || empty($horariosIds)) {
            $this->command->error('Error: Faltan Mascotas o Horarios de Trabajador.');
            return;
        }

        $estados = ['agendada', 'en_proceso', 'realizada', 'cancelada'];
        $tipos = ['medico', 'estetico', 'mixto'];

        Cita::create([
            'fecha' => now()->toDateString(),
            'mascota_id' => $mascotasIds[array_rand($mascotasIds)],
            'estado' => 'en_proceso',
            'tipo' => 'medico',
            'descripcion' => 'Urgencia: Revisión de herida',
            'horario_trabajador_id' => $horariosIds[array_rand($horariosIds)]
        ]);
        for ($i = 0; $i < 100; $i++) {
            $fechaCita = now()->addDays(rand(-30, 60));
            $fechaRegistro = $fechaCita->copy()->subDays(rand(1, 5));

            Cita::create([
                'fecha' => $fechaCita->toDateString(),
                'mascota_id' => $mascotasIds[array_rand($mascotasIds)],
                'estado' => $estados[array_rand($estados)],
                'tipo' => $tipos[array_rand($tipos)],
                'descripcion' => 'Consulta de rutina ' . ($i + 1),
                'horario_trabajador_id' => $horariosIds[array_rand($horariosIds)],
                'created_at' => $fechaRegistro,
                'updated_at' => $fechaRegistro
            ]);
        }
    }
}