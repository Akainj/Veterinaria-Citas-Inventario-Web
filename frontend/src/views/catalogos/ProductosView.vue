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

  <div class="content bg-[#52301338] py-2 px-5 mt-2 mb-4 rounded-[20px] pr-2 max-h-[70vh] flex flex-col overflow-hidden">
    <div class="flex items-center justify-center px-6 py-2 w-11/12 h-14 my-2 mr-2 overflow-hidden bg-[#52301300] border-[#fcf7f200] text-[#523013] text-2xl font-extrabold rounded-md shrink-0">
      <div class="flex justify-center items-center h-full w-16 font-extrabold text-lg">
        <span class="text-2xl text-center">#</span>
      </div>
      <div class="flex flex-1 px-5 h-full items-center">
        <div v-for="col in ProductoColumns" :key="'header-' + col.key" class="flex-1 pr-4 text-center w-11/12">
          {{ col.label }}
        </div>
      </div>
    </div>
    <div class="w-1/12"></div>

    <div class="flex flex-col gap-2 overflow-y-auto flex-1 pr-2 pb-2">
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

      <div v-if="productos.length === 0" class="text-center text-[#523013] font-bold mt-10 text-xl">
        No hay productos registrados.
      </div>
    </div>

    <div v-if="paginacion !== null && paginacion.last_page > 1" class="flex items-center justify-center gap-2 py-3 shrink-0">
    </div>
  </div>
</template>