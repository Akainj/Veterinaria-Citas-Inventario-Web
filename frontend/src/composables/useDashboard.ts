import {ref} from 'vue';
import { dashboardService } from '@/services/DashboardService';
import { useToast } from './useToast';
import { Cita } from '@/Types/Cita';

export function useDashboard(){
    const citas = ref<Cita[]>([]);
    const loading = ref<boolean>(false);
    const {showToast, ToastStatus} = useToast();

    const obtenerCitas = async () => {
        try{
            loading.value = true;
            const {data, response} = await dashboardService.getProximasCitas();

            if(response.value?.ok && data.value){
                citas.value = data.value.data;
            }else{
                showToast({
                    status: ToastStatus.ERROR,
                    customMessage: 'Error cargando citas'
                });
            }
        }catch(e){
                showToast({
                    status: ToastStatus.ERROR,
                    customMessage: 'Error de conexion'
                })
        }finally{
            loading.value = false;
        }
    }

    return {
        citas,
        loading,
        obtenerCitas
    }
}