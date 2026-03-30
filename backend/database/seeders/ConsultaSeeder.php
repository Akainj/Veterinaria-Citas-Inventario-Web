<?php

namespace Database\Seeders;

use App\Models\Consulta;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ConsultaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Consulta::firstOrCreate(
            ['cita_id' => 1, 'pre_diagnostico' => 'Estado de salud general bueno'],
            [
                'descripcion_consulta'=>'Se realizó revisión general, vacunas al día',
                'indicaciones'=>'Continuar con alimentación balanceada, ejercicio diario',
                'total_servicios'=>0,
                'total_producto'=>0,
                'total'=>0
            ]
        );

        Consulta::firstOrCreate(
            ['cita_id' => 2, 'pre_diagnostico' => 'Herida superficial en miembro posterior'],
            [
                'descripcion_consulta'=>'Se limpió la herida y se aplicó desinfectante',
                'indicaciones'=>'Cambio de vendaje cada 24 horas, antibiótico vía oral por 5 días',
                'total_servicios'=>150,
                'total_producto'=>80,
                'total'=>230
            ]
        );

        Consulta::firstOrCreate(
            ['cita_id' => 3, 'pre_diagnostico' => 'Mejoría notable del paciente'],
            [
                'descripcion_consulta'=>'Seguimiento post-tratamiento, la herida está sanando correctamente',
                'indicaciones'=>'Continuar con los medicamentos, regresar en una semana',
                'total_servicios'=>100,
                'total_producto'=>50,
                'total'=>150
            ]
        );

        Consulta::firstOrCreate(
            ['cita_id' => 4, 'pre_diagnostico' => 'Sin anomalías detectadas'],
            [
                'descripcion_consulta'=>'Chequeo general preventivo',
                'indicaciones'=>'Vacunación aplicada, desparasitación cada 3 meses',
                'total_servicios'=>200,
                'total_producto'=>100,
                'total'=>300
            ]
        );

        Consulta::firstOrCreate(
            ['cita_id' => 5, 'pre_diagnostico' => 'Paciente sano'],
            [
                'descripcion_consulta'=>'Revisión de rutina, peso y temperatura normales',
                'indicaciones'=>'Mantener higiene, próxima cita en 6 meses',
                'total_servicios'=>150,
                'total_producto'=>0,
                'total'=>150
            ]
        );
    }
}
