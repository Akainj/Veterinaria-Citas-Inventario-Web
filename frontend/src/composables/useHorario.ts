import { ref } from 'vue';
import { HorarioService } from '@/services/horarioService';
import { useToast } from '@/composables/useToast';

export function useHorario() {
    const horarios = ref<any[]>([]);
    const { showToast, ToastStatus } = useToast();

    const obtenerHorarios = async () => {
        try {
            const { data, response } = await HorarioService.getHorarios();
            if (response.value?.ok) {
                horarios.value = data.value?.data ?? data.value ?? [];
            }
        } catch (error) {
            console.error(error);
            showToast({ status: ToastStatus.ERROR, customMessage: 'Error al cargar horarios' });
        }
    }

    return { horarios, obtenerHorarios };
}