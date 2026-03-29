<script setup lang="ts">
import { onMounted, ref } from 'vue';
import { useToast } from '@/composables/useToast';
import { useTrabajador } from '@/composables/useTrabajador';
import CatalogosOptionbar from '@/components/CatalogosOptionbar.vue';
import GenericModal from '@/components/modals/GenericModal.vue';

const { showToast, ToastStatus } = useToast();
const showModal = ref<boolean>(false);
const trabajadorSeleccionado = ref<Record<string, any> | null>(null);

const trabajadoresOcultos = ref<number[]>([]);

const {
    trabajadores,
    obtenerTrabajadores,
    actualizarTrabajador,
    crearTrabajador,
    desactivarTrabajador 
} = useTrabajador();

onMounted(() => {
    obtenerTrabajadores();
});

const camposTrabajador = [
    { name: 'nombre', modelKey: 'nombre', label: 'Nombre', type: 'text' },
    { name: 'telefono', modelKey: 'telefono', label: 'Teléfono', type: 'text' },
    { name: 'email', modelKey: 'email', label: 'Correo Electrónico', type: 'email' }
] as any[];

const abrirModal = (trabajador?: Record<string, any>) => {
    if (trabajador) {
        trabajadorSeleccionado.value = {
            id: trabajador.id,
            nombre: trabajador.usuario?.nombre,
            telefono: trabajador.usuario?.telefono,
            email: trabajador.usuario?.email
        };
    } else {
        trabajadorSeleccionado.value = null;
    }
    showModal.value = true;
};

const handleSave = async (data: Record<string, any>) => {
    const id = trabajadorSeleccionado.value?.id;
    if (id) {
        await actualizarTrabajador(id, data);
    } else {
        const payloadNuevoTrabajador = { ...data, horarios: [1] };
        await crearTrabajador(payloadNuevoTrabajador);
    }
    showModal.value = false;
    trabajadorSeleccionado.value = null;
};

const handleDelete = async (id: number) => {
    trabajadoresOcultos.value.push(id);
    
    await desactivarTrabajador(id);
    
    showToast({ status: ToastStatus.STATUS_CHANGED, customMessage: 'Trabajador eliminado' });
};
</script>

<template>
    <CatalogosOptionbar titulo="Trabajadores" texto="Trabajador" @abrirModal="abrirModal" />

    <GenericModal 
        :header="trabajadorSeleccionado?.id ? 'Editar trabajador' : 'Agregar trabajador'" 
        :campos="camposTrabajador" :show="showModal" :model-value="trabajadorSeleccionado" 
        @accept="handleSave" @invalid="showToast({ status: ToastStatus.WARNING, customMessage: $event })"
        @close="() => { showModal = false; trabajadorSeleccionado = null; }" 
    />

    <div class="content bg-[#52301338] py-2 px-5 mt-2 mb-4 rounded-[20px] pr-2 max-h-[70vh] flex flex-col overflow-hidden">
        
        <div class="flex items-center justify-center px-6 py-2 w-11/12 h-14 my-2 mr-2 overflow-hidden bg-[#52301300] border-[#fcf7sf200] text-[#523013] text-2xl font-extrabold rounded-md shrink-0">
            <div class="flex justify-center items-center h-full w-16 font-extrabold text-lg"><span class="text-2xl text-center">#</span></div>
            <div class="flex flex-1 px-5 h-full items-center">
                <div class="flex-1 pr-4 text-center w-11/12">Nombre</div>
                <div class="flex-1 pr-4 text-center w-11/12">Correo</div>
                <div class="flex-1 pr-4 text-center w-11/12">Estado</div>
                <div class="flex-1 pr-4 text-center w-11/12">Opciones</div>
            </div>
        </div>
        <div class="w-1/12"></div>

        <div class="flex flex-col gap-2 overflow-y-auto flex-1 pr-2 pb-2">
            <div 
                v-for="(trabajador, index) in trabajadores.filter(t => t.usuario?.estado !== 'removido' && !trabajadoresOcultos.includes(t.id))" 
                :key="trabajador.id" 
                class="flex items-center justify-between w-full"
            >
                
                <div class="flex items-center bg-[#fcf7f2] w-11/12 h-14 rounded-r-[15px] rounded-l-[5px] shadow-sm overflow-hidden">
                    <div class="flex justify-center items-center h-full w-16 font-extrabold text-xl text-white" :class="index % 2 === 0 ? 'bg-[#e57d81]' : 'bg-[#98749e]'">
                        {{ index + 1 }}
                    </div>

                    <div class="flex flex-1 px-5 h-full items-center text-[#744c2c] font-bold text-lg">
                        <div class="flex-1 pr-4 text-center w-11/12 truncate" :title="trabajador.usuario?.nombre">{{ trabajador.usuario?.nombre || 'Sin nombre' }}</div>
                        <div class="flex-1 pr-4 text-center w-11/12 truncate" :title="trabajador.usuario?.email">{{ trabajador.usuario?.email || 'Sin correo' }}</div>
                        <div class="flex-1 pr-4 text-center w-11/12 truncate">{{ trabajador.usuario?.estado || 'Desconocido' }}</div>
                        
                        <div class="flex-1 flex justify-center gap-6">
                            <button @click="abrirModal(trabajador)" class="hover:scale-110 transition-transform text-[#98749e]" title="Editar">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L6.832 19.82a4.5 4.5 0 01-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 011.13-1.897L16.863 4.487zm0 0L19.5 7.125" /></svg>
                            </button>
                            <button @click="handleDelete(trabajador.id)" class="hover:scale-110 transition-transform text-[#e57d81]" title="Eliminar">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" /></svg>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="w-1/12 flex justify-center gap-2 pl-2">
                    <button class="bg-[#fcf7f2] rounded-[20px] w-[50px] h-[45px] flex items-center justify-center text-[#9a6744] shadow-sm hover:scale-105 transition-all" title="Asignar Horarios">
                        <span class="text-xl">🕒</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>