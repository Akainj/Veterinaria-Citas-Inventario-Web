<script setup lang="ts">
import { ref } from 'vue';
import { useFetch } from '@vueuse/core';
import { useToast } from '@/composables/useToast';
import { camposAnimal } from '@/data/CamposAnimal';
import GenericModal from '@/components/modals/GenericModal.vue'; 
import CatalogosOptionbar from '@/components/CatalogosOptionbar.vue';
import { AnimalColumns } from '@/data/ColumnasAnimal';
import CatalogosCard from '@/components/CatalogosCard.vue';

const { showToast, ToastStatus, showToastFromCode } = useToast();

const showModal = ref<boolean>(false);
const animalSeleccionado = ref<Record<string,any> | null>(null);
const loading = ref<boolean>(false);

const animales = ref<Record<string, any>[]>([]);

const obtenerAnimales = async() => {
    try {
        //const { response, data } = await useFetch('/api/v1/animal/index', { //ruta real
        const { response, data, isFetching } = await useFetch('http://127.0.0.1:8000/api/v1/animales/index', { // ruta prueba
            headers: {
                'Accept': 'application/json',
            }
        }).get().json();
        loading.value = isFetching.value;
        if (response.value && response.value?.ok) {
            animales.value = data.value;
        } else {
            showToast({ 
                status: ToastStatus.ERROR, 
                customMessage: 'Error de conexión' 
            });
        }
    } catch (e) {
        console.error(e);
        showToast({ 
            status: ToastStatus.ERROR, 
            customMessage: 'Error de conexión' 
        });
    }
}

obtenerAnimales();

const guardarAnimal = async (data: Record<string, any>) => {
    console.log(animalSeleccionado.value);
    try {
        const respuesta = ref<Record<string, any> | null>(null);
        //const { response } = await useFetch('/api/v1/animal/store', { //ruta real

        if(animalSeleccionado.value){
            const { response } = await useFetch('http://127.0.0.1:8000/api/v1/animales/update/' + animalSeleccionado.value.id, { //ruta pruebas
            method: 'PATCH',
            body: JSON.stringify(data),
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            }}).patch().json();
            respuesta.value = response.value;
        }else{
            const { response } = await useFetch('http://127.0.0.1:8000/api/v1/animales/store', { //ruta pruebas
            method: 'POST',
            body: JSON.stringify(data),
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            }
            }).post().json();
            respuesta.value = response.value;
        }
        

        if (respuesta.value) {
            showToastFromCode(respuesta.value.status, 'animal');
            obtenerAnimales();
        } else {
            showToast({ 
                status: ToastStatus.ERROR, 
                customMessage: 'Error de conexión' 
            });
        }
    } catch (e) {
        console.error(e);
        showToast({ 
            status: ToastStatus.ERROR, 
            customMessage: 'Error de conexión' 
        });
    }
}

const alternarVisibilidad = async (id: number) => {
    try {
        const { response } = await useFetch('http://127.0.0.1:8000/api/v1/animales/cambiar-estado/' + id, {
            method: 'PUT',
            headers: {
                'Accept': 'application/json',
            }
        }).put().json();

        if (response.value?.ok) {
            showToast({ status: ToastStatus.STATUS_CHANGED, itemName: 'animal' });
            obtenerAnimales();
        } else {
            showToast({ 
                status: ToastStatus.ERROR, 
                customMessage: 'Error al cambiar estado' 
            });
        }
    } catch (e) {
        console.error(e);
        showToast({ 
            status: ToastStatus.ERROR, 
            customMessage: 'Error de conexión' 
        });
    }
}

const eliminarAnimal = async (id:number) => {
    try{
        const { response, data } = await useFetch('http://127.0.0.1:8000/api/v1/animales/delete/' + id, {
            method: 'DELETE',
            headers: {
                'Accept': 'application/json',
            }
        }).delete().json();

        if (response.value?.ok) {
            showToast({ status: ToastStatus.DELETED, itemName: data.value.nombre });
            obtenerAnimales();
        } else {
            showToast({ 
                status: ToastStatus.ERROR, 
                customMessage: 'Error al eliminar' 
            });
        }
    }catch(e){

    }
};

const abrirModal = (animal?: Record<string, any>) =>{
    if(animal){
        animalSeleccionado.value = animal;
    }else{
        animalSeleccionado.value = null;
    }
    showModal.value = true;
};
</script>

<template>
<CatalogosOptionbar titulo="Animales" texto="Animal" @abrirModal="abrirModal"></CatalogosOptionbar>
<GenericModal 
    :header="animalSeleccionado ? 'Editar animal' : 'Agregar animal'" 
        :campos="camposAnimal" 
        :show="showModal" 
        :model-value="animalSeleccionado"
        @close="showModal = false" 
        @accept="guardarAnimal" 
        @invalid="showToast({ status: ToastStatus.WARNING, customMessage: $event })"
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
            :columnas="AnimalColumns"
            :isVisible="animal.visibilidad === 'visible'"
            :is-fetching="loading"
            @cambiarEstado="alternarVisibilidad"
            @eliminar="eliminarAnimal"
            @editar="abrirModal(animal)"
            />
        </div>
</div>
</template>