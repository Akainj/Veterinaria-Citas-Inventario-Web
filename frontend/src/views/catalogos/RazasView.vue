<script setup lang="ts">
import { ref, watch, onMounted } from 'vue';
import { useToast } from '../../composables/useToast';
import { camposRaza } from '@/data/CamposRaza';
import CatalogosCard from '@/components/CatalogosCard.vue';
import GenericModal from '@/components/modals/GenericModal.vue';
import CatalogosOptionbar from '@/components/CatalogosOptionbar.vue';
import { RazaColumns } from '@/data/ColumnasRaza';
import { useRaza } from '@/composables/useRaza';
import { useItemLoading } from '@/composables/loadingItem';
import Pagination from '@/components/Pagination.vue';

const { showToast, ToastStatus } = useToast();
const {
    isLoading,
    setLoading,
    clearLoading
} = useItemLoading();

const camposFormulario = ref([...camposRaza]);
const showModal = ref<boolean>(false);
const razaSeleccionada = ref<Record<string, any> | null>(null);

const {
    razas,
    animalList,
    paginacion,
    obtenerRazas,
    guardarRaza,
    editarRaza,
    alternarVisibilidad,
    eliminarRaza
} = useRaza();

onMounted(() => {
    obtenerRazas();
});

const abrirModal = (raza?: Record<string, any>) => {
    razaSeleccionada.value = raza || { visibilidad: 'visible' };
    showModal.value = true;
};

const handleSave = async (data: Record<string, any>) => {
    const id = razaSeleccionada.value?.id;
    if (id) setLoading(id, true);
    try {
        if (id) {
            await editarRaza(id, data, paginacion.value.current_page);
        } else {
            await guardarRaza(data, paginacion.value.current_page);
        }
    } finally {
        if (id) clearLoading(id);
        showModal.value = false;
        razaSeleccionada.value = null;
    }
};

const handleToggle = async (id: number) => {
    setLoading(id, true);
    try {
        await alternarVisibilidad(id, paginacion.value.current_page);
    } finally {
        clearLoading(id);
    }
};

const handleEliminar = async (id: number) => {
    setLoading(id, true);
    try {
        await eliminarRaza(id, paginacion.value.current_page);
    } finally {
        clearLoading(id);
    }
}

watch(animalList, (nuevoValor) => {
    if (!nuevoValor || !nuevoValor.length) return;

    const campoAnimal = camposRaza.find(
        c => c.modelKey === 'animal_id'
    );

    if (campoAnimal) {
        campoAnimal.options = nuevoValor.map((a: any) => ({
            label: a.nombre,
            value: a.id
        }));
    }
}, { immediate: true });
</script>

<template>
    <CatalogosOptionbar titulo="Razas" texto="Raza" @abrirModal="abrirModal"></CatalogosOptionbar>
    <GenericModal :header="razaSeleccionada?.id ? 'Editar raza' : 'Agregar raza'" :campos="camposFormulario"
        :show="showModal" :model-value="razaSeleccionada" @close="showModal = false" @accept="handleSave"
        @invalid="showToast({ status: ToastStatus.WARNING, customMessage: $event })" />

    <div
        class="content bg-[#52301338] py-2 px-5 mt-2 mb-4 rounded-[20px] pr-2 max-h-[70vh] flex flex-col overflow-hidden">
        <div
            class="flex items-center justify-center px-6 py-2 w-11/12 h-14 my-2 mr-2 overflow-hidden bg-[#52301300] border-[#fcf7f200] text-[#523013] text-2xl font-extrabold rounded-md shrink-0">

            <div class="flex justify-center items-center h-full w-16 font-extrabold text-lg">
                <span class="text-2xl text-center">#</span>
            </div>

            <div class="flex flex-1 px-5 h-full items-center">
                <div v-for="col in RazaColumns" :key="'header-' + col.key" class="flex-1 pr-4 text-center w-11/12">
                    {{ col.label }}
                </div>
            </div>
        </div>
        <div class="w-1/12"></div>

        <div class="flex flex-col gap-2 overflow-y-auto flex-1 pr-2 pb-2">
            <CatalogosCard v-for="(raza, index) in razas" :key="raza.id" :item="raza" :numero="Number(index) + 1"
                :columnas="RazaColumns" :isVisible="raza.visibilidad === 'visible'" :is-fetching="isLoading(raza.id)"
                @cambiarEstado="handleToggle" @eliminar="handleEliminar" @editar="abrirModal(raza)" />
        </div>

        <Pagination :pages="paginacion.last_page" v-model="paginacion.current_page"
            @update:modelValue="obtenerRazas" />
    </div>
</template>
