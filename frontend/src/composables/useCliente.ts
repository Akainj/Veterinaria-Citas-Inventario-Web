import { ref } from 'vue';
import { clienteService } from '@/services/ClienteService';
import { useToast } from './useToast';

export function useCliente() {
    const clientesList = ref<any>([]);
    const { showToast, ToastStatus } = useToast();

    const getClientes = async () => {
        try {
            const { data } = await clienteService.getClientes();
            clientesList.value = data.value?.data ?? data.value ?? [];
        } catch (e) {
            showToast({
                status: ToastStatus.ERROR,
                customMessage: 'Error cargando clientes'
            });
        }
    };

    return {
        clientesList,
        getClientes
    };
}