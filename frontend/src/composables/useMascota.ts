import { mascotaService } from "@/services/MascotaService";
import { useToast } from './useToast';
import { useRaza } from './useRaza';
import { ref, watch } from "vue";
import { useCliente } from "./useCliente";

const mascotas = ref<any[]>([]);
const loading = ref<boolean>(false);
const clienteFiltroActivo = ref<number | null>(null);

export function useMascota() {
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

    const configurarCamposMascota = (camposBase: any[], userStore: any) => {
        const camposFiltrados = camposBase.filter(campo => {
            if (userStore.isCliente() && campo.modelKey === 'cliente_id') return false;
            return true; 
        });

        return camposFiltrados.map(campo => {
            const nuevoCampo = { ...campo };

            if (nuevoCampo.modelKey === 'animal_id') {
                nuevoCampo.options = animalList.value.map((a: any) => ({ label: a.nombre, value: a.id }));
            }

            if (nuevoCampo.modelKey === 'cliente_id') {
                nuevoCampo.options = clientesList.value.map((c: any) => ({
                    label: c.user?.nombre ?? c.nombre,
                    value: c.id
                }));
            }

            if (nuevoCampo.modelKey === 'raza_id') {
                nuevoCampo.dependsOn = 'animal_id';
                nuevoCampo.filterFn = (animalId: any) => {
                    return filtrarRazas(animalId).map((r: any) => ({ label: r.nombre, value: r.id }));
                };
            }

            return nuevoCampo;
        });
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
        configurarCamposMascota,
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