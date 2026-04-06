import ApiResponse from "@/Types/ApiResponse";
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

export interface ReporteGeneralData {
  trabajadores: TrabajadorReporte[];
  general: GeneralReporte;
}

export type ReporteGeneralResponse = ApiResponse<ReporteGeneralData>;
