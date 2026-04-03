<script setup lang="ts">
import { camposCliente } from '@/data/CamposCliente';
import CatalogosOptionbar from '@/components/CatalogosOptionbar.vue';
import { onMounted, ref, watch } from 'vue';
import { useToast } from '@/composables/useToast';
import { useCliente } from '@/composables/useCliente';
import { ColumnasCliente } from '@/data/ColumnasCliente';
import GenericModal from '@/components/modals/GenericModal.vue';
import UserCards from '@/components/UserCards.vue';
import { useItemLoading } from '@/composables/loadingItem';
import Pagination from '@/components/Pagination.vue';
//import UsersContainer from '@/components/UsersContainer.vue';
import Loader from '@/components/Loader.vue';
import CatalogosContainer from '@/components/CatalogosContainer.vue';

const { showToast, ToastStatus } = useToast();
const showModal = ref<boolean>(false);
const clienteSeleccionado = ref<Record<string, any> | null>(null);
const {
    isLoading,
    setLoading,
    clearLoading
} = useItemLoading();

const {
  clientes, 
  paginacion, 
  getClientes, 
  //eliminarCliente, 
  storeCliente,
  //editarCliente
} = useCliente();

const loaderState = ref<string | null>('loading');

onMounted(async () => {
  loaderState.value = 'loading';
  const success = await getClientes();
  loaderState.value = success ? 'success' : 'error';

    window.setTimeout(() => {
        loaderState.value = null;
    }, 800);
});

const cambiarPagina = async (page: number) => {
  loaderState.value = 'loading';
  const success = await getClientes(page);
  loaderState.value = success ? 'success' : 'error';

  window.setTimeout(() => {
      loaderState.value = null;
  }, 800);
}

const abrirModal = (cliente?: Record<string, any>) => {
  clienteSeleccionado.value = cliente || { visibilidad: 'visible' };
  showModal.value = true;
};

/*
const handleEliminar = async (id: number) => {
    setLoading(id, true);
    try {
        //await eliminarCliente(id, paginacion.value.current_page);
    } finally {
        clearLoading(id);
    }
};
*/

const handleSave = async (data: Record<string, any>) => {
  const id = clienteSeleccionado.value?.id;
  if(id) setLoading(id, true);
  try {
    if(id){
      //await editarCliente(id, data, paginacion.value.current_page);
    } else {
      await storeCliente(data, paginacion.value.current_page);
    }
  } finally {
    if(id) clearLoading(id);
    showModal.value = false;
    clienteSeleccionado.value = null;
  }
};

const calculatedPage = ref(1);

watch(clientes, () => {
    calculatedPage.value = paginacion.value.current_page;
});
</script>

<template>
    <CatalogosOptionbar titulo="Clientes" texto="Cliente" @abrirModal="abrirModal"></CatalogosOptionbar>
    <GenericModal :header="clienteSeleccionado?.id ? 'Editar cliente' : 'Agregar cliente'" :campos="camposCliente"
    :show="showModal" :model-value="clienteSeleccionado" @accept="handleSave"
    @invalid="showToast({ status: ToastStatus.WARNING, customMessage: $event })"
    @close="() => { showModal = false; clienteSeleccionado = null; }" />

    <div class="content bg-[#52301338] mt-2 rounded-[20px] h-[80vh] flex flex-col overflow-hidden"
    :class="loaderState ? '': 'py-2 px-5'">
      <Transition name="fade-tabla" mode="out-in">
        <div v-if="loaderState != null" class="w-full h-full flex justify-center items-center">
            <Loader :state="loaderState" />
        </div>

        <div v-else class="w-full h-full flex flex-col min-h-0">
        <CatalogosContainer>
          <template #headers v-if="loaderState === null">
            <div v-for="col in ColumnasCliente" :key="'header-' + col.key" class="flex-1 text-center w-full">
              {{ col.label }}
            </div>
          </template>

          <template #content-cards>
            <UserCards v-for="(cliente, index) in clientes" :key="cliente.id" :item="cliente" 
                :numero="((calculatedPage - 1) * paginacion.per_page) + Number(index) + 1"
                :columnas="ColumnasCliente" :estado="cliente.user?.estado" :is-fetching="isLoading(cliente.id)"
                :view="'clientes'"/>
          </template>

          <template #pagination>
            <Pagination 
            :pages="paginacion.last_page"
            v-model="paginacion.current_page"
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