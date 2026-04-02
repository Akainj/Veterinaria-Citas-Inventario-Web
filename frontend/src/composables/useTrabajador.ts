import { ref } from 'vue';
import { TrabajadorService } from '@/services/TrabajadorService';
import { useToast } from '@/composables/useToast';

export function useTrabajador() {
    const trabajadores = ref<any[]>([]);
    const { showToast, ToastStatus, showToastFromCode } = useToast();
    const loading = ref<boolean>(false);
    const paginacion = ref<any>({
        current_page: 1,
        last_page: 1,
        per_page: 15,
        total: 0
    });

    const obtenerTrabajadores = async (page: number = 1) => {
        try {
            loading.value = true;
            const { data } = await TrabajadorService.getTrabajadores(page);
            
            if(data.value?.status === 403){
                showToast({
                    status: ToastStatus.ERROR,
                    customMessage: 'No tienes permiso para ver los trabajadores'
                });
            }

            trabajadores.value = data.value?.data?.data ?? [];
            paginacion.value = data.value?.data?.paginacion ?? { current_page: 1, last_page: 1 };

            if(trabajadores.value.length === 0 && paginacion.value.current_page > 1) {
                await obtenerTrabajadores(paginacion.value.current_page - 1);
            }
            return true;
        } catch (error) {
            console.error(error);
            showToast({ status: ToastStatus.ERROR, customMessage: 'Error al cargar los trabajadores' });
            return false;
        }
        finally {
            loading.value = false;
        }
    }

    const crearTrabajador = async (dataFormulario: any) => {
        let success = false;
        try {
            const { response } = await TrabajadorService.store(dataFormulario);
            showToastFromCode(response.value?.status ?? 500, 'trabajador');
            if (response.value?.ok) 
                success = await obtenerTrabajadores();
        } catch (error) {
            console.error(error);
            showToast({ status: ToastStatus.ERROR, customMessage: 'Error al crear el trabajador' });
        } finally {            
            return success;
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
        paginacion,
        obtenerTrabajadores,
        actualizarTrabajador,
        sincronizarHorarios,
        crearTrabajador, 
        desactivarTrabajador,
        activarTrabajador
    }
}