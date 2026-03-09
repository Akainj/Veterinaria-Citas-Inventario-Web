<script setup lang="ts">
import { ref } from 'vue';
import { useFetch } from '@vueuse/core';
import GenericModal from '@/components/modals/GenericModal.vue';
import { camposProducto } from '@/data/CamposProducto';
import { useToast } from '../../composables/useToast';
import Header from '@/components/Header.vue';
import CatalogosOptionbar from '@/components/CatalogosOptionbar.vue';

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
    <Header titulo="Productos" />
    <CatalogosOptionbar texto="Producto" @abrirModal="showModal = true"></CatalogosOptionbar>

    <GenericModal :header="'Agregar producto'" :campos="camposProducto" :show="showModal" @close="showModal = false"
        @accept="guardarProducto" @invalid="showToast({ status: ToastStatus.WARNING, customMessage: $event })" />
</template>