<script setup lang="ts">
import { onMounted, ref, watch } from 'vue';
import { useToast } from '@/composables/useToast';
import { useServicio } from '@/composables/useServicio';
import { CamposServicios } from '@/data/CamposServicios';
import GenericModal from '@/components/modals/GenericModal.vue';
import CatalogosOptionbar from '@/components/CatalogosOptionbar.vue';
import { ServicioColumns } from '@/data/ColumnasServicio';
import CatalogosCard from '@/components/CatalogosCard.vue';
import { useItemLoading } from '@/composables/loadingItem';
import Pagination from '@/components/Pagination.vue';
import CatalogosContainer from '@/components/CatalogosContainer.vue';
import Loader from '@/components/Loader.vue';

const { showToast, ToastStatus } = useToast();
const showModal = ref<boolean>(false);
const servicioSeleccionado = ref<Record<string, any> | null>(null);
const { isLoading, setLoading, clearLoading } = useItemLoading();

const {
    servicios,
    paginacion,
    obtenerServicios,
    eliminarServicio,
    cambiarEstadoServicio,
    storeServicio,
    editarServicio
} = useServicio();

const loaderState = ref<string | null>('loading');

onMounted(async () => {
    loaderState.value = 'loading';
    const success = await obtenerServicios();
    loaderState.value = success ? 'success' : 'error';

    window.setTimeout(() => {
        loaderState.value = null;
    }, 800);
});

const cambiarPagina = async (page: number) => {
    loaderState.value = 'loading';
    const success = await obtenerServicios(page);
    loaderState.value = success ? 'success' : 'error';

    window.setTimeout(() => {
        loaderState.value = null;
    }, 800);
};

const abrirModal = (servicio?: Record<string, any>) => {
    servicioSeleccionado.value = servicio || { visibilidad: 'visible' };
    showModal.value = true;
};


const cerrarModal = () => {
    showModal.value = false;
    servicioSeleccionado.value = null;
};

const handleToggle = async (id: number) => {
    setLoading(id, true);
    try {
        await cambiarEstadoServicio(id, paginacion.value.current_page);
    } finally {
        clearLoading(id);
    }
};

const handleSave = async (data: Record<string, any>) => {
    let result;
    const id = servicioSeleccionado.value?.id;
    if (id) setLoading(id, true);
    try {
        if (id) {
            await editarServicio(id, data, paginacion.value.current_page);
        } else {
            loaderState.value = 'loading';
            result = await storeServicio(data, paginacion.value.current_page);
            result ? loaderState.value = 'success' : loaderState.value = 'error';
        }
    } finally {
        if (id) clearLoading(id);
        showModal.value = false;
        servicioSeleccionado.value = null;
        window.setTimeout(() => {
            loaderState.value = null;
        }, 800);  
    }
};

const handleEliminar = async (id: number) => {
    let result;
    loaderState.value = 'loading';
    setLoading(id, true);
    try {
        result = await eliminarServicio(id, paginacion.value.current_page);
    } finally {
        clearLoading(id);
        result ? loaderState.value = 'success' : loaderState.value = 'error';
        window.setTimeout(() => {
            loaderState.value = null;   
        }, 800);
    };
}

const calculatedPage = ref(1);

watch(servicios, () => {
    calculatedPage.value = paginacion.value.current_page;
});
</script>

<template>
    <CatalogosOptionbar titulo="Servicios" texto="Servicio" :advice="false" @abrirModal="abrirModal" 
    :loading="loaderState === null ? false : true"/>
    <GenericModal
        :header="servicioSeleccionado?.id ? 'Editar servicio' : 'Agregar servicio'"
        :campos="CamposServicios"
        :show="showModal"
        :model-value="servicioSeleccionado"
        @accept="handleSave"
        @invalid="showToast({ status: ToastStatus.WARNING, customMessage: $event })"
        @close="cerrarModal"
    />

    <div class="content bg-[#52301338] mt-2 rounded-[20px] h-[80vh] flex flex-col overflow-hidden"
    :class="loaderState ? '': 'py-2 px-5'">
        <Transition name="fade-tabla" mode="out-in">
        <div v-if="loaderState !== null" class="w-full h-full flex justify-center items-center">
            <Loader :state="loaderState" />
        </div>
        <div v-else-if="loaderState === null && servicios.length === 0" class="w-full h-full flex flex-col justify-center items-center text-[#523013]">
            <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-shower-head-icon lucide-shower-head"><path d="m4 4 2.5 2.5"/><path d="M13.5 6.5a4.95 4.95 0 0 0-7 7"/><path d="M15 5 5 15"/><path d="M14 17v.01"/><path d="M10 16v.01"/><path d="M13 13v.01"/><path d="M16 10v.01"/><path d="M11 20v.01"/><path d="M17 14v.01"/><path d="M20 11v.01"/></svg>
            <p class="text-[#523013] text-lg font-extrabold py-2">No se encontraron Servicios. Intenta agregar uno.</p>
        </div>
        <div v-else class="w-full h-full flex flex-col min-h-0">
            <CatalogosContainer :header="true">
                <template #headers v-if="loaderState === null">
                    <div v-for="col in ServicioColumns" :key="'header-' + col.key" class="flex-1 text-center w-full">
                            {{ col.label }}
                    </div>
                </template>
                    
                <template #content-cards>
                    <CatalogosCard
                        v-for="(servicio, index) in servicios"
                        :key="servicio.id"
                        :item="servicio"
                        :numero="((calculatedPage - 1) * paginacion.per_page) + Number(index) + 1"
                        :columnas="ServicioColumns"
                        :isVisible="servicio.visibilidad === 'visible'"
                        :is-fetching="isLoading(servicio.id)"
                        @cambiarEstado="handleToggle"
                        @eliminar="handleEliminar"
                        @editar="abrirModal(servicio)"
                    />
                </template>

                <template #pagination>
                    <Pagination
                    :pages="paginacion.last_page"
                    v-model="paginacion.current_page"
                    @update:modelValue="cambiarPagina" />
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