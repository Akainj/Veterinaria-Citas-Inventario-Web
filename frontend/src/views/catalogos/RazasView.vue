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
    }, 1100);
});

const cambiarPagina = async (page: number) => {
  loaderState.value = 'loading';
  const success = await obtenerRazas(page);
  loaderState.value = success ? 'success' : 'error';

  window.setTimeout(() => {
      loaderState.value = null;
  }, 1100);
}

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
});
</script>

<template>
    <CatalogosOptionbar titulo="Razas" texto="Raza" @abrirModal="abrirModal"></CatalogosOptionbar>
    <GenericModal :header="razaSeleccionada?.id ? 'Editar raza' : 'Agregar raza'" :campos="camposFormulario"
        :show="showModal" :model-value="razaSeleccionada" @close="showModal = false" @accept="handleSave"
        @invalid="showToast({ status: ToastStatus.WARNING, customMessage: $event })" />

    <div class="content bg-[#52301338] mt-2 rounded-[20px] h-[80vh] flex flex-col overflow-hidden"
    :class="loaderState ? '': 'py-2 px-5'">
        <Transition name="fade-tabla" mode="out-in">
        <div v-if="loaderState != null" class="w-full h-full flex justify-center items-center">
            <Loader :state="loaderState" />
        </div>

        <div v-else class="w-full h-full flex flex-col min-h-0">
            <CatalogosContainer>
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