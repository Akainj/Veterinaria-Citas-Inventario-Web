<script setup lang="ts">
import type { Columna } from '@/interfaces/CardColumn';
import UsersCardButton from './UsersCardButton.vue';

defineProps<{
    item: Record<string, any>;
    numero: number;
    columnas: Columna[];
    estado: string;
    isFetching: boolean;
    view?: string;
    clickable?: boolean;
}>();

const emits = defineEmits<{
    (e: 'asignarHorario', id: number): void;
    (e: 'showMascotas', id: number): void;
    (e: 'modalData', id: number): void;
}>();

const obtenerNombreColumna = (item: Record<string, any>, key: string) => {
    const valor = item[key];

    if (key === 'nombre') {
        const user = item.user || item.usuario;

        if (typeof user === 'string') return user;
        if (typeof user === 'object') return user?.nombre;

        return '-';
    }
    if (key === 'telefono') return (item.user?.telefono || item.usuario?.telefono) ?? '-';
    if (key === 'email') return (item.user?.email || item.usuario?.email) ?? '-';
    if (key === 'estado') return (item.user?.estado || item.usuario?.estado) ?? '-';

    if (valor === null || valor === undefined) return '-';
    if (typeof valor === 'object' && !Array.isArray(valor)) return valor.nombre;
    return valor;
}
</script>

<template>
    <div class="flex items-center">
        <div v-if="isFetching"
            class="flex items-center w-full h-14 my-2 rounded-md mr-2 shadow-sm overflow-hidden bg-gradient-to-r from-[#f3f4f6] to-[#e5e7eb] animate-pulse">
            <div class="flex justify-center items-center h-full w-16 bg-gray-300 rounded animate-pulse"></div>
            <div class="flex flex-1 px-5 h-full items-center space-x-4">
                <div v-for="c in columnas" :key="'skel-' + c.key" class="flex-1 h-6 bg-gray-300 rounded animate-pulse">
                </div>
            </div>
        </div>
        <div v-else class="flex items-center w-full h-16 rounded-md shadow-sm overflow-hidden"
            :class="[
                estado === 'registrado' ? 'bg-[#fcf7f2] text-[#523013]' : 'bg-[#fcf7f290] text-[#523013b2]',
                clickable ? 'hover:scale-97 hover:cursor-pointer' : ''
            ]"
            @click="clickable ? $emit('modalData', item.id) : null"
            >

            <div class="flex justify-center items-center h-full w-16 font-extrabold text-base"
                :class="estado==='registrado' ? 'bg-[#dc7474] text-[#fcf7f2]' : 'bg-[#812c8fb2] text-[#fcf7f290]'">
                {{ numero }}
            </div>

            <div class="flex flex-1 px-5 h-full items-center">
                <div v-for="c in columnas" :key="c.key"
                    class="flex-1 flex justify-center font-extrabold text-base text-center min-w-0 px-2">
                    <template v-if="c.key === 'opciones'">
                        <div @click.stop>
                        <UsersCardButton :id="item.id" :estado="estado" :view="view" 
                            @showMascotas="$emit('showMascotas', item.id)"
                            @asignarHorario="$emit('asignarHorario', item.id)" />
                        </div>
                    </template>
                    <template v-else>
                        <span class="whitespace-normal break-words truncate px2">
                            {{ obtenerNombreColumna(item, c.key) }}
                        </span>
                    </template>
                </div>
            </div>
        </div>
    </div>
</template>