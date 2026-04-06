import { api } from "./api";
import type { ReporteGeneralResponse } from "@/interfaces/ReporteGeneral";
type ReporteFiltros = {
  fecha_inicio: string;
  fecha_fin: string;
  [key: string]: any;
}
export const ReporteService = {
  getReporteGeneral(filtros: ReporteFiltros){
    return api<ReporteGeneralResponse>('v1/reporte/get-reporte')
    .post(filtros)
    .json();
  }
}
