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

const { showToast } = useToast();
const { isLoading, setLoading, clearLoading } = useItemLoading();

const camposFormulario = ref([...camposMascota]);
const showModal = ref(false);
const mascotaSeleccionada = ref<Record<string, any> | null>(null);

const modalHeader = computed(() => {
  return mascotaSeleccionada.value?.id ? 'Editar mascota' : 'Agregar mascota';
});

const {
  mascotas,
  animalList,
  razaList,
  paginacion,
  filtrarRazas,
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

</script>

<template>
  <CatalogosOptionbar titulo="Mascotas" texto="Mascota" @abrirModal="abrirModal" />
  <GenericModal :header="modalHeader" :campos="camposFormulario" :show="showModal" :model-value="mascotaSeleccionada"
    @close="handleClose" @accept="handleSave" @invalid="showToast({ status: 'warning', customMessage: $event })" />

  <div
    class="content bg-[#52301338] py-2 px-5 mt-2 mb-4 rounded-[20px] pr-2 max-h-[70vh] flex flex-col overflow-hidden">
    <div class="flex items-center w-full pr-2">
      <div
        class="flex items-center w-11/12 h-14 my-2 mr-2 bg-[#52301300] text-[#523013] text-2xl font-extrabold shrink-0">
        <div class="flex justify-center items-center h-full w-16">
          <span class="text-2xl text-center">#</span>
        </div>
        <div class="flex flex-1 px-5 h-full items-center">
          <div v-for="col in MascotaColumns" :key="'header-' + col.key" class="flex-1 text-center text-2xl">
            {{ col.label }}
          </div>
        </div>
      </div>
      <div class="w-1/12"></div>
    </div>
    <div class="flex flex-col gap-2 overflow-y-auto flex-1 pr-2 pb-2">
      <CatalogosCard v-for="(mascota, index) in mascotas" :key="mascota.id" :item="mascota"
        :numero="index as number + 1" :columnas="MascotaColumns" :isVisible="mascota.visibilidad === 'visible'"
        :is-fetching="isLoading(Number(mascota.id))" @cambiarEstado="handleCambiarEstado" @eliminar="handleEliminar"
        @editar="abrirModal(mascota)" />
    </div>

    <Pagination :pages="paginacion.last_page" v-model="paginacion.current_page"
        @update:modelValue="obtenerMascotas" />
  </div>
</template>