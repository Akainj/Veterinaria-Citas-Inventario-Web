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
    const id = servicioSeleccionado.value?.id;
    if (id) setLoading(id, true);
    try {
        if (id) {
            await editarServicio(id, data, paginacion.value.current_page);
        } else {
            await storeServicio(data, paginacion.value.current_page);
        }
    } finally {
        if (id) clearLoading(id);
        showModal.value = false;
        servicioSeleccionado.value = null;
    }
};

const handleEliminar = async (id: number) => {
    setLoading(id, true);
    try {
        await eliminarServicio(id, paginacion.value.current_page);
    } finally {
        clearLoading(id);
    }
};

const calculatedPage = ref(1);

watch(servicios, () => {
    calculatedPage.value = paginacion.value.current_page;
});
</script>

<template>
    <CatalogosOptionbar titulo="Servicios" texto="Servicio" @abrirModal="abrirModal" />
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
        <div v-if="loaderState != null" class="w-full h-full flex justify-center items-center">
            <Loader :state="loaderState" />
        </div>

        <div v-else class="w-full h-full flex flex-col min-h-0">
            <CatalogosContainer>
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