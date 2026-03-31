<script setup lang="ts">
import { onMounted, ref, computed } from 'vue';
import { useToast } from '@/composables/useToast';
import { useProducto } from '@/composables/useProducto';
import { camposProducto } from '@/data/CamposProducto';
import GenericModal from '@/components/modals/GenericModal.vue';
import CatalogosOptionbar from '@/components/CatalogosOptionbar.vue';
import { ProductoColumns } from '@/data/ColumnasProducto';
import CatalogosCard from '@/components/CatalogosCard.vue';
import { useItemLoading } from '@/composables/loadingItem';
import CatalogosContainer from '@/components/CatalogosContainer.vue';
import Pagination from '@/components/Pagination.vue';

const { showToast, ToastStatus } = useToast();
const showModal = ref<boolean>(false);
const productoSeleccionado = ref<Record<string, any> | null>(null);
const {
  isLoading,
  setLoading,
  clearLoading
} = useItemLoading();

const {
    productos,
    paginacion,
    //loading,
    obtenerProductos,
    storeProducto,
    editarProducto,
    eliminarProducto,
    cambiarEstadoProducto 
} = useProducto();

const paginaActual = ref(1);

onMounted(() => {
  obtenerProductos(paginaActual.value);
});

const abrirModal = (producto: Record<string, any> | null = null) => {
  if (producto) {
    productoSeleccionado.value = producto;
  } else {
    productoSeleccionado.value = { visibilidad: 'visible' };
  }
  showModal.value = true;
};

const modalHeader = computed(() => {
  if (productoSeleccionado.value) {
    if (productoSeleccionado.value.id) {
      return 'Editar producto';
    }
  }
  return 'Agregar producto';
});

const handleToggle = async (id: number) => {
  setLoading(id, true);
  try {
    await cambiarEstadoProducto(id);
    await obtenerProductos(paginaActual.value); 
  } finally {
    clearLoading(id);
  }
};

const handleSave = async (data: Record<string, any>) => {
  let id = null;
  
  if (productoSeleccionado.value) {
    if (productoSeleccionado.value.id) {
      id = productoSeleccionado.value.id;
    }
  }

  if (id) {
    setLoading(id, true);
  }
  
  try {
    if (id) {
      await editarProducto(id, data);
    } else {
      await storeProducto(data);
    }
    await obtenerProductos(paginaActual.value); 
  } finally {
    if (id) {
      clearLoading(id);
    }
    showModal.value = false;
    productoSeleccionado.value = null;
  }
};
</script>

<template>
  <CatalogosOptionbar titulo="Productos" texto="Producto" @abrirModal="abrirModal" />
  <GenericModal 
    :header="modalHeader" 
    :campos="camposProducto"
    :show="showModal" 
    :model-value="productoSeleccionado" 
    @accept="handleSave"
    @invalid="showToast({ status: ToastStatus.WARNING, customMessage: $event })"
    @close="() => { showModal = false; productoSeleccionado = null; }" />

    <CatalogosContainer>
      <template #headers>
        <div v-for="col in ProductoColumns" :key="'header-' + col.key" class="flex-1 text-center w-full">
          {{ col.label }}
        </div>
      </template>

      <template #content-cards>
        <CatalogosCard 
        v-for="(producto, index) in productos" 
        :key="producto.id" 
        :item="producto"
        :numero="Number(index) + 1" 
        :columnas="ProductoColumns" 
        :isVisible="producto.visibilidad === 'visible'"
        :is-fetching="isLoading(producto.id)"
        @cambiarEstado="handleToggle" 
        @eliminar="eliminarProducto"
        @editar="abrirModal(producto)" 
      />
      </template>

      <template #pagination>
        <Pagination 
          :pages="paginacion.last_page"
          v-model="paginacion.current_page"
          @update:modelValue="obtenerProductos" />
      </template>
    </CatalogosContainer>
</template>