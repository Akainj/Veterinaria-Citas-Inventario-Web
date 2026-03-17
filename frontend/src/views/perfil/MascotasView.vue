<script setup lang="ts">
import { ref, onMounted, watch } from 'vue';
import { useFetch } from '@vueuse/core';
import { useToast } from '@/composables/useToast';
import { camposMascota } from '@/data/CamposMascota';
import GenericModal from '@/components/modals/GenericModal.vue'; 
import CatalogosOptionbar from '@/components/CatalogosOptionbar.vue';
import { MascotaColumns } from '@/data/ColumnasMascota';
import CatalogosCard from '@/components/CatalogosCard.vue';
import {useItemLoading} from '@/composables/loadingItem';
import { clear } from 'node:console';
//import { camposAnimal } from '@/data/CamposAnimal';

const camposFormulario = camposMascota;

const { showToast, ToastStatus, showToastFromCode } = useToast();
const {
    isLoading,
    setLoading,
    clearLoading
} = useItemLoading();

const showModal = ref<boolean>(false);
const mascotaSeleccionada = ref<Record<string,any> | null>(null);
const loading = ref<boolean>(false);

const mascotas = ref<Record<string, any>[]>([]);

const { data: animales} = useFetch('http://127.0.0.1:8000/api/v1/animales/index').get().json();
const { data: razas } = useFetch('http://127.0.0.1:8000/api/v1/raza/raza').get().json();
const { data: clientes } = useFetch('http://127.0.0.1:8000/api/v1/mascotas-pruebas/users-clientes').get().json();

const filtrarRazas = (animalId: any) => {
    const campoRaza = camposFormulario.find(c => c.modelKey === 'raza_id');
    if (!campoRaza || !animalId || !razas.value) return;

    const razasFiltradas = (razas.value.data || razas.value).filter((r: any) => r.animal_id == animalId);
    campoRaza.options = razasFiltradas.map((r: any) => ({
        label: r.nombre,
        value: r.id
    }));
};

const obtenerMascotas = async() => {
    loading.value = true;
    try {
        const { response, data } = await useFetch('http://127.0.0.1:8000/api/v1/mascotas-pruebas/', { // ruta prueba
            headers: {
                'Accept': 'application/json',
            }
        }).get().json();
        if (response.value && response.value?.ok) {
            mascotas.value = data.value.map((m: any) => ({
                ...m,
                razaNombre: m.raza?.nombre || '-',
                animalNombre: m.raza?.animal?.nombre || m.animal || '-',
                clienteNombre: m.cliente?.user?.nombre || '-'
            }));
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
    } finally {
        loading.value = false;
    }
}

onMounted(() => {
    obtenerMascotas();
});

watch(animales, (nuevoValor) => {

    console.log("Animales: ", nuevoValor);
    if (!nuevoValor) return;

    const listaAnimales = nuevoValor.data ? nuevoValor.data : nuevoValor;

    const campoAnimal = camposFormulario.find(
        c => c.modelKey === 'animal_id'
    );

    if (campoAnimal) {
        campoAnimal.options = listaAnimales.map((a:any)=>({
            label: a.nombre,
            value: a.id
        })); 
    }
});

watch(razas, (nuevoValor) => {
    if(mascotaSeleccionada.value?.animal_id) filtrarRazas(mascotaSeleccionada.value.animal_id);

    if (!nuevoValor) return;
    const razasArray = nuevoValor?.data || nuevoValor || [];
    const campoRaza = camposFormulario.find(c => c.modelKey === 'raza_id');
    if (campoRaza) {
        campoRaza.options = razasArray.map((r:any)=>({ label: r.nombre, value: r.id }));
    }
});

watch(clientes, (nuevoValor) => {

    console.log("Clientes: ", nuevoValor);
    if (!nuevoValor) return;

    const campoClientes = camposFormulario.find(
        c => c.modelKey === 'cliente_id'
    );

    if (campoClientes) {
        campoClientes.options = nuevoValor.map((c:any)=>({
            label: c.user?.nombre,
            value: c.id
        }));
    }

});

watch(() => mascotaSeleccionada.value?.animal_id, (nuevoAnimalId, viejoAnimalId) => {    
    //console.log("el watch si watcha");
    filtrarRazas(nuevoAnimalId);
    if (viejoAnimalId !== undefined && viejoAnimalId !== nuevoAnimalId && mascotaSeleccionada.value) {
        mascotaSeleccionada.value.raza_id = null;
    }
});

const guardarMascota = async (data: Record<string, any>) => {
    console.log("Datos a guardar: ", data);
    loading.value = true;
    try {
        const isEdit = mascotaSeleccionada.value && mascotaSeleccionada.value.id;

        let urlFetch = '';
        let methodFetch = '';
        
        if(isEdit) {
            urlFetch = 'http://127.0.0.1:8000/api/v1/mascotas-pruebas/' + mascotaSeleccionada.value?.id;
            methodFetch = 'PUT';
        } else {
            urlFetch = 'http://127.0.0.1:8000/api/v1/mascotas-pruebas/';
            methodFetch = 'POST';
        }

        const { response } = await useFetch(urlFetch, {
            method: methodFetch,
            body: JSON.stringify(data),
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            }
        }).json();
        
        if (response.value?.ok) {
            showToastFromCode(response.value.status, 'mascota');
            obtenerMascotas();
            showModal.value = false;
        } else {
            showToast({ 
                status: ToastStatus.ERROR, 
                customMessage: 'Error al guardar' 
            });
        }
    } catch (e) {
        console.error(e);
        showToast({ 
            status: ToastStatus.ERROR, 
            customMessage: 'Error de conexión' 
        });
    }finally{
        loading.value = false;
    }
}

