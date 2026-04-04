<script setup lang="ts">
import { ref, watch } from 'vue';
import draggable from 'vuedraggable';

const props = defineProps<{
    show: boolean;
    nombreTrabajador: string;
    todosLosHorarios: {
        id: number;
        inicio_hora: string;
        final_hora: string;
    }[];
    horariosDelTrabajador: {
        id: number;
        inicio_hora: string;
        final_hora: string;
        asignado: string;
    }[];
}>();

const emit = defineEmits<{
    (e: 'close'): void;
    (e: 'accept', ids: number[]): void;
}>();

const isActive = ref(false);

const noAsignados = ref<{ id: number; inicio_hora: string; final_hora: string }[]>([]);
const asignados   = ref<{ id: number; inicio_hora: string; final_hora: string }[]>([]);

watch(() => props.show, (nuevoValor) => {
    isActive.value = nuevoValor;

    if (!nuevoValor) return;

    const idsAsignados = props.horariosDelTrabajador
        .filter(h => h.asignado === 'asignado')
        .map(h => h.id);

    asignados.value = props.todosLosHorarios.filter(h =>
        idsAsignados.includes(h.id)
    );

    noAsignados.value = props.todosLosHorarios.filter(h =>
        !idsAsignados.includes(h.id)
    );
});

const cerrar = () => {
    isActive.value = false;
    setTimeout(() => emit('close'), 300);
};

const guardar = () => {
    const idsAsignados = asignados.value.map(h => h.id);
    emit('accept', idsAsignados);
    cerrar();
};
</script>

<template>
    <!-- Fondo oscuro -->
    <Transition name="fade">
        <div v-if="isActive"
            class="fixed inset-0 bg-black/50 z-[998] backdrop-blur-sm"
            @click="cerrar">
        </div>
    </Transition>

    <!-- Caja del modal -->
    <Transition name="slide-up">
        <div v-if="isActive"
            class="fixed z-[999] top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2
                   w-[95%] max-w-[960px] max-h-[90vh] bg-[#e2d2c4] rounded-[20px] p-6
                   shadow-[0_20px_60px_rgba(0,0,0,0.3)] flex flex-col">

            <!-- Título -->
             <div class="flex justify-center items-center w-full mb-6">
                <h2 class="text-2xl font-extrabold text-[#523013]">
                    Asignar Horarios - <span class="text-[#523013b2]">{{ nombreTrabajador }}</span>
                </h2>
            </div>

            <!-- Las dos columnas -->
            <div class="flex gap-4 flex-1 min-h-0">

                <!-- ── Columna izquierda: NO ASIGNADOS ── -->
                <div class="flex-1 flex flex-col min-h-0">
                    <h3 class="font-extrabold text-[#523013] text-center mb-2">
                        No Asignados
                    </h3>

                    <!-- Zona scrolleable -->
                    <div class="bg-[#fcf7f2] rounded-[20px] p-3 flex-1 overflow-y-auto">
                        <draggable
                            v-model="noAsignados"
                            group="horarios"
                            item-key="id"
                            class="grid grid-cols-2 gap-2 min-h-[120px]"
                            ghost-class="opacity-40">

                            <template #item="{ element }">
                                <div class="bg-[#e2d2c4] text-[#523013] font-extrabold
                                            py-3 px-2 rounded-md cursor-grab text-center text-sm
                                            shadow-sm select-none
                                            hover:shadow-md transition-shadow duration-200
                                            active:cursor-grabbing">
                                    {{ element.inicio_hora }} - {{ element.final_hora }}
                                </div>
                            </template>

                            <template #footer>
                                <div v-if="noAsignados.length === 0"
                                    class="col-span-2 text-[#523013a4] text-center font-bold text-sm py-6">
                                    Sin horarios disponibles
                                </div>
                            </template>
                        </draggable>
                    </div>
                </div>

                <!-- Flecha del centro -->
                <div class="flex items-center justify-center text-[#523013a4] text-lg font-bold flex-shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-left-right-icon lucide-arrow-left-right"><path d="M8 3 4 7l4 4"/><path d="M4 7h16"/><path d="m16 21 4-4-4-4"/><path d="M20 17H4"/></svg>
                </div>

                <!-- ── Columna derecha: ASIGNADOS ── -->
                <div class="flex-1 flex flex-col min-h-0">
                    <h3 class="font-extrabold text-[#812c8f] text-center mb-2">
                        Asignados
                    </h3>

                    <div class="bg-[#fcf7f2] rounded-[20px] p-3 flex-1 overflow-y-auto">
                        <draggable
                            v-model="asignados"
                            group="horarios"
                            item-key="id"
                            class="grid grid-cols-2 gap-2 min-h-[120px]"
                            ghost-class="opacity-40">

                            <template #item="{ element }">
                                <div class="bg-[#812c8f] text-white font-extrabold
                                            py-3 px-2 rounded-md cursor-grab text-center text-sm
                                            shadow-sm select-none
                                            hover:shadow-md transition-shadow duration-200
                                            active:cursor-grabbing">
                                    {{ element.inicio_hora }} - {{ element.final_hora }}
                                </div>
                            </template>

                            <template #footer>
                                <div v-if="asignados.length === 0"
                                    class="col-span-2 text-[#812c8f] text-center font-bold text-sm py-6
                                           border-2 border-dashed border-[#812c8f50] rounded-md h-full">
                                    Arrastra aquí para asignar
                                </div>
                            </template>
                        </draggable>
                    </div>
                </div>
            </div>

            <!-- Botones -->
            <div class="flex gap-4 mt-6 pt-4 border-t-2 border-[#a07a58] flex-shrink-0">
                <button
                    class="flex-1 py-3 font-extrabold rounded-md cursor-pointer
                           bg-[#fcf7f2] text-[#b51f1f]
                           hover:bg-[#b51f1f] hover:text-[#fcf7f2]
                           transition-all duration-200 hover:scale-105 hover:shadow-xl"
                    @click="cerrar">
                    Cerrar
                </button>
                <button
                    class="flex-1 py-3 font-extrabold rounded-md cursor-pointer
                           bg-[#fcf7f2] text-[#812c8f]
                           hover:bg-[#812c8f] hover:text-[#fcf7f2]
                           transition-all duration-200 hover:scale-105 hover:shadow-xl"
                    @click="guardar">
                    Aceptar
                </button>
            </div>
        </div>
    </Transition>
</template>

<style scoped>
.fade-enter-active,
.fade-leave-active {
    transition: opacity 0.3s ease;
}
.fade-enter-from,
.fade-leave-to {
    opacity: 0;
}

.slide-up-enter-active,
.slide-up-leave-active {
    transition: all 0.3s ease;
}
.slide-up-enter-from,
.slide-up-leave-to {
    opacity: 0;
    transform: translate(-50%, -45%);
}
</style>