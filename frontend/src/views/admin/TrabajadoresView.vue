<script setup lang="ts">
import { onMounted, ref, watch } from 'vue';
import { useToast } from '@/composables/useToast';
import { useTrabajador } from '@/composables/useTrabajador';
import { useHorario } from '@/composables/useHorario';           // ← nuevo
import CatalogosOptionbar from '@/components/CatalogosOptionbar.vue';
import GenericModal from '@/components/modals/GenericModal.vue';
import ModalHorarios from '@/components/modals/ModalHorarios.vue'; // ← nuevo
import { camposTrabajador } from '@/data/CamposTrabajador';
import { ColumnasTrabajador } from '@/data/ColumnasTrabajador';
import UserCards from '@/components/UserCards.vue';
import { useItemLoading } from '@/composables/loadingItem';
import Pagination from '@/components/Pagination.vue';
import Loader from '@/components/Loader.vue';
import CatalogosContainer from '@/components/CatalogosContainer.vue';

const { showToast, ToastStatus } = useToast();
const showModal = ref<boolean>(false);
const trabajadorSeleccionado = ref<Record<string, any> | null>(null);
const showModalHorarios = ref<boolean>(false);
const trabajadorParaHorarios = ref<any>(null); 
const {
    trabajadores,
    paginacion,
    obtenerTrabajadores,
    actualizarTrabajador,
    crearTrabajador,
    sincronizarHorarios,  
    desactivarTrabajador,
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
    window.setTimeout(() => { loaderState.value = null; }, 800);
});

const cambiarPagina = async (page: number) => {
    loaderState.value = 'loading';
    const success = await obtenerTrabajadores(page);
    loaderState.value = success ? 'success' : 'error';
    window.setTimeout(() => { loaderState.value = null; }, 800);
};

const abrirModal = (trabajador?: Record<string, any>) => {
    if (trabajador) {
        trabajadorSeleccionado.value = {
            id:       trabajador.id,
            nombre:   trabajador.usuario?.nombre,
            telefono: trabajador.usuario?.telefono,
            email:    trabajador.usuario?.email,
        };
    } else {
        trabajadorSeleccionado.value = null;
    }
    showModal.value = true;
};

const handleSave = async (data: Record<string, any>) => {
    let result;
    const id = trabajadorSeleccionado.value?.id;
    if (id) {
        await actualizarTrabajador(id, data);
    } else {
<<<<<<< HEAD
        const payloadNuevoTrabajador = { ...data, horarios: [] };
        await crearTrabajador(payloadNuevoTrabajador);
=======
        loaderState.value = 'loading';
        const payloadNuevoTrabajador = { ...data, horarios: [1] };
        result = await crearTrabajador(payloadNuevoTrabajador);
        loaderState.value = result ? 'success' : 'error';
>>>>>>> 5a9869d36049e50840acf444794bc5a8ef1d52ce
    }
    showModal.value = false;
    trabajadorSeleccionado.value = null;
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
    await sincronizarHorarios(trabajadorParaHorarios.value.id, idsAsignados);
    trabajadorParaHorarios.value = null;
};

const calculatedPage = ref(1);
watch(trabajadores, () => {
    calculatedPage.value = paginacion.value.current_page;
});
</script>

<template>
    <CatalogosOptionbar titulo="Trabajadores" texto="Trabajador" @abrirModal="abrirModal" />
    <GenericModal
        :header="trabajadorSeleccionado?.id ? 'Editar trabajador' : 'Agregar trabajador'"
        :campos="camposTrabajador"
        :show="showModal"
        :model-value="trabajadorSeleccionado"
        @accept="handleSave"
        @invalid="showToast({ status: ToastStatus.WARNING, customMessage: $event })"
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
<<<<<<< HEAD
        :class="loaderState ? '' : 'py-2 px-5'">

        <Transition name="fade-tabla" mode="out-in">

            <div v-if="loaderState != null"
                class="w-full h-full flex justify-center items-center">
                <Loader :state="loaderState" />
            </div>

            <div v-else class="w-full h-full flex flex-col min-h-0">
                <CatalogosContainer>

                    <template #headers>
                        <div v-for="col in ColumnasTrabajador"
                            :key="'header-' + col.key"
                            class="flex-1 text-center w-full">
                            {{ col.label }}
                        </div>
                    </template>

                    <template #content-cards>
                        <UserCards
                            v-for="(trabajador, index) in trabajadores"
                            :key="trabajador.id"
                            :item="trabajador"
                            :numero="((calculatedPage - 1) * paginacion.per_page) + Number(index) + 1"
                            :columnas="ColumnasTrabajador"
                            :estado="trabajador.usuario?.estado"
                            :is-fetching="isLoading(trabajador.id)"
                            :view="'trabajadores'"
                            @asignarHorario="abrirModalHorarios(trabajador)"
                        />
                    </template>

                    <template #pagination>
                        <Pagination
                            :pages="paginacion.last_page"
                            v-model="paginacion.current_page"
                            @update:modelValue="cambiarPagina"
                        />
                    </template>

                </CatalogosContainer>
            </div>
=======
    :class="loaderState ? '': 'py-2 px-5'">
      <Transition name="fade-tabla" mode="out-in">
        <div v-if="loaderState != null" class="w-full h-full flex justify-center items-center">
            <Loader :state="loaderState" />
        </div>
        <div v-else-if="loaderState === null && trabajadores.length === 0" class="w-full h-full flex flex-col justify-center items-center text-[#523013]">
            <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-file-question-mark-icon lucide-file-question-mark"><path d="M6 22a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h8a2.4 2.4 0 0 1 1.704.706l3.588 3.588A2.4 2.4 0 0 1 20 8v12a2 2 0 0 1-2 2z"/><path d="M12 17h.01"/><path d="M9.1 9a3 3 0 0 1 5.82 1c0 2-3 3-3 3"/></svg>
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
                        :view="'trabajadores'"/>
                </template>
>>>>>>> 5a9869d36049e50840acf444794bc5a8ef1d52ce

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
