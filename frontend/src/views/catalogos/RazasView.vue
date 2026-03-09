<script setup lang="ts">
import TODO from '@/components/TODO.vue';
import { ref, watch } from 'vue';
import { useFetch } from '@vueuse/core';
import { useToast } from '../../composables/useToast';
import { camposRaza } from '@/data/CamposRaza';
import GenericModal from '@/components/modals/GenericModal.vue';
import Header from '@/components/Header.vue';
import CatalogosOptionbar from '@/components/CatalogosOptionbar.vue';

const { showToast, ToastStatus, showToastFromCode } = useToast();

// const razas = ref<any[]>([]);
const showModal = ref<boolean>(false);
const razaSeleccionada = ref<Record<string,any> | null>(null);
const { data: animales } = useFetch('http://localhost:8000/api/v1/animal/index').json();

watch(animales, (nuevoValor) => {

    console.log("Animales: ", nuevoValor);
    if (!nuevoValor) return;

    const campoAnimal = camposRaza.find(
        c => c.modelKey === 'animal_id'
    );

    if (campoAnimal) {
        campoAnimal.options = nuevoValor.data.map((a:any)=>({
            label: a.nombre,
            value: a.id
        }));
    }

});

const guardarRaza = async (data: Record<string, any>) => {

    try{
        const { response } = await useFetch('/api/v1/raza/raza', {
            method: 'POST',
            body: JSON.stringify(data),
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            }
        });

        if (response.value) {
            console.log(response.value.status);
            showToastFromCode(response.value.status, 'raza');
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

const abrirModal = (raza?: Record<string, any>) =>{
    if(raza){
        razaSeleccionada.value = raza;
    }else{
        razaSeleccionada.value = null;
    }
    showModal.value = true;
};
</script>

<template>
    <Header titulo="Razas" />
    <CatalogosOptionbar texto="Raza" @abrirModal="abrirModal"></CatalogosOptionbar>
    <GenericModal 
        :header="razaSeleccionada ? 'Editar raza' : 'Agregar raza'" 
        :campos="camposRaza" 
        :show="showModal" 
        :model-value="razaSeleccionada"
        @close="showModal = false" 
        @accept="guardarRaza" 
        @invalid="showToast({ status: ToastStatus.WARNING, customMessage: $event })"
    />
</template>
