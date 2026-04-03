<script setup lang="ts">
import { onMounted, ref, computed, watch } from 'vue';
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
import Loader from '@/components/Loader.vue';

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

const loaderState = ref<string | null>('loading');

onMounted(async () => {
    loaderState.value = 'loading';
    const success = await obtenerProductos(paginaActual.value);
    loaderState.value = success ? 'success' : 'error';

    window.setTimeout(() => {
        loaderState.value = null;
    }, 800);
});

const cambiarPagina = async (page: number) => {
  loaderState.value = 'loading';
  const success = await obtenerProductos(page);
  loaderState.value = success ? 'success' : 'error';

  window.setTimeout(() => {
      loaderState.value = null;
  }, 800);
}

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
  let result;
  try {
    if (id) {
      await editarProducto(id, data);
    } else {
      loaderState.value = 'loading';
      result = await storeProducto(data);
      result ? loaderState.value = 'success' : loaderState.value = 'error';
    }
    await obtenerProductos(paginaActual.value); 
  } finally {
    if (id) {
      clearLoading(id);
    }
    showModal.value = false;
    productoSeleccionado.value = null;
    window.setTimeout(() => {
      loaderState.value = null;
    }, 800);
  }
};

const handleEliminar = async (id: number) => {
    let result;
    loaderState.value = 'loading';
    setLoading(id, true);
    try {
        result = await eliminarProducto(id);
    } finally {
        clearLoading(id);
        result ? loaderState.value = 'success' : loaderState.value = 'error';
        window.setTimeout(() => {
            loaderState.value = null;
        }, 800);
    }
}

const calculatedPage = ref(1); 

watch(productos, () => {
  calculatedPage.value = paginacion.value.current_page;
});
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

    <div class="content bg-[#52301338] mt-2 rounded-[20px] h-[80vh] flex flex-col overflow-hidden"
    :class="loaderState ? '': 'py-2 px-5'">
        <Transition name="fade-tabla" mode="out-in">
        <div v-if="loaderState != null" class="w-full h-full flex justify-center items-center">
            <Loader :state="loaderState" />
        </div>
        <div v-else-if="loaderState === null && productos.length === 0" class="w-full h-full flex flex-col justify-center items-center text-[#523013]">
            <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-file-question-mark-icon lucide-file-question-mark"><path d="M6 22a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h8a2.4 2.4 0 0 1 1.704.706l3.588 3.588A2.4 2.4 0 0 1 20 8v12a2 2 0 0 1-2 2z"/><path d="M12 17h.01"/><path d="M9.1 9a3 3 0 0 1 5.82 1c0 2-3 3-3 3"/></svg>
            <p class="text-[#523013] text-lg font-extrabold py-2">No se encontraron Productos. Intenta agregar uno.</p>
        </div>
        <div v-else class="w-full h-full flex flex-col min-h-0">
          <CatalogosContainer>
            <template #headers v-if="loaderState === null">
              <div v-for="col in ProductoColumns" :key="'header-' + col.key" class="flex-1 text-center w-full">
                {{ col.label }}
              </div>
            </template>

            <template #content-cards>
              <CatalogosCard 
              v-for="(producto, index) in productos" 
              :key="producto.id" 
              :item="producto"
              :numero="((calculatedPage - 1) * paginacion.per_page) + Number(index) + 1" 
              :columnas="ProductoColumns" 
              :isVisible="producto.visibilidad === 'visible'"
              :is-fetching="isLoading(producto.id)"
              @cambiarEstado="handleToggle" 
              @eliminar="handleEliminar"
              @editar="abrirModal(producto)" 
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