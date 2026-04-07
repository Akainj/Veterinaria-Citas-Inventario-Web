<script setup lang="ts">
import { camposCliente } from '@/data/CamposCliente';
import CatalogosOptionbar from '@/components/CatalogosOptionbar.vue';
import { onMounted, ref, watch } from 'vue';
import { useRouter } from 'vue-router';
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
import ModalData from '@/components/ModalData.vue';

const { showToast, ToastStatus } = useToast();
const showModal = ref<boolean>(false);
  const showModalData = ref<boolean>(false);
const clienteSeleccionado = ref<Record<string, any> | null>(null);
const {
    isLoading,
    setLoading,
    clearLoading
} = useItemLoading();

const route = useRouter();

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

const abrirModalData = (cliente?: Record<string, any>) => {
  clienteSeleccionado.value = cliente || { visibilidad: 'visible' };
  showModalData.value = true;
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
  let result;
  const id = clienteSeleccionado.value?.id;
  if(id) setLoading(id, true);
  try {
    if(id){
      //await editarCliente(id, data, paginacion.value.current_page);
    } else {
      loaderState.value = 'loading';
      result = await storeCliente(data, paginacion.value.current_page);
      loaderState.value = result ? 'success' : 'error';
    }
  } finally {
    if(id) clearLoading(id);
    showModal.value = false;
    clienteSeleccionado.value = null;

    window.setTimeout(() => {
        loaderState.value = null;
    }, 800);
  }
};

const mascotasCliente = (clienteId: number) => {
  route.push({
    name: 'perfil-mascotas',
    query: {cliente_id: clienteId}
  });
};

const calculatedPage = ref(1);

watch(clientes, () => {
    calculatedPage.value = paginacion.value.current_page;
});
</script>

<template>
    <CatalogosOptionbar titulo="Clientes" texto="Cliente" :advice="true" @abrirModal="abrirModal"
    :loading="loaderState === null ? false : true"/>

    <GenericModal :header="clienteSeleccionado?.id ? 'Editar cliente' : 'Agregar cliente'" :campos="camposCliente"
    :show="showModal" :model-value="clienteSeleccionado" @accept="handleSave"
    @invalid="showToast({ status: ToastStatus.WARNING, customMessage: $event })"
    @close="() => { showModal = false; clienteSeleccionado = null; }" />

    <ModalData :header="clienteSeleccionado?.id ? 'Datos del Cliente (Solo lectura)' : ''" :campos="camposCliente"
    :show="showModalData" :model-value="clienteSeleccionado"
    @close="() => { showModalData = false; clienteSeleccionado = null; }" />

    <div class="content bg-[#52301338] mt-2 rounded-[20px] h-[80vh] flex flex-col overflow-hidden"
    :class="loaderState ? '': 'py-2 px-5'">
      <Transition name="fade-tabla" mode="out-in">
        <div v-if="loaderState != null" class="w-full h-full flex justify-center items-center">
            <Loader :state="loaderState" />
        </div>
        <div v-else-if="loaderState === null && clientes.length === 0" class="w-full h-full flex flex-col justify-center items-center text-[#523013]">
            <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                    </svg>
            <p class="text-[#523013] text-lg font-extrabold py-2">No se encontraron Clientes. Intenta agregar uno.</p>
        </div>
        <div v-else class="w-full h-full flex flex-col min-h-0">
        <CatalogosContainer :header="true">
          <template #headers v-if="loaderState === null">
            <div v-for="col in ColumnasCliente" :key="'header-' + col.key" class="flex-1 text-center w-full">
              {{ col.label }}
            </div>
          </template>

          <template #content-cards>
            <UserCards v-for="(cliente, index) in clientes" :key="cliente.id" :item="cliente" 
                :numero="((calculatedPage - 1) * paginacion.per_page) + Number(index) + 1"
                :columnas="ColumnasCliente" :estado="cliente.user?.estado" :is-fetching="isLoading(cliente.id)"
                :clickable="true"
                :view="'clientes'"
                @modal-data="abrirModalData(cliente)"
                @show-mascotas="mascotasCliente(cliente.id)"
                />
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