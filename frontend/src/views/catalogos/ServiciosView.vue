<script setup lang="ts">
import { onMounted, ref } from 'vue';
import { useToast } from '@/composables/useToast';
import { useServicio } from '@/composables/useServicio';
import { CamposServicios } from '@/data/CamposServicios';
import GenericModal from '@/components/modals/GenericModal.vue';
import CatalogosOptionbar from '@/components/CatalogosOptionbar.vue';
import { ServicioColumns } from '@/data/ColumnasServicio';
import CatalogosCard from '@/components/CatalogosCard.vue';
import { useItemLoading } from '@/composables/loadingItem';
import Pagination from '@/components/Pagination.vue';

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

    <div class="content bg-[#52301338] py-2 px-5 mt-2 mb-4 rounded-[20px] pr-2 max-h-[70vh] flex flex-col overflow-hidden">
        <div class="flex items-center justify-center px-6 py-2 w-11/12 h-14 my-2 mr-2 overflow-hidden bg-[#52301300] border-[#fcf7f200] text-[#523013] text-2xl font-extrabold rounded-md shrink-0">
            <div class="flex justify-center items-center h-full w-16 font-extrabold text-lg">
                <span class="text-2xl text-center">#</span>
            </div>
            <div class="flex flex-1 px-5 h-full items-center">
                <div v-for="col in ServicioColumns" :key="'header-' + col.key" class="flex-1 pr-4 text-center w-11/12">
                    {{ col.label }}
                </div>
            </div>
        </div>
        <div class="w-1/12"></div>

        <div class="flex flex-col gap-2 overflow-y-auto flex-1 pr-2 pb-2">
            <CatalogosCard
                v-for="(servicio, index) in servicios"
                :key="servicio.id"
                :item="servicio"
                :numero="Number(index) + 1"
                :columnas="ServicioColumns"
                :isVisible="servicio.visibilidad === 'visible'"
                :is-fetching="isLoading(servicio.id)"
                @cambiarEstado="handleToggle"
                @eliminar="handleEliminar"
                @editar="abrirModal(servicio)"
            />
        </div>

        <Pagination
            :pages="paginacion.last_page"
            v-model="paginacion.current_page"
            @update:modelValue="obtenerServicios"
        />
    </div>
</template>