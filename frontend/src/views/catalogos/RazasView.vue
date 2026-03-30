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
import CatalogosContainer from '@/components/CatalogosContainer.vue';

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

const calculatedPage = ref(1); 

watch(razas, () => {
  calculatedPage.value = paginacion.value.current_page;
})
</script>

<template>
    <CatalogosOptionbar titulo="Razas" texto="Raza" @abrirModal="abrirModal"></CatalogosOptionbar>
    <GenericModal :header="razaSeleccionada?.id ? 'Editar raza' : 'Agregar raza'" :campos="camposFormulario"
        :show="showModal" :model-value="razaSeleccionada" @close="showModal = false" @accept="handleSave"
        @invalid="showToast({ status: ToastStatus.WARNING, customMessage: $event })" />

    <CatalogosContainer>
        <template #headers>
            <div v-for="col in RazaColumns" :key="'header-' + col.key" class="flex-1 text-center w-11/12">
                {{ col.label }}
            </div>
        </template>

        <template #content-cards>
            <CatalogosCard v-for="(raza, index) in razas" :key="raza.id" :item="raza" 
                :numero="((calculatedPage - 1) * paginacion.per_page) + Number(index) + 1"
                :columnas="RazaColumns" :isVisible="raza.visibilidad === 'visible'" :is-fetching="isLoading(raza.id)"
                @cambiarEstado="handleToggle" @eliminar="handleEliminar" @editar="abrirModal(raza)" />
        </template>

        <template #pagination>
            <Pagination :pages="paginacion.last_page" v-model="paginacion.current_page"
                @update:modelValue="obtenerRazas" />
        </template>
    </CatalogosContainer>    
</template>
