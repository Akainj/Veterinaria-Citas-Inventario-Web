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
import UsersContainer from '@/components/UsersContainer.vue';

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

onMounted(() => {
  getClientes();
  //console.log('clientes: ' + clientes.value);
});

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

    <UsersContainer>
      <template #headers>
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
        @update:modelValue="getClientes" />
      </template>
    </UsersContainer>
</template>