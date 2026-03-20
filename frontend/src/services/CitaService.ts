import {fetchWithVerifying} from './api2';
const CitaService = {
    searchWithoutHistory(payload:any){
        return fetchWithVerifying('cita/search?page=1').post(payload).json();
    },
    prefetchingCita(){
        return fetchWithVerifying('cita/prefetching-cita').get().json();
    },
    getMascotasCitas(id:number){
        return fetchWithVerifying('cita/mascotas/' + id).get().json();
    },
    getClientesCitas(payload:any){
        return fetchWithVerifying('cita/clientes').post({nombre:payload}).json();
    }
}
export default {CitaService}
