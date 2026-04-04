<script setup lang="ts">
import { onMounted, ref, watch } from 'vue';
import { useToast } from '@/composables/useToast';
import { useAnimal } from '@/composables/useAnimal';
import { camposAnimal } from '@/data/CamposAnimal';
import GenericModal from '@/components/modals/GenericModal.vue';
import CatalogosOptionbar from '@/components/CatalogosOptionbar.vue';
import { AnimalColumns } from '@/data/ColumnasAnimal';
import CatalogosCard from '@/components/CatalogosCard.vue';
import { useItemLoading } from '@/composables/loadingItem';
import Pagination from '@/components/Pagination.vue';
import CatalogosContainer from '@/components/CatalogosContainer.vue';
import Loader from '@/components/Loader.vue';

const { showToast, ToastStatus } = useToast();
const showModal = ref<boolean>(false);
const animalSeleccionado = ref<Record<string, any> | null>(null);
const {
  isLoading,
  setLoading,
  clearLoading
} = useItemLoading();

const {
  animales,
  paginacion,
  obtenerAnimales,
  eliminarAnimal,
  cambiarEstadoAnimal,
  storeAnimal,
  editarAnimal
} = useAnimal();

const loaderState = ref<string | null>('loading');

onMounted(async () => {
  loaderState.value = 'loading';
  const success = await obtenerAnimales();
  loaderState.value = success ? 'success' : 'error';

  window.setTimeout(() => {
      loaderState.value = null;
  }, 800);
});

const cambiarPagina = async (page: number) => {
  loaderState.value = 'loading';
  const success = await obtenerAnimales(page);
  loaderState.value = success ? 'success' : 'error';

  window.setTimeout(() => {
      loaderState.value = null;
  }, 800);
}

const abrirModal = (animal?: Record<string, any>) => {
  animalSeleccionado.value = animal || { visibilidad: 'visible' };
  showModal.value = true;
};

const handleToggle = async (id: number) => {
    setLoading(id, true);
    try {
        await cambiarEstadoAnimal(id, paginacion.value.current_page);
    } finally {
        clearLoading(id);
    }
};

const handleSave = async (data: Record<string, any>) => {
  const id = animalSeleccionado.value?.id;
  if(id) setLoading(id, true);
  try {
    if(id){
      await editarAnimal(id, data, paginacion.value.current_page);
    } else {
      await storeAnimal(data, paginacion.value.current_page);
    }
  } finally {
    if(id) clearLoading(id);
    showModal.value = false;
    animalSeleccionado.value = null;
  }
};

const handleEliminar = async (id: number) => {
    setLoading(id, true);
    try {
        await eliminarAnimal(id, paginacion.value.current_page);
    } finally {
        clearLoading(id);
    }
}

const calculatedPage = ref(1);

watch(animales, () => {
  calculatedPage.value = paginacion.value.current_page;
})
</script>

<template>
  <CatalogosOptionbar titulo="Animales" texto="Animal" @abrirModal="abrirModal" />
  <GenericModal :header="animalSeleccionado?.id ? 'Editar animal' : 'Agregar animal'" :campos="camposAnimal"
    :show="showModal" :model-value="animalSeleccionado" @accept="handleSave"
    @invalid="showToast({ status: ToastStatus.WARNING, customMessage: $event })"
    @close="() => { showModal = false; animalSeleccionado = null; }" />

  <div class="content bg-[#52301338] mt-2 rounded-[20px] h-[80vh] flex flex-col overflow-hidden"
  :class="loaderState ? '': 'py-2 px-5'">
    <Transition name="fade-tabla" mode="out-in">
      <div v-if="loaderState != null" class="w-full h-full flex justify-center items-center">
        <Loader :state="loaderState" />
      </div>

      <div v-else class="w-full h-full flex flex-col min-h-0">
        <CatalogosContainer>
        <template #headers v-if="loaderState === null">
          <div v-for="col in AnimalColumns" :key="'header-' + col.key" class="flex-1 text-center w-full">
            {{ col.label }}
          </div>
        </template>

        <template #content-cards>
          <CatalogosCard v-for="(animal, index) in animales" :key="animal.id" :item="animal" 
            :numero="((calculatedPage - 1) * paginacion.per_page) + Number(index) + 1"
            :columnas="AnimalColumns" :isVisible="animal.visibilidad === 'visible'" :is-fetching="isLoading(animal.id)"
            @cambiarEstado="handleToggle" @eliminar="handleEliminar" @editar="abrirModal(animal)" />
        </template>

        <template #pagination>
          <Pagination 
            :pages="paginacion.last_page"
            v-model="paginacion.current_page"
            @update:modelValue="cambiarPagina"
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