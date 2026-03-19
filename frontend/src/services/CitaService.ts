import {fetchWithVerifying} from './api2';
const CitaService = {
    searchWtihoutHistory(payload:any){
        return fetchWithVerifying('cita/search?page=1').post(payload).json();
    }

}
export default {CitaService}
