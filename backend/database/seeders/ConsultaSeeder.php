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
        Consulta::create([
            'pre_diagnostico'=>'Estado de salud general bueno',
            'descripcion_consulta'=>'Se realizó revisión general, vacunas al día',
            'indicaciones'=>'Continuar con alimentación balanceada, ejercicio diario',
            'cita_id'=>1,
            'total_servicios'=>0,
            'total_producto'=>0,
            'total'=>0
        ]);

        Consulta::create([
            'pre_diagnostico'=>'Herida superficial en miembro posterior',
            'descripcion_consulta'=>'Se limpió la herida y se aplicó desinfectante',
            'indicaciones'=>'Cambio de vendaje cada 24 horas, antibiótico vía oral por 5 días',
            'cita_id'=>2,
            'total_servicios'=>150,
            'total_producto'=>80,
            'total'=>230
        ]);

        Consulta::create([
            'pre_diagnostico'=>'Mejoría notable del paciente',
            'descripcion_consulta'=>'Seguimiento post-tratamiento, la herida está sanando correctamente',
            'indicaciones'=>'Continuar con los medicamentos, regresar en una semana',
            'cita_id'=>3,
            'total_servicios'=>100,
            'total_producto'=>50,
            'total'=>150
        ]);

        Consulta::create([
            'pre_diagnostico'=>'Sin anomalías detectadas',
            'descripcion_consulta'=>'Chequeo general preventivo',
            'indicaciones'=>'Vacunación aplicada, desparasitación cada 3 meses',
            'cita_id'=>4,
            'total_servicios'=>200,
            'total_producto'=>100,
            'total'=>300
        ]);

        Consulta::create([
            'pre_diagnostico'=>'Paciente sano',
            'descripcion_consulta'=>'Revisión de rutina, peso y temperatura normales',
            'indicaciones'=>'Mantener higiene, próxima cita en 6 meses',
            'cita_id'=>5,
            'total_servicios'=>150,
            'total_producto'=>0,
            'total'=>150
        ]);
    }
}
