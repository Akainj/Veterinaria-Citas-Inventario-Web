import { mascotaService } from "@/services/MascotaService";
import { useToast } from './useToast';
import { useRaza } from './useRaza';
import { ref } from "vue";

export function useMascota() {
    const mascotas = ref<any>([]);
    const loading = ref<boolean>(false);
    const paginacion = ref<any>({
        current_page: 1,
        last_page: 1,
        per_page: 15,
        total: 0
    });

    const { showToast, ToastStatus, showToastFromCode } = useToast();
    const { razaList, animalList, getFullListRazas, getFullList } = useRaza();

    const filtrarRazas = (animalId: any) => {
        if (!animalId) return [];
        return razaList.value.filter((r: any) => Number(r.animal_id) === Number(animalId));
    };

    const obtenerMascotas = async (page: number = 1) => {
        try {
            loading.value = true;
            const { data } = await mascotaService.getMascotas(page);

            mascotas.value = data.value?.data?.data ?? [];
            paginacion.value = data.value?.data ?? { current_page: 1, last_page: 1, total: 0 };

            if(mascotas.value.length === 0 && paginacion.value.current_page > 1){
                await obtenerMascotas(paginacion.value.current_page - 1);
            }
        } catch (e) {
            showToast({
                status: ToastStatus.ERROR,
                customMessage: 'Error cargando las mascotas'
            });
        } finally {
            loading.value = false;
        }
    };

    const storeMascota = async (data: any, page: number = 1) => {
        try {
            const { response } = await mascotaService.store(data);
            showToastFromCode(response.value?.status ?? 500, 'mascota');
            if (response.value?.ok) await obtenerMascotas(page);
        } catch (e) {
            showToast({
                status: ToastStatus.ERROR,
                customMessage: 'Error creando mascota'
            });
        }
    };

    const editarMascota = async (id: number, data: any, page: number = 1) => {
        try {
            const { response } = await mascotaService.update(id, data);
            showToastFromCode(response.value?.status ?? 500, 'mascota');
            if (response.value?.ok) await obtenerMascotas(page);
        } catch (e) {
            showToast({
                status: ToastStatus.ERROR,
                customMessage: 'Error actualizando mascota'
            });
        }
    };

    const eliminarMascota = async (id: number, page: number = 1) => {
        try {
            const { response } = await mascotaService.delete(id);
            showToastFromCode(response.value?.status ?? 500, 'mascota');
            if (response.value?.ok) await obtenerMascotas(page);
        } catch (e) {
            showToast({
                status: ToastStatus.ERROR,
                customMessage: 'Error eliminando mascota'
            });
        }
    };

    const cambiarEstadoMascota = async (id: number, page: number = 1) => {
        try {
            const { response } = await mascotaService.cambiarEstado(id);
            if (response.value?.ok) {
                showToast({
                    status: ToastStatus.STATUS_CHANGED,
                    itemName: 'mascota'
                });
                await obtenerMascotas(page);
            } else {
                showToastFromCode(response.value?.status ?? 500, 'mascota');
            }
        } catch (e) {
            showToast({
                status: ToastStatus.ERROR,
                customMessage: 'Error cambiando estado'
            });
        }
    };

    return {
        mascotas,
        loading,
        filtrarRazas,
        razaList,
        animalList,
        paginacion,
        obtenerMascotas,
        storeMascota,
        editarMascota,
        eliminarMascota,
        cambiarEstadoMascota,
        getFullList,
        getFullListRazas
    };
}