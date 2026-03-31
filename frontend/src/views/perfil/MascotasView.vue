<script setup lang="ts">
import { ref, watch, onMounted, computed } from 'vue';
import { useToast } from '@/composables/useToast';
import { camposMascota } from '@/data/CamposMascota';
import CatalogosCard from '@/components/CatalogosCard.vue';
import GenericModal from '@/components/modals/GenericModal.vue';
import CatalogosOptionbar from '@/components/CatalogosOptionbar.vue';
import { MascotaColumns } from '@/data/ColumnasMascota';
import { useMascota } from '@/composables/useMascota';
import { useItemLoading } from '@/composables/loadingItem';
import { useCliente } from '@/composables/useCliente';
import Pagination from '@/components/Pagination.vue';
import CatalogosContainer from '@/components/CatalogosContainer.vue';
import FilterButtonCita from '@/components/FilterButtonCita.vue';
import ToggleType from '@/components/ToggleType.vue';
import { useUserStore } from '@/stores/user';

const { showToast } = useToast();
const { isLoading, setLoading, clearLoading } = useItemLoading();

const user = useUserStore();
const state = ref('Visible');

const camposFormulario = ref([...camposMascota]);
const showModal = ref(false);
const mascotaSeleccionada = ref<Record<string, any> | null>(null);

const modalHeader = computed(() => {
  return mascotaSeleccionada.value?.id ? 'Editar mascota' : 'Agregar mascota';
});

const {
  mascotas,
  loading,
  animalList,
  razaList,
  paginacion,
  filtrarRazas,
  filtros,
  obtenerMascotas,
  storeMascota,
  editarMascota,
  cambiarEstadoMascota,
  eliminarMascota,
  getFullList,
  getFullListRazas
} = useMascota();

const {
  clientesList,
  getClientes
} = useCliente();

onMounted(async () => {
  await Promise.all([
    obtenerMascotas(),
    getFullList(),
    getFullListRazas(),
    getClientes()
  ]);
});

const search = (payload: any) => {
  filtros.value.nombre = payload.nombre || '';
  if (!payload.nombre) delete filtros.value.nombre;
};

// No toggle visibilidad - simple nombre filter only
watch(state, () => {});

const abrirModal = (mascota?: Record<string, any>) => {
  if (mascota?.id) {
    mascotaSeleccionada.value = { ...mascota };
  } else {
    mascotaSeleccionada.value = {
      visibilidad: 'visible',
      animal_id: animalList.value[0]?.id || null
    };
  }

  showModal.value = true;
};

const handleSave = async (data: Record<string, any>) => {
  const id = mascotaSeleccionada.value?.id as number | undefined;

  if (id) {
    setLoading(id, true);
    try {
      await editarMascota(id, data, paginacion.value.current_page);
    } finally {
      clearLoading(id);
    }
  } else {
    await storeMascota(data, paginacion.value.current_page);
  }

  await obtenerMascotas();
  showModal.value = false;
  mascotaSeleccionada.value = null;
};

const handleClose = () => {
  showModal.value = false;
  mascotaSeleccionada.value = null;
};

const handleCambiarEstado = async (id: number) => {
  setLoading(id, true);
  try {
    await cambiarEstadoMascota(id, paginacion.value.current_page);
  } finally {
    clearLoading(id);
  }
};

const handleEliminar = async (id: number) => {
  setLoading(id, true);
  try {
    await eliminarMascota(id, paginacion.value.current_page);
  } finally {
    clearLoading(id);
  }
};

// llenar animales
watch(animalList, (animales) => {
  if (!animales?.length) return;

  const campoAnimal = camposFormulario.value.find(
    c => c.modelKey === 'animal_id'
  );

  if (campoAnimal) {
    campoAnimal.options = animales.map((a: any) => ({
      label: a.nombre,
      value: a.id
    }));
  }

  camposFormulario.value = [...camposFormulario.value];
}, { immediate: true });


