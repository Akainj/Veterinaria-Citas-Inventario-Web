import { ref } from 'vue';
import { TrabajadorService } from '@/services/TrabajadorService';
import { useToast } from '@/composables/useToast';

export function useTrabajador() {
    const trabajadores = ref<any[]>([]);
    const paginacion = ref({
        current_page: 1,
        last_page: 1,
        per_page: 15,
        total: 0,
    });

    const { showToast, ToastStatus, showToastFromCode } = useToast();

    const obtenerTrabajadores = async (page: number = 1): Promise<boolean> => {
        try {
            const { data, response } = await TrabajadorService.getTrabajadores(page);
            if (response.value?.ok) {
                trabajadores.value  = data.value?.data?.data   ?? [];
                paginacion.value    = data.value?.data?.paginacion ?? paginacion.value;
                return true;
            }
            showToastFromCode(response.value?.status ?? 500, 'trabajadores');
            return false;
        } catch (error) {
            console.error(error);
            showToast({ status: ToastStatus.ERROR, customMessage: 'Error al cargar los trabajadores' });
            return false;
        }
    };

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
    };

    const actualizarTrabajador = async (id: number, dataFormulario: any) => {
        try {
            const { response } = await TrabajadorService.update(id, dataFormulario);
            showToastFromCode(response.value?.status ?? 500, 'trabajador');
            if (response.value?.ok) await obtenerTrabajadores();
        } catch (error) {
            console.error(error);
            showToast({ status: ToastStatus.ERROR, customMessage: 'Error al actualizar el trabajador' });
        }
    };

    // ── NUEVO: sincronizar horarios de un trabajador ──────────────────────────
    const sincronizarHorarios = async (id: number, horariosIds: number[]) => {
        let success = false;
        try {
            const { response } = await TrabajadorService.syncHorarios(id, horariosIds);
            showToastFromCode(response.value?.status ?? 500, 'horarios');
            if (response.value?.ok) success = await obtenerTrabajadores(); // refresca la lista
        } catch (error) {
            console.error(error);
            showToast({ status: ToastStatus.ERROR, customMessage: 'Error al sincronizar horarios' });
        } finally {
            return success;
        }
    };

    const desactivarTrabajador = async (id: number) => {
        try {
            const { response } = await TrabajadorService.desactivar(id);
            showToastFromCode(response.value?.status ?? 500, 'trabajador');
            if (response.value?.ok) await obtenerTrabajadores();
        } catch (error) {
            console.error(error);
            showToast({ status: ToastStatus.ERROR, customMessage: 'Error al desactivar el trabajador' });
        }
    };

    const activarTrabajador = async (id: number) => {
        try {
            const { response } = await TrabajadorService.activar(id);
            showToastFromCode(response.value?.status ?? 500, 'trabajador');
            if (response.value?.ok) await obtenerTrabajadores();
        } catch (error) {
            console.error(error);
            showToast({ status: ToastStatus.ERROR, customMessage: 'Error al activar el trabajador' });
        }
    };

    

    return {
        trabajadores,
        paginacion,
        obtenerTrabajadores,
        crearTrabajador,
        actualizarTrabajador,
        sincronizarHorarios,   // ← exportar el nuevo
        desactivarTrabajador,
        activarTrabajador,
    };
}