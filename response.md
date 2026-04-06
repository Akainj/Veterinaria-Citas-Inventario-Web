# Respuesta JSON para el frontend

**estructura**:
```json
{
    "data": {
        "general": {
            "total_citas": 44,
            "citas_agendadas": 5,
            "citas_realizadas": 7,
            "citas_canceladas": 5,
            "citas_proceso": 27,
            "mascotas_atendidas": 9,
            "trabajadores_activos": 18,
            "total_consultas": 15,
            "nuevas_mascotas": 25,
            "nuevos_clientes": 4
        },
        "trabajadores": [
            {
                "nombre_trabajador": "María García",
                "cantidad_citas": 8,
                "completadas": 2
            }
            // ...
        ]
    },
    "message": "Reporte obtenido correctamente",
    "error": null
}
```

**interfaces** 
export interface TrabajadorReporte {
  nombre_trabajador: string;
  cantidad_citas: number;
  completadas: number;
}

export interface GeneralReporte {
  total_citas: number;
  citas_agendadas: number;
  citas_realizadas: number;
  citas_canceladas: number;
  citas_proceso: number;
  mascotas_atendidas: number;
  trabajadores_activos: number;
  total_consultas: number;
  nuevas_mascotas: number;
  nuevos_clientes: number;
}

export interface ReporteGeneralResponse {
  data: {
    general: GeneralReporte;
    trabajadores: TrabajadorReporte[];
  };
  message: string;
  error: string | null;
}

**fechas de prueba que si dan datos**
{
  "fecha_inicio": "2026-01-01",
  "fecha_fin": "2026-01-10"
}

