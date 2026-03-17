import { animalService } from "@/services/animalService";
import { useToast } from '../composables/useToast';
import { ref } from "vue";

export function useAnimal() {
    const animales = ref<any>([]);
    const loading = ref<boolean>(false);
    const { showToast, ToastStatus, showToastFromCode } = useToast();


    const obtenerAnimales = async (page: number = 1) => {
        try {
            loading.value = true;
            const { data } = await animalService.getAnimales(page);
            animales.value = data.value?.data ?? [];
        } catch (e) {
            showToast({
                status: ToastStatus.ERROR,
                customMessage: 'Error cargando los animales'
            });
        } finally {
            loading.value = false;
        }
    }

    const eliminarAnimal = async (id: number) => {
        try {
            const { response } = await animalService.delete(id);
            showToastFromCode(response.value?.status ?? 500, 'animal');

            if (response.value?.ok) {
                await obtenerAnimales();
            }
        } catch (e) {
            showToast({
                status: ToastStatus.ERROR,
                customMessage: 'Error cargando los animales'
            });
        }
    }

    const cambiarEstadoAnimal = async (id: number) => {
        try {
            const { response } = await animalService.cambiarEstado(id);
            if (response.value?.ok) {
                showToast({
                    status: ToastStatus.STATUS_CHANGED,
                    itemName: 'animal'
                });

                await obtenerAnimales();
            }else{
                showToastFromCode(response.value?.status ?? 500, 'animal');
            }


        } catch (e) {
            showToast({
                status: ToastStatus.ERROR,
                customMessage: 'Error cambiando estado'
            });
        }
    }

    const storeAnimal = async (data: any) => {
        try {
            const { response } = await animalService.store(data);
            showToastFromCode(response.value?.status ?? 500, 'animal');

            if (response.value?.ok) {
                await obtenerAnimales();
            }
        } catch (e) {
            showToast({
                status: ToastStatus.ERROR,
                customMessage: 'Error creando animal'
            });
        }
    }

    const editarAnimal = async (id: number, data: any) => {
        try {
            const { response } = await animalService.update(id, data);

            showToastFromCode(response.value?.status ?? 500, 'animal');

            if (response.value?.ok) {
                await obtenerAnimales();
            }
        } catch (e) {
            showToast({
                status: ToastStatus.ERROR,
                customMessage: 'Error actualizando animal'
            });
        }
    }

    return {
        animales,
        loading,
        obtenerAnimales,
        eliminarAnimal,
        cambiarEstadoAnimal,
        storeAnimal,
        editarAnimal
    }
}
