import Service from '@/services/CitaService';
export function useCita(){
    const ObtenerCita = (payload:any)=>{
        return  Service.CitaService.searchWithoutHistory(payload);
    }
    const ObtenerPrefetchingCita = () =>{
        return Service.CitaService.prefetchingCita();
    }

    const getMascotasCitas = (id:number)=>{
        return Service.CitaService.getMascotasCitas(id);
    }

    const getClientesCitas = (payload:string)=>{
        console.log(payload);
        return Service.CitaService.getClientesCitas(payload);
    }
    return {ObtenerCita,ObtenerPrefetchingCita,getMascotasCitas,getClientesCitas}
}