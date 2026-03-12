<script setup lang="ts">
import { ref } from 'vue';
import { useFetch } from '@vueuse/core';
import { useToast } from '@/composables/useToast';
import { camposMascota } from '@/data/CamposMascota';
import GenericModal from '@/components/modals/GenericModal.vue'; 
import CatalogosOptionbar from '@/components/CatalogosOptionbar.vue';
import { MascotaColumns } from '@/data/ColumnasMascota';
import CatalogosCard from '@/components/CatalogosCard.vue';
import { camposAnimal } from '@/data/CamposAnimal';
</script>

<template>
    <CatalogosOptionbar titulo="Mascotas" texto="Mascota"></CatalogosOptionbar>
    <GenericModal :header="'Agregar mascota'" :campos="camposAnimal" :show="showModal" @close="showModal = false"
        @accept="guardarProducto" @invalid="showToast({ status: ToastStatus.WARNING, customMessage: $event })" 
        />

    <div class="content bg-[#52301338] py-2 px-5 mt-2 mb-4 rounded-[20px] pr-2 max-h-[70vh] flex flex-col overflow-hidden">
        <div class="flex items-center justify-center px-6 py-2 w-11/12 h-14 my-2 mr-2 overflow-hidden bg-[#52301300] border-[#fcf7f200] text-[#523013] text-2xl font-extrabold rounded-md shrink-0">
            
            <div class="flex justify-center items-center h-full w-16 font-extrabold text-lg">
                <span class="text-2xl text-center">#</span>
            </div>

            <div class="flex flex-1 px-5 h-full items-center">
                <div v-for="col in AnimalColumns"
                :key="'header-' + col.key"
                class="flex-1 pr-4 text-center w-11/12"
                >
                {{ col.label }}
                </div>
            </div>
        </div>
        <div class="w-1/12"></div>

        <div class="flex flex-col gap-2 overflow-y-auto flex-1 pr-2 pb-2">
            <CatalogosCard
            v-for="(animal, index) in animales"
            :key="animal.id"
            :item="animal"
            :numero="index+1"
            :columnas="MascotaColumns"
            :isVisible="animal.visibilidad === 'visible'"
            :is-fetching="loading"
            @cambiarEstado="alternarVisibilidad"
            />
        </div>
</div>
</template>