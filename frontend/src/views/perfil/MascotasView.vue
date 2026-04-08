<script setup lang="ts">
import { ref, onMounted, computed, watch } from 'vue';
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
  paginacion,
  filtros, 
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


const cargarDatos = async (page: number = 1) => {
  loaderState.value = 'loading';
  const success = await obtenerMascotas(page);
  loaderState.value = success ? 'success' : 'error';
  setTimeout(() => loaderState.value = null, 500);
};

onMounted(async () => {
  loaderState.value = 'loading';

  await Promise.all([
    getFullList(),
    getFullListRazas(),
    getFullClientes()
  ]);

  if (route.query.cliente_id) {
    filtros.value.cliente_id = Number(route.query.cliente_id);
  }

  await cargarDatos(1);
});

let debounceTimer: number;
watch(filtros, () => {
  clearTimeout(debounceTimer);
  debounceTimer = window.setTimeout(() => {
    cargarDatos(1);
  }, 600);
}, { deep: true });

const camposFormulario = computed(() => {
  return configurarCamposMascota(camposMascota, userStore);
});

const modalHeader = computed(() =>
  mascotaSeleccionada.value?.id ? 'Editar mascota' : 'Agregar mascota'
);

const calculatedPage = computed(() => paginacion.value.current_page);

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
  if (id) setLoading(id, true);
  
  try {
    if (id) {
      await editarMascota(id, data);
    } else {
      loaderState.value = 'loading';
      const res = await storeMascota(data);
      loaderState.value = res ? 'success' : 'error';
    }
    await cargarDatos(id ? paginacion.value.current_page : 1);
  } finally {
    if (id) clearLoading(id);
    showModal.value = false;
    setTimeout(() => loaderState.value = null, 500);
  }
};

const handleEliminar = async (id: number) => {
  loaderState.value = 'loading';
  setLoading(id, true);
  try {
    const res = await eliminarMascota(id);
    loaderState.value = res ? 'success' : 'error';
  } finally {
    clearLoading(id);
    setTimeout(() => loaderState.value = null, 500);
  }
};

const handleCambiarEstado = async (id: number) => {
  setLoading(id, true);
  try {
    await cambiarEstadoMascota(id);
  } finally {
    clearLoading(id);
  }
};
</script>

<template>
  <CatalogosOptionbar 
    titulo="Mascotas" 
    texto="Mascota" 
    :advice="true" 
    v-model="filtros"
    :campos="camposFormulario"
    :loading="!!loaderState"
    @abrirModal="abrirModal" 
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
    :header="mascotaSeleccionada?.id ? 'Datos de la Mascota' : ''" 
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
            <path stroke-linecap="round" stroke-linejoin="round" d="M15.182 15.182a4.5 4.5 0 0 1-6.364 0M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0ZM9.75 9.75c0 .414-.168.75-.375.75S9 10.164 9 9.75 9.168 9 9.375 9s.375.336.375.75Zm-.375 0h.008v.015h-.008V9.75Zm5.625 0c0 .414-.168.75-.375.75s-.375-.336-.375-.75.168-.75.375-.75.375.336.375.75Zm-.375 0h.008v.015h-.008V9.75Z" />
        </svg>
        <p class="text-lg font-extrabold py-2 text-center uppercase tracking-tighter">No se encontraron mascotas en este sector</p>
      </div>

      <div v-else class="w-full h-full flex flex-col min-h-0">
        <CatalogosContainer :header="true">
          <template #headers>
            <div v-for="col in MascotaColumns" :key="col.key" class="flex-1 text-center w-full uppercase text-xs font-black">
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
              @update:modelValue="cargarDatos"
            />
          </template>
        </CatalogosContainer>
      </div>
    </Transition>
  </div>
</template>