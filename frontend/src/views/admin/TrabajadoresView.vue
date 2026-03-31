<script setup lang="ts">
import { onMounted, ref, watch } from 'vue';
import { useToast } from '@/composables/useToast';
import { useTrabajador } from '@/composables/useTrabajador';
import CatalogosOptionbar from '@/components/CatalogosOptionbar.vue';
import GenericModal from '@/components/modals/GenericModal.vue';
import UsersContainer from '@/components/UsersContainer.vue';
import { camposTrabajador } from '@/data/CamposTrabajador';
import { ColumnasTrabajador } from '@/data/ColumnasTrabajador';
import UserCards from '@/components/UserCards.vue';
import { useItemLoading } from '@/composables/loadingItem';
import Pagination from '@/components/Pagination.vue';

const { showToast, ToastStatus } = useToast();
const showModal = ref<boolean>(false);
const trabajadorSeleccionado = ref<Record<string, any> | null>(null);

//const trabajadoresOcultos = ref<number[]>([]);

const {
    trabajadores,
    paginacion,
    obtenerTrabajadores,
    //actualizarTrabajador,
    crearTrabajador,
    //desactivarTrabajador 
} = useTrabajador();

const {
    isLoading,
    //setLoading,
    //clearLoading
} = useItemLoading();

onMounted(() => {
    obtenerTrabajadores();
    console.log('trabajadores: ' + trabajadores.value);
});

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
        //await actualizarTrabajador(id, data);
    } else {
        const payloadNuevoTrabajador = { ...data, horarios: [1] };
        await crearTrabajador(payloadNuevoTrabajador);
    }
    showModal.value = false;
    trabajadorSeleccionado.value = null;
};

/*
const handleDelete = async (id: number) => {
    trabajadoresOcultos.value.push(id);
    
    await desactivarTrabajador(id);
    
    showToast({ status: ToastStatus.STATUS_CHANGED, customMessage: 'Trabajador eliminado' });
};
*/

const calculatedPage = ref(1);

watch(trabajadores, () => {
    calculatedPage.value = paginacion.value.current_page;
});
</script>

<template>
    <CatalogosOptionbar titulo="Trabajadores" texto="Trabajador" @abrirModal="abrirModal" />

    <GenericModal 
        :header="trabajadorSeleccionado?.id ? 'Editar trabajador' : 'Agregar trabajador'" 
        :campos="camposTrabajador" :show="showModal" :model-value="trabajadorSeleccionado" 
        @accept="handleSave" @invalid="showToast({ status: ToastStatus.WARNING, customMessage: $event })"
        @close="() => { showModal = false; trabajadorSeleccionado = null; }" 
    />

    <UsersContainer>
        <template #headers>
            <div v-for="col in ColumnasTrabajador" :key="'header-' + col.key" class="flex-1 text-center w-full">
            {{ col.label }}
            </div>
        </template>

        <template #content-cards>
            <UserCards v-for="(trabajador, index) in trabajadores" :key="trabajador.id" :item="trabajador" 
                :numero="((calculatedPage - 1) * paginacion.per_page) + Number(index) + 1"
                :columnas="ColumnasTrabajador" :estado="trabajador.usuario?.estado" :is-fetching="isLoading(trabajador.id)"
                :view="'trabajadores'"/>
        </template>

        <template #pagination>
            <Pagination 
            :pages="paginacion.last_page"
            v-model="paginacion.current_page"
            @update:modelValue="obtenerTrabajadores" />
        </template>
    </UsersContainer>
</template>