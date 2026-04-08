<script setup lang="ts">
import { onMounted, ref, watch, computed } from 'vue';
import { useToast } from '@/composables/useToast';
import { useTrabajador } from '@/composables/useTrabajador';
import { useHorario } from '@/composables/useHorario';
import CatalogosOptionbar from '@/components/CatalogosOptionbar.vue';
import GenericModal from '@/components/modals/GenericModal.vue';
import ModalHorarios from '@/components/modals/ModalHorarios.vue';
import { camposTrabajador } from '@/data/CamposTrabajador';
import { ColumnasTrabajador } from '@/data/ColumnasTrabajador';
import UserCards from '@/components/UserCards.vue';
import { useItemLoading } from '@/composables/loadingItem';
import Pagination from '@/components/Pagination.vue';
import Loader from '@/components/Loader.vue';
import CatalogosContainer from '@/components/CatalogosContainer.vue';

const { showToast, ToastStatus } = useToast();
const { isLoading, setLoading, clearLoading } = useItemLoading();
const { horarios, obtenerHorarios } = useHorario();
const {
    trabajadores,
    paginacion,
    filtros,
    obtenerTrabajadores,
    crearTrabajador,
    actualizarTrabajador,
    sincronizarHorarios,
    cambiarEstadoTrabajador
} = useTrabajador();

const showModal = ref(false);
const trabajadorSeleccionado = ref<any>(null);
const showModalHorarios = ref(false);
const trabajadorParaHorarios = ref<any>(null);
const loaderState = ref<string | null>('loading');

const cargarDatos = async (page: number = 1) => {
    loaderState.value = 'loading';
    const success = await obtenerTrabajadores(page);
    loaderState.value = success ? 'success' : 'error';
    setTimeout(() => loaderState.value = null, 600);
};

onMounted(async () => {
    await Promise.all([
        cargarDatos(1),
        obtenerHorarios()
    ]);
});

let debounceTimer: number;
watch(filtros, () => {
    clearTimeout(debounceTimer);
    debounceTimer = window.setTimeout(() => {
        cargarDatos(1);
    }, 600);
}, { deep: true });

// Lógica de Modales
const abrirModal = (t?: any) => {
    if (t) {
        trabajadorSeleccionado.value = {
            id: t.id,
            nombre: t.usuario?.nombre,
            email: t.usuario?.email,
            telefono: t.usuario?.telefono,
        };
    } else {
        trabajadorSeleccionado.value = null;
    }
    showModal.value = true;
};

const handleSave = async (data: any) => {
    const id = trabajadorSeleccionado.value?.id;
    if (id) setLoading(id, true);

    try {
        if (id) {
            await actualizarTrabajador(id, data);
        } else {
            loaderState.value = 'loading';
            const success = await crearTrabajador({ ...data, horarios: [] });
            loaderState.value = success ? 'success' : 'error';
        }
    } finally {
        if (id) clearLoading(id);
        showModal.value = false;
        setTimeout(() => loaderState.value = null, 600);
    }
};

const handleSyncHorarios = async (idsAsignados: number[]) => {
    if (!trabajadorParaHorarios.value) return;
    const id = trabajadorParaHorarios.value.id;
    
    loaderState.value = 'loading';
    const success = await sincronizarHorarios(id, idsAsignados);
    
    showModalHorarios.value = false;
    trabajadorParaHorarios.value = null;
    loaderState.value = success ? 'success' : 'error';
    setTimeout(() => loaderState.value = null, 600);
};

const abrirModalHorarios = (t: any) => {
    trabajadorParaHorarios.value = t;
    showModalHorarios.value = true;
};

const toggleEstado = async (t: any) => {
    setLoading(t.id, true);
    const nuevoEstado = t.usuario?.estado !== 'activo';
    await cambiarEstadoTrabajador(t.id, nuevoEstado);
    clearLoading(t.id);
};

const calculatedPage = computed(() => paginacion.value.current_page);
</script>

<template>
    <CatalogosOptionbar 
        titulo="Trabajadores" 
        texto="Trabajador" 
        v-model="filtros"
        :campos="camposTrabajador"
        :advice="false" 
        :loading="!!loaderState"
        @abrirModal="abrirModal" 
    />

    <GenericModal 
        :header="trabajadorSeleccionado?.id ? 'Editar trabajador' : 'Agregar trabajador'" 
        :campos="camposTrabajador" 
        :show="showModal" 
        :model-value="trabajadorSeleccionado" 
        @accept="handleSave" 
        @invalid="showToast({ status: ToastStatus.WARNING, customMessage: $event })"
        @close="() => { showModal = false; trabajadorSeleccionado = null; }" 
    />

    <ModalHorarios
        :show="showModalHorarios"
        :nombre-trabajador="trabajadorParaHorarios?.usuario?.nombre ?? ''"
        :todos-los-horarios="horarios"
        :horarios-del-trabajador="trabajadorParaHorarios?.horarios ?? []"
        @close="() => { showModalHorarios = false; trabajadorParaHorarios = null; }"
        @accept="handleSyncHorarios"
    />

    <div class="content bg-[#52301338] mt-2 rounded-[20px] h-[80vh] flex flex-col overflow-hidden"
        :class="loaderState ? '': 'py-2 px-5'">
        
        <Transition name="fade-tabla" mode="out-in">
            <div v-if="loaderState" class="w-full h-full flex justify-center items-center">
                <Loader :state="loaderState" />
            </div>

            <div v-else-if="trabajadores.length === 0" class="w-full h-full flex flex-col justify-center items-center text-[#523013]">
                <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                </svg>
                <p class="text-lg font-extrabold py-2 uppercase tracking-tighter text-center">No se encontraron trabajadores registrados</p>
            </div>

            <div v-else class="w-full h-full flex flex-col min-h-0">
                <CatalogosContainer :header="true">
                    <template #headers>
                        <div v-for="col in ColumnasTrabajador" :key="col.key" class="flex-1 text-center w-full uppercase text-xs font-black">
                            {{ col.label }}
                        </div>
                    </template>
                    
                    <template #content-cards>
                        <UserCards 
                            v-for="(t, index) in trabajadores" 
                            :key="t.id" 
                            :item="t" 
                            :numero="((calculatedPage - 1) * paginacion.per_page) + index + 1"
                            :columnas="ColumnasTrabajador" 
                            :estado="t.usuario?.estado" 
                            :is-fetching="isLoading(t.id)"
                            :clickable="false"
                            view="trabajadores"
                            @asignar-horario="abrirModalHorarios(t)"
                            @editar="abrirModal(t)"
                            @cambiarEstado="toggleEstado(t)"
                        />
                    </template>

                    <template #pagination>
                        <Pagination 
                            :pages="paginacion.last_page"
                            v-model="paginacion.current_page"
                            @update:modelValue="cargarDatos" 
                        />
                    </template>
                </CatalogosContainer>
            </div>
        </Transition>
    </div>
</template>

<style scoped>
.fade-tabla-enter-active,
.fade-tabla-leave-active {
    transition: opacity 0.2s ease;
}
.fade-tabla-enter-from,
.fade-tabla-leave-to {
    opacity: 0;
}
</style>