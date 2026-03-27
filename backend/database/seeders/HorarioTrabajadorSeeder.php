<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\HorarioTrabajador;
use Illuminate\Support\Facades\DB;
class HorarioTrabajadorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $trabajadores = [1, 2];
        $horarios = range(1, 20);
        
        foreach ($trabajadores as $trabajadorId) {
            foreach ($horarios as $horarioId) {
                HorarioTrabajador::firstOrCreate(
                    [
                        'trabajador_id' => $trabajadorId, 
                        'horario_id' => $horarioId
                    ],
                    ['asignado' => 'asignado']
                );
            }
        }
    }
}