// definir filtro de razas 
watch(razaList, (razas) => {
  if (!razas?.length) return;

  const campoRaza = camposFormulario.value.find(
    c => c.modelKey === 'raza_id'
  );

  if (campoRaza) {
    campoRaza.filterFn = (animalId) => {
      return filtrarRazas(animalId).map(r => ({
        label: r.nombre,
        value: r.id
      }));
    };
  }

}, { immediate: true });


//  llenar clientes
watch(clientesList, (clientes) => {
  if (!clientes?.length) return;

  const campoCliente = camposFormulario.value.find(
    c => c.modelKey === 'cliente_id'
  );

  if (campoCliente) {
    campoCliente.options = clientes.map((c: any) => ({
      label: c.user?.nombre ?? c.nombre,
      value: c.id
    }));
  }

  camposFormulario.value = [...camposFormulario.value];
}, { immediate: true });

const calculatedPage = ref(1);

watch(mascotas, () => {
  calculatedPage.value = paginacion.value.current_page;
})
</script>

<template>
  <div class="flex flex-col h-full">
    <div class="sticky top-0 z-40 bg-[#eddcce] pt-3.5">
      <h1 class="w-full z-50 bg-[#523013] rounded-md px-5 py-3.5 flex justify-start items-center text-[#fcf7f2] text-3xl font-extrabold border-2 border-[#523013]">
        Mascotas
      </h1>
    </div>
    
    <CatalogosOptionbar titulo="Mascotas" texto="Mascota" @abrirModal="abrirModal" />
    
    <div class="p-4">
      <FilterButtonCita :user="user" @search="search" />
    </div>

    <GenericModal :header="modalHeader" :campos="camposFormulario" :show="showModal" :model-value="mascotaSeleccionada"
      @close="handleClose" @accept="handleSave" @invalid="showToast({ status: 'warning', customMessage: $event })" />

    <CatalogosContainer>
      <template #headers>
        <div v-for="col in MascotaColumns" :key="'header-' + col.key" class="flex-1 text-center text-lg">
          {{ col.label }}
        </div>
      </template>
      
      <template #content-cards>
        <div v-if="loading" class="col-span-full flex justify-center items-center h-64">
          <p>Cargando mascotas...</p>
        </div>
        <CatalogosCard v-else v-for="(mascota, index) in mascotas" :key="mascota.id" :item="mascota"
          :numero="((calculatedPage - 1) * paginacion.per_page) + Number(index) + 1" :columnas="MascotaColumns" :isVisible="mascota.visibilidad === 'visible'"
          :is-fetching="isLoading(Number(mascota.id))" @cambiarEstado="handleCambiarEstado" @eliminar="handleEliminar"
          @editar="abrirModal(mascota)" />
      </template>

      <template #pagination>
        <Pagination :pages="paginacion.last_page" v-model="paginacion.current_page" @update:modelValue="(page) => obtenerMascotas(page)" />
      </template>
    </CatalogosContainer>
    <div v-else-if="mascotas.length === 0" class="w-full h-full flex flex-col items-center justify-center p-8">
      <p class="text-[#523013] font-bold text-xl mb-4">No se encontraron mascotas</p>
      <img width="200" height="200" src="https://cdni.iconscout.com/illustration/premium/thumb/no-data-found-2029941-1703363.png" alt="No hay mascotas">
    </div>
    <CatalogosContainer v-else>
      <template #headers>
        <div v-for="col in MascotaColumns" :key="'header-' + col.key" class="flex-1 text-center text-lg">
          {{ col.label }}
        </div>
      </template>
      
      <template #content-cards>
        <CatalogosCard v-for="(mascota, index) in mascotas" :key="mascota.id" :item="mascota"
          :numero="((calculatedPage - 1) * paginacion.per_page) + Number(index) + 1" :columnas="MascotaColumns" :isVisible="mascota.visibilidad === 'visible'"
          :is-fetching="isLoading(Number(mascota.id))" @cambiarEstado="handleCambiarEstado" @eliminar="handleEliminar"
          @editar="abrirModal(mascota)" />
      </template>

      <template #pagination>
        <Pagination :pages="paginacion.last_page" v-model="paginacion.current_page" @update:modelValue="(page) => obtenerMascotas(page)" />
      </template>
    </CatalogosContainer>
  </div>
</template>
