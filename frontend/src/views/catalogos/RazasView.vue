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
import Loader from '@/components/Loader.vue';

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

const loaderState = ref<string | null>('loading');

onMounted(async () => {
    loaderState.value = 'loading';
    const success = await obtenerRazas();
    loaderState.value = success ? 'success' : 'error';

    window.setTimeout(() => {
        loaderState.value = null;
    }, 800);
});

const cambiarPagina = async (page: number) => {
  loaderState.value = 'loading';
  const success = await obtenerRazas(page);
  loaderState.value = success ? 'success' : 'error';

  window.setTimeout(() => {
      loaderState.value = null;
  }, 800);
}

const abrirModal = (raza?: Record<string, any>) => {
    razaSeleccionada.value = raza || { visibilidad: 'visible' };
    showModal.value = true;
};

const handleSave = async (data: Record<string, any>) => {
    const id = razaSeleccionada.value?.id;
    if (id) setLoading(id, true);
    let result;
    try {
        if (id) {
            await editarRaza(id, data, paginacion.value.current_page);
        } else {
            loaderState.value = 'loading';
            result = await guardarRaza(data, paginacion.value.current_page);
            result ? loaderState.value = 'success' : loaderState.value = 'error';
        }
    } finally {
        if (id) clearLoading(id);
        showModal.value = false;
        razaSeleccionada.value = null;
        window.setTimeout(() => {
            loaderState.value = null;
        }, 800);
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
    let result;
    loaderState.value = 'loading';
    setLoading(id, true);
    try {
        result = await eliminarRaza(id, paginacion.value.current_page);
    } finally {
        clearLoading(id);
        result ? loaderState.value = 'success' : loaderState.value = 'error';
        window.setTimeout(() => {
            loaderState.value = null;
        }, 800);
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
});
</script>

<template>
    <CatalogosOptionbar titulo="Razas" texto="Raza" :advice="false" @abrirModal="abrirModal" 
    :loading="loaderState === null ? false : true"/>
    <GenericModal :header="razaSeleccionada?.id ? 'Editar raza' : 'Agregar raza'" :campos="camposFormulario"
        :show="showModal" :model-value="razaSeleccionada" @close="showModal = false" @accept="handleSave"
        @invalid="showToast({ status: ToastStatus.WARNING, customMessage: $event })" />

    <div class="content bg-[#52301338] mt-2 rounded-[20px] h-[80vh] flex flex-col overflow-hidden"
    :class="loaderState ? '': 'py-2 px-5'">
        <Transition name="fade-tabla" mode="out-in">
        <div v-if="loaderState != null" class="w-full h-full flex justify-center items-center">
            <Loader :state="loaderState" />
        </div>
        <div v-else-if="loaderState === null && razas.length === 0" class="w-full h-full flex flex-col justify-center items-center text-[#523013]">
            <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-rat-icon lucide-rat"><path d="M13 22H4a2 2 0 0 1 0-4h12"/><path d="M13.236 18a3 3 0 0 0-2.2-5"/><path d="M16 9h.01"/><path d="M16.82 3.94a3 3 0 1 1 3.237 4.868l1.815 2.587a1.5 1.5 0 0 1-1.5 2.1l-2.872-.453a3 3 0 0 0-3.5 3"/><path d="M17 4.988a3 3 0 1 0-5.2 2.052A7 7 0 0 0 4 14.015 4 4 0 0 0 8 18"/></svg>
            <p class="text-[#523013] text-lg font-extrabold py-2">No se encontraron Razas. Intenta agregar una.</p>
        </div>
        <div v-else class="w-full h-full flex flex-col min-h-0">
            <CatalogosContainer :header="true">
                <template #headers v-if="loaderState === null">
                    <div v-for="col in RazaColumns" :key="'header-' + col.key" class="flex-1 text-center w-full">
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