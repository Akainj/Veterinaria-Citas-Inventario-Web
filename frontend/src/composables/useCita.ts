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
    const getDisponibilidadHora = (id:number,fecha:string)=>{
        return Service.CitaService.getDisponibilidadHora(id,fecha)
    }

    const citastore = (payload:any)=>{
        return Service.CitaService.citastore(payload)
    }
    
    const changestatus = (id:number,payload:string)=>{
        return Service.CitaService.changestatus(id,payload);
    }

    const prefetchingEditCita = (id:number)=>{
        return Service.CitaService.prefetchingEditCita(id);
    }

    const updateCita = (id:number,payload:any)=>{
        return Service.CitaService.updateCita(id,payload);
    }
    return {ObtenerCita,ObtenerPrefetchingCita,getMascotasCitas,getClientesCitas, getDisponibilidadHora, citastore, changestatus, prefetchingEditCita, updateCita}
}