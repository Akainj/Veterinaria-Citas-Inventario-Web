<?php

namespace Database\Seeders;

use App\Models\Servicios;
use Illuminate\Database\Seeder;

class ServiciosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $servicios = [
            ['nombre' => 'Consulta General', 'descripcion' => 'Revisión rutinaria del animal, chequeo vitales y diagnóstico básico.', 'visibilidad' => 1],
            ['nombre' => 'Vacunación', 'descripcion' => 'Aplicación de vacunas según calendario.', 'visibilidad' => 1],
            ['nombre' => 'Desparasitación', 'descripcion' => 'Eliminación de parásitos internos y externos.', 'visibilidad' => 1],
            ['nombre' => 'Esterilización', 'descripcion' => 'Cirugía de castración o esterilización.', 'visibilidad' => 1],
            ['nombre' => 'Análisis de Sangre', 'descripcion' => 'Estudios hematológicos y bioquímicos.', 'visibilidad' => 1],
            ['nombre' => 'Radiografía', 'descripcion' => 'Estudio radiológico para diagnóstico.', 'visibilidad' => 1],
            ['nombre' => 'Ecografía', 'descripcion' => 'Ultrasonido para órganos internos.', 'visibilidad' => 1],
            ['nombre' => 'Cirugía Menor', 'descripcion' => 'Procedimientos quirúrgicos ambulatorios.', 'visibilidad' => 1],
            ['nombre' => 'Baño y Grooming', 'descripcion' => 'Limpieza profesional y estética.', 'visibilidad' => 1],
            ['nombre' => 'Corte de Uñas', 'descripcion' => 'Poda de uñas del animal.', 'visibilidad' => 1],
            ['nombre' => 'Limpieza Dental', 'descripcion' => 'Profilaxis dental y raspado.', 'visibilidad' => 1],
            ['nombre' => 'Control Pulgas/Garrapatas', 'descripcion' => 'Tratamiento antiparasitario externo.', 'visibilidad' => 1],
            ['nombre' => 'Terapia Física', 'descripcion' => 'Rehabilitación y fisioterapia.', 'visibilidad' => 1],
            ['nombre' => 'Consulta Nutricional', 'descripcion' => 'Asesoría dietética personalizada.', 'visibilidad' => 1],
            ['nombre' => 'Atención de Urgencias', 'descripcion' => 'Servicio 24/7 para emergencias.', 'visibilidad' => 1],
        ];

        foreach ($servicios as $data) {
            Servicios::updateOrCreate(
                ['nombre' => $data['nombre']],
                $data
            );
        }
    }
}

