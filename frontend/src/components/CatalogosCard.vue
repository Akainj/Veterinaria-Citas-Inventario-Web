<script setup lang="ts">
import { ref } from 'vue';
import type { Columna } from '@/interfaces/CardColumn';
import CatalogosCardBotones from './CatalogosCardBotones.vue';
import ModalConfirm from './ModalConfirm.vue';

defineProps<{
    item: Record<string, any>;
    numero: number;
    columnas: Columna[];
    isVisible: boolean;
    isFetching: boolean;
    clickable?: boolean;
}>();

const emits = defineEmits<{
    (e: 'cambiarEstado', id: number): void
    (e: 'editar', id: number): void
    (e: 'eliminar', id: number): void
    (e: 'modalData', id: number): void
}>();

const confirmAction = ref<string | null>('');
const idEliminar = ref<number | null>(null);

const abrirModalConfirm = (id: number) => {
    idEliminar.value = id;
    confirmAction.value = 'delete';
};

const obtenerNombreColumna = (item: Record<string, any>, key: string) => {
    const valor = item[key];

    if (key === 'animal') {
        const animal = item.animal ?? item.raza?.animal;

        if (typeof animal === 'string') return animal;
        if (typeof animal === 'object') return animal?.nombre;

        return '-';
    }
    if (key === 'raza') return item.raza?.nombre ?? '-';
    if (key === 'user') return item.cliente?.user?.nombre ?? '-';

    if(key === 'precio_compra' || key === 'precio_venta') {
        return typeof valor === 'number' ? `$${valor.toFixed(2)}` : '-';
    }

    if (valor === null || valor === undefined) return '-';
    if (typeof valor === 'object' && !Array.isArray(valor)) return valor.nombre;
    return valor;
}

const emitEliminar = () => {
    if(idEliminar.value) {
        emits('eliminar', idEliminar.value);
    }
    confirmAction.value = '';
    idEliminar.value = null;
};
</script>

<template>
    <ModalConfirm :action="confirmAction !== '' ? 'delete' : ''" 
    @confirm="emitEliminar"
    @close="confirmAction = ''"
    />
    <div class="flex items-center">
        <div v-if="isFetching"
            class="flex items-center w-full h-16 rounded-md shadow-sm overflow-hidden bg-linear-to-r from-[#f3f4f6] to-[#e5e7eb] animate-pulse">
            <div class="flex justify-center items-center h-full w-16 bg-gray-300 rounded animate-pulse"></div>
            <div class="flex flex-1 px-5 h-full items-center space-x-4">
                <div v-for="c in columnas" :key="'skel-' + c.key" class="flex-1 h-6 bg-gray-300 rounded animate-pulse">
                </div>
            </div>
        </div>
        <div v-else class="flex items-center w-full h-16 rounded-md shadow-sm overflow-hidden"
            :class="[
                isVisible ? 'bg-[#fcf7f2] text-[#523013]' : 'bg-[#fcf7f290] text-[#523013b2]',
                clickable ? 'hover:scale-97 hover:cursor-pointer' : ''
            ]"
            @click="clickable ? emits('modalData', item.id) : null">
            <div class="flex justify-center items-center h-full w-16 font-extrabold text-sm"
                :class="isVisible ? 'bg-[#dc7474] text-[#fcf7f2]' : 'bg-[#812c8fb2] text-[#fcf7f290]'">
                {{ numero }}
            </div>

            <div class="flex flex-1 px-5 h-full items-center">
                <div v-for="c in columnas" :key="c.key"
                    class="flex-1 flex justify-center font-extrabold text-sm text-center">
                    <template v-if="c.key === 'opciones'">
                        <div @click.stop>
                        <CatalogosCardBotones :isVisible="isVisible" :id="item.id" @editar="emits('editar', item.id)"
                            @modal-confirm="abrirModalConfirm(item.id)"
                            @cambiar-estado="emits('cambiarEstado', item.id)" />
                        </div>
                    </template>
                    <template v-else>
                        <span class="whitespace-normal wrap-break-words px2">
                            {{ obtenerNombreColumna(item, c.key) }}
                        </span>
                    </template>
                </div>
            </div>
        </div>
    </div>
</template>