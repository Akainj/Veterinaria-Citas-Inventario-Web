import { mascotaService } from "@/services/MascotaService";
import { useToast } from './useToast';
import { useRaza } from './useRaza';
import { ref, watch } from "vue";
import { useCliente } from "./useCliente";

export function useMascota() {
    const clienteFiltroActivo = ref<number | undefined>(undefined);
    const mascotas = ref<any[]>([]);
    const loading = ref<boolean>(false);

    const paginacion = ref({
        current_page: 1,
        last_page: 1,
        per_page: 15,
        total: 0
    });

    const filtros = ref<any>({});

    const { showToast, ToastStatus, showToastFromCode } = useToast();
    const { razaList, animalList, getFullListRazas, getFullList } = useRaza();
    const { clientesList, getFullClientes } = useCliente();

    const filtrarRazas = (animalId: any) => {
        if (!animalId) return [];
        return razaList.value.filter((r: any) => Number(r.animal_id) === Number(animalId));
    };

    const obtenerMascotas = async (pageParam?: number, clienteId?: number) => {
        const page = pageParam ?? paginacion.value.current_page;

        if (clienteId !== undefined) {
        clienteFiltroActivo.value = clienteId;
        }
        const idReal = clienteId ?? clienteFiltroActivo.value;
        try {
            loading.value = true;

            const filtrosActuales = filtros.value || {};
            const fullFiltros = idReal ?
            { ...filtrosActuales, cliente_id: idReal }
            : filtrosActuales;            

            const { data } = await mascotaService.getMascotas(fullFiltros, page);

            const response = data.value?.data;

            mascotas.value = response?.data ?? [];

            paginacion.value.current_page = response?.current_page ?? 1;
            paginacion.value.last_page = response?.last_page ?? 1;
            paginacion.value.per_page = response?.per_page ?? 15;
            paginacion.value.total = response?.total ?? 0;

            if (mascotas.value.length === 0 && paginacion.value.current_page > 1) {
                await obtenerMascotas(paginacion.value.current_page - 1);
            }
            return true;

        } catch (e) {
            showToast({
                status: ToastStatus.ERROR,
                customMessage: 'Error cargando las mascotas'
            });
            return false;
        } finally {
            loading.value = false;
        }
    };

    watch(filtros, () => {
        obtenerMascotas(1); 
    });

    const storeMascota = async (data: any, page: number = 1) => {
        let success = false;
        try {
            const { response } = await mascotaService.store(data);
            showToastFromCode(response.value?.status ?? 500, 'mascota');
            if (response.value?.ok) {
                success = await obtenerMascotas(page);
            }
        } catch {
            showToast({
                status: ToastStatus.ERROR,
                customMessage: 'Error creando mascota'
            });
        } finally {
            return success;   
        }
    };

    const editarMascota = async (id: number, data: any, page: number = 1) => {
        try {
            const { response } = await mascotaService.update(id, data);
            showToastFromCode(response.value?.status ?? 500, 'mascota');

            if (response.value?.ok) {
                await obtenerMascotas(page);
            }
        } catch {
            showToast({
                status: ToastStatus.ERROR,
                customMessage: 'Error actualizando mascota'
            });
        }
    };

    const eliminarMascota = async (id: number, page: number = 1) => {
        let success = false;
        try {
            const { response } = await mascotaService.delete(id);
            showToastFromCode(response.value?.status ?? 500, 'mascota');

            if (response.value?.ok) {
                success = await obtenerMascotas(page);
            }
        } catch {
            showToast({
                status: ToastStatus.ERROR,
                customMessage: 'Error eliminando mascota'
            });
        } finally {
            return success;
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
            }
        } catch {
            showToast({
                status: ToastStatus.ERROR,
                customMessage: 'Error cambiando estado'
            });
        }
    };

    return {
        mascotas,
        loading,
        paginacion,
        filtros,
        clientesList,
        filtrarRazas,
        razaList,
        animalList,
        obtenerMascotas,
        storeMascota,
        editarMascota,
        eliminarMascota,
        cambiarEstadoMascota,
        getFullList,
        getFullListRazas,
        getFullClientes
    };
}