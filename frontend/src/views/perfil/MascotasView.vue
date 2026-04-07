<script setup lang="ts">
import { ref, onMounted, computed } from 'vue';
import { useRoute } from 'vue-router';
import { useToast } from '@/composables/useToast';
import { camposMascota } from '@/data/CamposMascota';
import CatalogosCard from '@/components/CatalogosCard.vue';
import GenericModal from '@/components/modals/GenericModal.vue';
import CatalogosOptionbar from '@/components/CatalogosOptionbar.vue';
import { MascotaColumns } from '@/data/ColumnasMascota';
import { useMascota } from '@/composables/useMascota';
import { useItemLoading } from '@/composables/loadingItem'; 
import Pagination from '@/components/Pagination.vue';
import CatalogosContainer from '@/components/CatalogosContainer.vue';
import { useUserStore } from '@/stores/user';
import Loader from '@/components/Loader.vue';
import ModalData from '@/components/ModalData.vue';

const { showToast } = useToast();
const { isLoading, setLoading, clearLoading } = useItemLoading();
const userStore = useUserStore();
const route = useRoute();

const showModal = ref(false);
const showModalData = ref(false);
const mascotaSeleccionada = ref<any>(null);
const loaderState = ref<string | null>('loading');

const {
  mascotas,
  animalList,
  razaList,
  paginacion,
  clientesList,
  obtenerMascotas,
  storeMascota,
  editarMascota,
  cambiarEstadoMascota,
  eliminarMascota,    
  getFullList,
  getFullListRazas,
  getFullClientes,
  configurarCamposMascota
} = useMascota();

const camposFormulario = computed(() => {
  void razaList.value;
  void animalList.value;
  void clientesList.value;
  return configurarCamposMascota(camposMascota, userStore);
});

const modalHeader = computed(() =>
  mascotaSeleccionada.value?.id ? 'Editar mascota' : 'Agregar mascota'
);

const calculatedPage = computed(() => paginacion.value.current_page);

onMounted(async () => {
  loaderState.value = 'loading';

  const clienteFiltro = route.query.cliente_id;
  
  const success = await obtenerMascotas(1, clienteFiltro ? Number(clienteFiltro) : undefined);

  await Promise.all([
    getFullList(),
    getFullListRazas(),
    getFullClientes()
  ]);

  loaderState.value = success ? 'success' : 'error';
  setTimeout(() => loaderState.value = null, 800);
});

const cambiarPagina = async (page: number) => {
  loaderState.value = 'loading';
  const clienteFiltro = route.query.cliente_id;
  const success = await obtenerMascotas(page, clienteFiltro ? Number(clienteFiltro) : undefined);
  loaderState.value = success ? 'success' : 'error';
  setTimeout(() => loaderState.value = null, 800);
}

const abrirModal = (m?: any) => {
  mascotaSeleccionada.value = m?.id
    ? { ...m }
    : { visibilidad: 'visible', animal_id: animalList.value[0]?.id || null };
  showModal.value = true;
};

const abrirModalData = (m?: any) => {
  mascotaSeleccionada.value = m ? { ...m } : null;
  showModalData.value = true;
};

const handleSave = async (data: any) => {
  const id = mascotaSeleccionada.value?.id;
  if (id) {
    setLoading(id, true);
    await editarMascota(id, data, paginacion.value.current_page);
    clearLoading(id);
  } else {
    loaderState.value = 'loading';
    const res = await storeMascota(data, paginacion.value.current_page);
    loaderState.value = res ? 'success' : 'error';
    setTimeout(() => loaderState.value = null, 800);
  }
  showModal.value = false;
};

const handleEliminar = async (id: number) => {
  loaderState.value = 'loading';
  setLoading(id, true);
  const res = await eliminarMascota(id, paginacion.value.current_page);
  clearLoading(id);
  loaderState.value = res ? 'success' : 'error';
  setTimeout(() => loaderState.value = null, 800);
};

const handleCambiarEstado = async (id: number) => {
  setLoading(id, true);
  await cambiarEstadoMascota(id, paginacion.value.current_page);
  clearLoading(id);
};
</script>

<template>
  <CatalogosOptionbar 
    titulo="Mascotas" 
    texto="Mascota" 
    :advice="true" 
    @abrirModal="abrirModal" 
    :loading="!!loaderState"
  />

  <GenericModal
    :header="modalHeader"
    :campos="camposFormulario"
    :show="showModal"
    :model-value="mascotaSeleccionada"
    @close="showModal = false"
    @accept="handleSave"
    @invalid="showToast({ status: 'warning', customMessage: $event })"
  />

  <ModalData 
    :header="mascotaSeleccionada?.id ? 'Datos de la Mascota (Solo lectura)' : ''" 
    :campos="camposMascota"
    :show="showModalData" 
    :model-value="mascotaSeleccionada"
    @close="() => { showModalData = false; mascotaSeleccionada = null; }" 
  />

  <div class="content bg-[#52301338] mt-2 rounded-[20px] h-[80vh] flex flex-col overflow-hidden"
    :class="loaderState ? '' : 'py-2 px-5'">
    
    <Transition name="fade-tabla" mode="out-in">
      <div v-if="loaderState" class="w-full h-full flex justify-center items-center">
        <Loader :state="loaderState" />
      </div>

      <div v-else-if="mascotas.length === 0" class="w-full h-full flex flex-col justify-center items-center text-[#523013]">
        <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor">
          <circle cx="11" cy="4" r="2" />
          <circle cx="18" cy="8" r="2" />
          <circle cx="20" cy="16" r="2" />
          <path stroke-linecap="round" stroke-linejoin="round" d="M9 10a5 5 0 0 1 5 5v3.5a3.5 3.5 0 0 1-6.84 1.045Q6.52 17.48 4.46 16.84A3.5 3.5 0 0 1 5.5 10Z" />
        </svg>
        <p class="text-lg font-extrabold py-2">No se encontraron Mascotas. Intenta agregar una.</p>
      </div>

      <div v-else class="w-full h-full flex flex-col min-h-0">
        <CatalogosContainer :header="true">
          <template #headers>
            <div v-for="col in MascotaColumns" :key="col.key" class="flex-1 text-center w-full">
              {{ col.label }}
            </div>
          </template>

          <template #content-cards>
            <CatalogosCard
              v-for="(m, index) in mascotas"
              :key="m.id"
              :item="m"
              :numero="((calculatedPage - 1) * paginacion.per_page) + index + 1"
              :columnas="MascotaColumns"
              :isVisible="m.visibilidad === 'visible'"
              :is-fetching="isLoading(m.id)"
              :clickable="true"
              @cambiarEstado="handleCambiarEstado"
              @eliminar="handleEliminar"
              @editar="abrirModal(m)"
              @modal-data="abrirModalData(m)"
            />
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