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

onMounted(() => {
    obtenerServicios();
});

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

    <CatalogosContainer>
        <template #headers>
            <div v-for="col in ServicioColumns" :key="'header-' + col.key" class="flex-1 pr-4 text-center w-11/12">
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
            @update:modelValue="obtenerServicios" />
        </template>
    </CatalogosContainer>
</template>