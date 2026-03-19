import { razaService } from "@/services/RazaService";
import { useToast } from '../composables/useToast';
import { ref, onMounted } from "vue";
import { useAnimal } from "./useAnimal";


export function useRaza() {
    const razas = ref<any[]>([]);
    const loading = ref<boolean>(false);
    const razaList = ref<any[]>([]);
    const {
        animalList,
        getFullList
    } = useAnimal();

    onMounted(() => {
        getFullList();
        getFullListRazas();
    })

    const { showToast, ToastStatus, showToastFromCode } = useToast();

    const getFullListRazas = async () => {
        try {
            const { data } = await razaService.fullRazas();
            razaList.value = data.value?.data ?? [];
        } catch (e) {
            showToast({
                status: ToastStatus.ERROR,
                customMessage: 'Ocurrio un error cargando las razas'
            });
        }
    };

    const obtenerRazas = async (page: number = 1) => {
        try {
            loading.value = true;
            const { data } = await razaService.getRazas(page);
            razas.value = data.value?.data ?? [];
        } catch (e) {
            showToast({
                status: ToastStatus.ERROR,
                customMessage: 'Ocurrió un error cargando las razas'
            });
        } finally {
            loading.value = false;
        }
    }

    const guardarRaza = async (data: Record<string, any>) => {
        try {
            loading.value = true;
            const { response } = await razaService.store(data);
            showToastFromCode(response.value?.status ?? 500, 'raza');
            await obtenerRazas();
        } catch (e) {
            showToast({
                status: ToastStatus.ERROR,
                customMessage: 'Ocurrió un error creando raza'
            });
        } finally {
            loading.value = false;
        }
    }

    const editarRaza = async (id: number, data: Record<string, any>) => {
        try {
            loading.value = true;
            const { response } = await razaService.update(id, data);
            showToastFromCode(response.value?.status ?? 500, 'raza');
            if(response.value?.ok) {
                await obtenerRazas();
            }
        } catch (e) {
            showToast({
                status: ToastStatus.ERROR,
                customMessage: 'Ocurrió un error actualizando raza'
            });
        } finally {
            loading.value = false;
        }
    }

    const alternarVisibilidad = async (id: number) => {
        try {
            loading.value = true;
            const { response } = await razaService.cambiarEstado(id);
            if (response.value?.ok) {
                showToast({
                    status: ToastStatus.STATUS_CHANGED,
                    itemName: 'raza'
                });

                await obtenerRazas();
            } else {
                showToastFromCode(response.value?.status ?? 500, 'raza');
            }
        } catch (e) {
            showToast({
                status: ToastStatus.ERROR,
                customMessage: 'Ocurrió un error actualizando raza'
            });
        } finally {
            loading.value = false;
        }
    }

    const eliminarRaza = async (id: number) => {
        try {
            loading.value = true;
            const { response } = await razaService.delete(id);
            showToastFromCode(response.value?.status ?? 500, 'raza');
            await obtenerRazas();
        } catch (e) {
            showToast({
                status: ToastStatus.ERROR,
                customMessage: 'Ocurrió un error eliminando la raza'
            });
        } finally {
            loading.value = false;
        }
    }

    return {
        razas,
        loading,
        animalList,
        razaList,
        obtenerRazas,
        guardarRaza,
        editarRaza,
        alternarVisibilidad,
        eliminarRaza,
        getFullList,
        getFullListRazas
    }
}