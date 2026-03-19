import Service from '@/services/CitaService';
export function useCita(){
    const ObtenerCita = (payload:any)=>{
        return  Service.CitaService.searchWtihoutHistory(payload);
    }
    return {ObtenerCita}
}