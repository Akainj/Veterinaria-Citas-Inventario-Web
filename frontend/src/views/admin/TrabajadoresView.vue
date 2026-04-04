<script setup lang="ts">
import { onMounted, ref, watch } from 'vue';
import { useToast } from '@/composables/useToast';
import { useTrabajador } from '@/composables/useTrabajador';
import { useHorario } from '@/composables/useHorario';
import CatalogosOptionbar from '@/components/CatalogosOptionbar.vue';
import GenericModal from '@/components/modals/GenericModal.vue';
import ModalHorarios from '@/components/modals/ModalHorarios.vue';
import { camposTrabajador } from '@/data/CamposTrabajador';
import { ColumnasTrabajador } from '@/data/ColumnasTrabajador';
import UserCards from '@/components/UserCards.vue';
import { useItemLoading } from '@/composables/loadingItem';
import Pagination from '@/components/Pagination.vue';
import Loader from '@/components/Loader.vue';
import CatalogosContainer from '@/components/CatalogosContainer.vue';

const { showToast, ToastStatus } = useToast();

const showModal = ref(false);
const trabajadorSeleccionado = ref<Record<string, any> | null>(null);

const showModalHorarios = ref(false);
const trabajadorParaHorarios = ref<any>(null);

const {
    trabajadores,
    paginacion,
    obtenerTrabajadores,
    actualizarTrabajador,
    crearTrabajador,
    sincronizarHorarios,
} = useTrabajador();

const { horarios, obtenerHorarios } = useHorario();
const { isLoading } = useItemLoading();

const loaderState = ref<string | null>('loading');

onMounted(async () => {
    loaderState.value = 'loading';

    const [success] = await Promise.all([
        obtenerTrabajadores(),
        obtenerHorarios(),
    ]);

    loaderState.value = success ? 'success' : 'error';
    setTimeout(() => loaderState.value = null, 800);
});

const cambiarPagina = async (page: number) => {
    loaderState.value = 'loading';
    const success = await obtenerTrabajadores(page);
    loaderState.value = success ? 'success' : 'error';
    setTimeout(() => loaderState.value = null, 800);
};

const abrirModal = (trabajador?: Record<string, any>) => {
    if (trabajador) {
        trabajadorSeleccionado.value = {
            id: trabajador.id,
            nombre: trabajador.usuario?.nombre,
            telefono: trabajador.usuario?.telefono,
            email: trabajador.usuario?.email,
        };
    } else {
        trabajadorSeleccionado.value = null;
    }
    showModal.value = true;
};

const handleSave = async (data: Record<string, any>) => {

    // Verificar si es editar o crear
    const id = trabajadorSeleccionado.value?.id;

    // Si tiene id es editar
    if (id) {

        // aqui va editar cuando lo implementes
        // await actualizarTrabajador(id, data);

    // Si no tiene id es crear
    } else {

        // Poner el loader en loading
        loaderState.value = 'loading';

        // Armar el payload con horarios vacíos
        const nombre = data.nombre;
        const email = data.email;
        const telefono = data.telefono;

        const payloadNuevoTrabajador = {
            nombre: nombre,
            email: email,
            telefono: telefono,
            horarios: []  // ← array vacío, sin horarios al crear
        };

        // Llamar al composable para crear
        const result = await crearTrabajador(payloadNuevoTrabajador);

        // Si result es true fue exitoso, si no fue error
        if (result) {
            loaderState.value = 'success';
        } else {
            loaderState.value = 'error';
        }
    }

    // Cerrar el modal
    showModal.value = false;

    // Limpiar el trabajador seleccionado
    trabajadorSeleccionado.value = null;

    // Quitar el loader después de 800ms
    window.setTimeout(() => {
        loaderState.value = null;
    }, 800);

};

const abrirModalHorarios = (trabajador: any) => {
    trabajadorParaHorarios.value = trabajador;
    showModalHorarios.value = true;
};

const handleSyncHorarios = async (idsAsignados: number[]) => {
    if (!trabajadorParaHorarios.value) return;
    let result;
    loaderState.value = 'loading';
    result = await sincronizarHorarios(trabajadorParaHorarios.value.id, idsAsignados); 
    trabajadorParaHorarios.value = null;
    loaderState.value = result ? 'success' : 'error';
    window.setTimeout(() => loaderState.value = null, 800);
};

const calculatedPage = ref(1);

watch(trabajadores, () => {
    calculatedPage.value = paginacion.value.current_page;
});
</script>

<template>
    <CatalogosOptionbar titulo="Trabajadores" texto="Trabajador" :advice="false" @abrirModal="abrirModal" 
    :loading="loaderState === null ? false : true"/>

    <GenericModal 
        :header="trabajadorSeleccionado?.id ? 'Editar trabajador' : 'Agregar trabajador'" 
        :campos="camposTrabajador" :show="showModal" :model-value="trabajadorSeleccionado" 
        @accept="handleSave" @invalid="showToast({ status: ToastStatus.WARNING, customMessage: $event })"
        @close="() => { showModal = false; trabajadorSeleccionado = null; }" 
    />

    <ModalHorarios
        :show="showModalHorarios"
        :nombre-trabajador="trabajadorParaHorarios?.usuario?.nombre ?? ''"
        :todos-los-horarios="horarios"
        :horarios-del-trabajador="trabajadorParaHorarios?.horarios ?? []"
        @close="() => { showModalHorarios = false; trabajadorParaHorarios = null; }"
        @accept="handleSyncHorarios"
    />

    <div class="content bg-[#52301338] mt-2 rounded-[20px] h-[80vh] flex flex-col overflow-hidden"
    :class="loaderState ? '': 'py-2 px-5'">
      <Transition name="fade-tabla" mode="out-in">
        <div v-if="loaderState != null" class="w-full h-full flex justify-center items-center">
            <Loader :state="loaderState" />
        </div>
        <div v-else-if="loaderState === null && trabajadores.length === 0" class="w-full h-full flex flex-col justify-center items-center text-[#523013]">
            <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" class="size-6">
                <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 0 0 .75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 0 0-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0 1 12 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 0 1-.673-.38m0 0A2.18 2.18 0 0 1 3 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 0 1 3.413-.387m7.5 0V5.25A2.25 2.25 0 0 0 13.5 3h-3a2.25 2.25 0 0 0-2.25 2.25v.894m7.5 0a48.667 48.667 0 0 0-7.5 0M12 12.75h.008v.008H12v-.008Z" />
            </svg>
            <p class="text-[#523013] text-lg font-extrabold py-2">No se encontraron Trabajadores. Intenta agregar uno.</p>
        </div>
        <div v-else class="w-full h-full flex flex-col min-h-0">
            <CatalogosContainer>
                <template #headers v-if="loaderState === null">
                    <div v-for="col in ColumnasTrabajador" :key="'header-' + col.key" class="flex-1 text-center w-full">
                    {{ col.label }}
                    </div>
                </template>
                
                <template #content-cards>
                    <UserCards v-for="(trabajador, index) in trabajadores" :key="trabajador.id" :item="trabajador" 
                        :numero="((calculatedPage - 1) * paginacion.per_page) + Number(index) + 1"
                        :columnas="ColumnasTrabajador" :estado="trabajador.usuario?.estado" :is-fetching="isLoading(trabajador.id)"
                        :clickable="false"
                        :view="'trabajadores'"
                        @asignar-horario="abrirModalHorarios(trabajador)"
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