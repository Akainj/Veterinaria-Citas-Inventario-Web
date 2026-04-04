import { api } from "./api";
import apiResponse from "@/Types/ApiResponse";
import { Cita } from "@/Types/Cita";

export const dashboardService = {
    getProximasCitas: () => {
        return api<apiResponse<{ data: Cita[], paginacion: any }>>('/citas/dashboard').get().json();
    }
};