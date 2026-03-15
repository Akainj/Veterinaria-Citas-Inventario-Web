<script setup lang="ts">
import { ref } from 'vue';
import { useFetch } from '@vueuse/core';
import { useToast } from '@/composables/useToast';
import { camposServicios } from '@/data/CamposServicios';
import GenericModal from '@/components/modals/GenericModal.vue'; 
import CatalogosOptionbar from '@/components/CatalogosOptionbar.vue';
import { ServicioColumns } from '@/data/ColumnasServicio';
import CatalogosCard from '@/components/CatalogosCard.vue';

const { showToast, ToastStatus, showToastFromCode } = useToast();

const showModal = ref<boolean>(false);
const servicioSeleccionado = ref<Record<string,any> | null>(null);
const loading = ref<boolean>(false);

const servicios = ref<Record<string, any>[]>([]);

const obtenerServicios = async() => {
    try {
        //const { response, data } = await useFetch('/api/v1/servicio/index', { //ruta real
        const { response, data, isFetching } = await useFetch('http://127.0.0.1:8000/api/v1/servicio/index-prueba', { // ruta prueba
            headers: {
                'Accept': 'application/json',
            }
        }).get().json();
        loading.value = isFetching.value;
        console.log(response)
        if (response.value && response.value?.ok) {
            console.log(response.value.status);
            showToastFromCode(response.value.status, 'servicios');
            servicios.value = data.value;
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

obtenerServicios();

const guardarServicio = async (data: Record<string, any>) => {
    try {
        //const { response } = await useFetch('/api/v1/servicio/store', { //ruta real
        const { response } = await useFetch('http://127.0.0.1:8000/api/v1/servicio/store-prueba', { //ruta pruebas
            method: 'POST',
            body: JSON.stringify(data),
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            }
        });

        if (response.value) {
            console.log(response.value.status);
            showToastFromCode(response.value.status, 'servicio');
            obtenerServicios();
        } else {
            showToast({ 
                status: ToastStatus.ERROR, 
                customMessage: 'Error de conexión' 
            });
        }
    } catch(e) {
        console.error(e);
        showToast({ 
            status: ToastStatus.ERROR, 
            customMessage: 'Error de conexión' 
        });
    }
}

const alternarVisibilidad = (id: number) => {
    const servicio = servicios.value.find(s => s.id === id);
    if(servicio) {
        servicio.visibilidad = servicio.visibilidad === 'visible' ? 'invisible' : 'visible';
    }
}

const abrirModal = (servicio?: Record<string, any>) =>{
    if(servicio){
        servicioSeleccionado.value = servicio;
    }else{
        servicioSeleccionado.value = null;
    }
    showModal.value = true;
};
</script>

<template>
    <CatalogosOptionbar titulo="Servicios" texto="Servicio" @abrirModal="abrirModal"></CatalogosOptionbar>
    <GenericModal 
    :header="servicioSeleccionado ? 'Editar servicio' : 'Agregar servicio'" 
        :campos="camposServicios" 
        :show="showModal" 
        :model-value="servicioSeleccionado"
        @close="showModal = false" 
        @accept="guardarServicio" 
        @invalid="showToast({ status: ToastStatus.WARNING, customMessage: $event })"
        />

    <div class="content bg-[#52301338] py-2 px-5 mt-2 mb-4 rounded-[20px] pr-2 max-h-[70vh] flex flex-col overflow-hidden">
        <div class="flex items-center justify-center px-6 py-2 w-11/12 h-14 my-2 mr-2 overflow-hidden bg-[#52301300] border-[#fcf7f200] text-[#523013] text-2xl font-extrabold rounded-md shrink-0">
            
            <div class="flex justify-center items-center h-full w-16 font-extrabold text-lg">
                <span class="text-2xl text-center">#</span>
            </div>

            <div class="flex flex-1 px-5 h-full items-center">
                <div v-for="col in ServicioColumns"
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
            v-for="(servicio, index) in servicios"
            :key="servicio.id"
            :item="servicio"
            :numero="index+1"
            :columnas="ServicioColumns"
            :isVisible="servicio.visibilidad === 'visible'"
            :is-fetching="loading"
            @cambiarEstado="alternarVisibilidad"
            />
        </div>
    </div>
</template>