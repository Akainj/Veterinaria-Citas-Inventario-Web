import { ref } from 'vue';
import { clienteService } from '@/services/ClienteService';
import { useToast } from './useToast';

export function useCliente() {
    const clientes = ref<any>([]);  
    const clientesList = ref<any>([]);

    const { showToast, ToastStatus, showToastFromCode } = useToast();
    const loading = ref<boolean>(false);
    const paginacion = ref<any>({
        current_page: 1,
        last_page: 1,
        per_page: 15,
        total: 0
    });

    const getFullClientes = async () => {
        try{
            const {data} = await clienteService.getFullClientes();
            clientesList.value = data.value?.data ?? [];
        }catch(e: any){
            showToast({
                status: ToastStatus.ERROR,
                customMessage: e.getMessage()
            });
        }
    };

    const getClientes = async (page: number = 1) => {
        try {
            loading.value = true;
            const { data } = await clienteService.getClientes(page);
            
            if(data.value?.status === 403){
                showToast({
                    status: ToastStatus.ERROR,
                    customMessage: 'No tienes permiso para ver los clientes'
                });
            }

            clientes.value = data.value?.data?.data ?? [];
            paginacion.value = data.value?.data?.paginacion ?? { current_page: 1, last_page: 1 };

            if(clientes.value.length === 0 && paginacion.value.current_page > 1) {
                await getClientes(paginacion.value.current_page - 1);
            }
            return true;
        } catch (e) {
            showToast({
                status: ToastStatus.ERROR,
                customMessage: 'Error cargando clientes'
            });
            return false;
        }
        finally {
            loading.value = false;
        }
    };

    const storeCliente = async (data:any, page: number = 1) => {
        let success = false;
        try {
            const { response } = await clienteService.store(data);
            showToastFromCode(response.value?.status ?? 500, 'cliente');
            if(response.value?.ok){
                success = await getClientes(page);
            }
        } catch (e) {
            showToast({
                status: ToastStatus.ERROR,
                customMessage: 'Error almacenando cliente'
            });
        } finally {
            return success;
        }
    }

    return {
        clientes,
        clientesList,
        loading,
        paginacion,
        getClientes,
        storeCliente,
        getFullClientes
    };
}