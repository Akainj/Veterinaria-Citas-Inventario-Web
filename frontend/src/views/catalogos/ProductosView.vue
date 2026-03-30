<script setup lang="ts">
import { ref } from 'vue';
import { useFetch } from '@vueuse/core';
import GenericModal from '@/components/modals/GenericModal.vue';
import { camposProducto } from '@/data/CamposProducto';
import { useToast } from '../../composables/useToast';
import CatalogosOptionbar from '@/components/CatalogosOptionbar.vue';
// import ProductosCard from '@/components/modals/ProductosCard.vue';

const { showToast, ToastStatus, showToastFromCode } = useToast();

const showModal = ref(false);

const guardarProducto = async (data: Record<string, any>) => {
    try{
        const { response } = await useFetch('/api/v1/producto/store', {
            method: 'POST',
            body: JSON.stringify(data),
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            }
        });

        if (response.value) {
            showToastFromCode(response.value.status, 'producto');
        } else {
            showToast({ 
                status: ToastStatus.ERROR, 
                customMessage: 'Error de conexión' 
            });
        }

    }catch(e){
        console.error(e);
        showToast({ 
            status: ToastStatus.ERROR, 
            customMessage: 'Error de conexión' 
        });
    }
};

</script>

<template>
    <CatalogosOptionbar titulo="Productos" texto="Producto" @abrirModal="showModal = true" />
    
    <GenericModal :header="'Agregar producto'" :campos="camposProducto" :show="showModal" @close="showModal = false"
        @accept="guardarProducto" @invalid="showToast({ status: ToastStatus.WARNING, customMessage: $event })" 
        />

    <div class="content bg-[#52301338] py-2 px-5 mt-2 mb-4 rounded-[20px] pr-2 min-h-[70vh] flex flex-col overflow-hidden">
        <div class="grid grid-cols-3 grid-rows-5 items-center justify-center px-6 py-2 w-11/12 h-14 my-2 mr-2 overflow-hidden bg-[#52301300] border-[#fcf7f200] text-[#523013] text-2xl font-extrabold rounded-md shrink-0">
            
            
        <div class="flex items-center justify-center px-6 py-2 w-11/12 h-14 my-2 mr-2 overflow-hidden bg-[#52301300] border-[#fcf7f200] text-[#523013] text-2xl font-extrabold rounded-md shrink-0">

           <div class="flex flex-row w-full justify-between text-2xl text-center px-4">
                <span>#</span> 
                <span>Nombre</span>
                <span>Marca</span> 
                <span>Stock</span> 
                <span>PrecioCompra</span>
                <span>PrecioVenta</span>
                <span>Cantidad</span>
            </div>

            <div class="flex flex-1 px-5 h-full items-center">
                
            </div>
        </div>
    </div>
    </div>
</template>