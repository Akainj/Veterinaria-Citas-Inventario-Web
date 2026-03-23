import { ref } from 'vue';
import { TrabajadorService } from '@/services/TrabajadorService';
import { useToast } from '@/composables/useToast';

export function useTrabajador() {
    const trabajadores = ref<any[]>([]);
    const { showToast, ToastStatus, showToastFromCode } = useToast();

    const obtenerTrabajadores = async () => {
        try {
            const { data, response } = await TrabajadorService.getTrabajadores();
            
            if (response.value?.ok) {
                trabajadores.value = data.value?.data ?? data.value ?? [];
            } else {
                showToastFromCode(response.value?.status ?? 500, 'trabajadores');
            }
        } catch (error) {
            console.error(error);
            showToast({ status: ToastStatus.ERROR, customMessage: 'Error al cargar los trabajadores' });
        }
    }

    // AQUI ESTÁ LA FUNCIÓN QUE FALTABA
    const crearTrabajador = async (dataFormulario: any) => {
        try {
            const { response } = await TrabajadorService.store(dataFormulario);
            showToastFromCode(response.value?.status ?? 500, 'trabajador');
            if (response.value?.ok) await obtenerTrabajadores();
        } catch (error) {
            console.error(error);
            showToast({ status: ToastStatus.ERROR, customMessage: 'Error al crear el trabajador' });
        }
    }

    const actualizarTrabajador = async (id: number, dataFormulario: any) => {
        try {
            const { response } = await TrabajadorService.update(id, dataFormulario);
            showToastFromCode(response.value?.status ?? 500, 'trabajador');
            if (response.value?.ok) await obtenerTrabajadores();
        } catch (error) {
            console.error(error);
            showToast({ status: ToastStatus.ERROR, customMessage: 'Error al actualizar el trabajador' });
        }
    }

    const sincronizarHorarios = async (id: number, horariosIds: number[]) => {
        try {
            const { response } = await TrabajadorService.syncHorarios(id, horariosIds);
            showToastFromCode(response.value?.status ?? 500, 'horarios');
            if (response.value?.ok) await obtenerTrabajadores();
        } catch (error) {
            console.error(error);
            showToast({ status: ToastStatus.ERROR, customMessage: 'Error al sincronizar horarios' });
        }
    }

    const desactivarTrabajador = async (id: number) => {
        try {
            const { response } = await TrabajadorService.desactivar(id);
            showToastFromCode(response.value?.status ?? 500, 'trabajador');
            if (response.value?.ok) await obtenerTrabajadores();
        } catch (error) {
            console.error(error);
            showToast({ status: ToastStatus.ERROR, customMessage: 'Error al dar de baja al trabajador' });
        }
    }

    const activarTrabajador = async (id: number) => {
        try {
            const { response } = await TrabajadorService.activar(id);
            showToastFromCode(response.value?.status ?? 500, 'trabajador');
            if (response.value?.ok) await obtenerTrabajadores();
        } catch (error) {
            console.error(error);
            showToast({ status: ToastStatus.ERROR, customMessage: 'Error al activar al trabajador' });
        }
    }

    return {
        trabajadores,
        obtenerTrabajadores,
        actualizarTrabajador,
        sincronizarHorarios,
        crearTrabajador, // Ahora sí, ya existe y se exporta bien
        desactivarTrabajador,
        activarTrabajador
    }
}