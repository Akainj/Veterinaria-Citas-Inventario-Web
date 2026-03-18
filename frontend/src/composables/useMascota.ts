import { mascotaService } from "@/services/MascotaService";
import { useToast } from './useToast';
import { useRaza } from './useRaza';
import { ref, onMounted } from "vue";

export function useMascota() {
    const mascotas = ref<any>([]);
    const loading = ref<boolean>(false);
    const { showToast, ToastStatus, showToastFromCode } = useToast();
    const { razaList, animalList, getFullListRazas, getFullList } = useRaza();

    const filtrarRazas = (animalId: any) => {
        if (!animalId) return [];

        return razaList.value.filter(
            (r: any) => Number(r.animal_id) === Number(animalId)
        );
    };

    onMounted(async () => {
        await getFullList();
        await getFullListRazas();
    });

    const obtenerMascotas = async (page: number = 1) => {
        try {
            loading.value = true;
            const { data } = await mascotaService.getMascotas(page);
            mascotas.value = data.value?.data ?? [];
        } catch (e) {
            showToast({
                status: ToastStatus.ERROR,
                customMessage: 'Error cargando las mascotas'
            });
        } finally {
            loading.value = false;
        }
    }

    const obtenerMascotasVisibles = async () => {
        try {
            loading.value = true;
            const { data } = await mascotaService.getMascotasVisibles();
            mascotas.value = data.value?.data ?? [];
        } catch (e) {
            showToast({
                status: ToastStatus.ERROR,
                customMessage: 'Error cargando mascotas visibles'
            });
        } finally {
            loading.value = false;
        }
    }

    const storeMascota = async (data: any) => {
        try {
            const { response } = await mascotaService.store(data);
            showToastFromCode(response.value?.status ?? 500, 'mascota');
            if (response.value?.ok) {
                await obtenerMascotas();
            }
        } catch (e) {
            showToast({
                status: ToastStatus.ERROR,
                customMessage: 'Error creando mascota'
            });
        }
    }

    const editarMascota = async (id: number, data: any) => {
        try {
            const { response } = await mascotaService.update(id, data);
            showToastFromCode(response.value?.status ?? 500, 'mascota');
            if (response.value?.ok) {
                await obtenerMascotas();
            }
        } catch (e) {
            showToast({
                status: ToastStatus.ERROR,
                customMessage: 'Error actualizando mascota'
            });
        }
    }

    const cambiarEstadoMascota = async (id: number) => {
        try {
            const { response } = await mascotaService.cambiarEstado(id);
            if (response.value?.ok) {
                showToast({
                    status: ToastStatus.STATUS_CHANGED,
                    itemName: 'mascota'
                });
                await obtenerMascotas();
            } else {
                showToastFromCode(response.value?.status ?? 500, 'mascota');
            }
        } catch (e) {
            showToast({
                status: ToastStatus.ERROR,
                customMessage: 'Error cambiando estado'
            });
        }
    }

    const eliminarMascota = async (id: number) => {
        try {
            const { response } = await mascotaService.delete(id);
            showToastFromCode(response.value?.status ?? 500, 'mascota');
            if (response.value?.ok) {
                await obtenerMascotas();
            }
        } catch (e) {
            showToast({
                status: ToastStatus.ERROR,
                customMessage: 'Error eliminando mascota'
            });
        }
    }

    return {
        mascotas,
        razaList,
        animalList,
        filtrarRazas,
        loading,
        obtenerMascotas,
        obtenerMascotasVisibles,
        storeMascota,
        editarMascota,
        cambiarEstadoMascota,
        eliminarMascota,
        getFullList,
        getFullListRazas
    }
}