const alternarVisibilidad = async (id: number) => {
    loading.value = true;
    try {
        setLoading(id, true);
        const { response } = await useFetch('http://127.0.0.1:8000/api/v1/mascotas-pruebas/cambiar-estado/' + id, {
            method: 'PUT',
            headers: {
                'Accept': 'application/json',
            }
        }).put().json();

        if (response.value?.ok) {
            showToast({ status: ToastStatus.STATUS_CHANGED, itemName: 'mascotas' });
            await obtenerMascotas();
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
    }finally{
        clearLoading(id);
        loading.value = false;
    }
}

const eliminarMascota = async (id:number) => {
    loading.value = true;
    try{
        const { response, data } = await useFetch('http://127.0.0.1:8000/api/v1/mascotas-pruebas/' + id, {
            method: 'DELETE',
            headers: {
                'Accept': 'application/json',
            }
        }).json();

        if (response.value?.ok) {
            showToast({ status: ToastStatus.DELETED, itemName: data.value.nombre });
            await obtenerMascotas();
        } else {
            showToast({ 
                status: ToastStatus.ERROR, 
                customMessage: 'Error al eliminar' 
            });
        }
    }catch(e){
        showToast({ 
                status: ToastStatus.ERROR, 
                customMessage: 'Error de conexión' 
            });
    }finally{
        loading.value = false;
    }
};

const abrirModal = (mascota?: Record<string, any>) =>{
    if(mascota){
        mascotaSeleccionada.value = {...mascota};

        Object.assign(mascotaSeleccionada.value, mascota); 

        const animalId = mascota.raza?.animal?.id || mascota.raza?.animal_id;
        if(animalId) {
            mascotaSeleccionada.value.animal_id = animalId;
            filtrarRazas(animalId);

            // asignar raza si no hay
            if(!mascotaSeleccionada.value.raza_id){
                const campoRaza = camposFormulario.find(c => c.modelKey === 'raza_id');
                if(campoRaza?.options?.length) mascotaSeleccionada.value.raza_id = campoRaza.options[0].value;
            }
        }
    } else {
        mascotaSeleccionada.value = {};
    }
    showModal.value = true;
};
</script>

<template>
    <CatalogosOptionbar titulo="Mascotas" texto="Mascota" @abrirModal="abrirModal"></CatalogosOptionbar>
    <GenericModal 
    :header="'Agregar mascota'" 
    :campos="camposFormulario" 
    :show="showModal" 
    v-model="mascotaSeleccionada" 
    @close="showModal = false"
    @accept="guardarMascota" 
    @invalid="showToast({ status: ToastStatus.WARNING, customMessage: $event })" 
    />

    <div class="content bg-[#52301338] py-2 px-5 mt-2 mb-4 rounded-[20px] pr-2 max-h-[70vh] flex flex-col overflow-hidden">
        <div class="flex items-center w-full pr-2">
    
            <div class="flex items-center w-11/12 h-14 my-2 mr-2 bg-[#52301300] text-[#523013] text-2xl font-extrabold shrink-0">
                
                <div class="flex justify-center items-center h-full w-16">
                    <span class="text-2xl text-center">#</span>
                </div>

                <div class="flex flex-1 px-5 h-full items-center">
                    
                    <div v-for="col in MascotaColumns" :key="'header-' + col.key" class="flex-1 text-center text-2xl">
                        {{ col.label }}
                    </div>
                    
                </div>
            </div>
        <div class="w-1/12"></div>
        </div>

        <div class="w-1/12"></div>

        <div class="flex flex-col gap-2 overflow-y-auto flex-1 pr-2 pb-2">
            <CatalogosCard
            v-for="(mascota, index) in mascotas"
            :key="mascota.id"
            :item="mascota"
            :numero="index+1"
            :columnas="MascotaColumns"
            :isVisible="mascota.visibilidad === 'visible'"
            :is-fetching="isLoading(mascota.id)"
            @cambiarEstado="alternarVisibilidad"
            @eliminar="eliminarMascota"
            @editar="abrirModal(mascota)"
            />
        </div>
</div>
</template>