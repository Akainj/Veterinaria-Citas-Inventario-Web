import {ref, computed} from 'vue';
import { dashboardService } from '@/services/DashboardService';
import { useToast } from './useToast';
import { Cita } from '@/Types/Cita';

export function useDashboard(){
    const citas = ref<Cita[]>([]);
    const cantidadCitas = ref<number>(0);
    const loading = ref<boolean>(false);
    const {showToast, ToastStatus} = useToast();

    const obtenerCitas = async () => {
        try{
            loading.value = true;
            const {data, response} = await dashboardService.getProximasCitas({
                estado: 'agendada'
            });

            if(response.value?.ok && data.value){
                citas.value = data.value.data.data  ?? [];
                cantidadCitas.value = data.value.data.total ?? 0;
                console.log("citas?: ", citas.value);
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
        cantidadCitas,
        obtenerCitas
    }
}