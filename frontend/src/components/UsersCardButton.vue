<script setup lang="ts">
defineProps<{
    estado: string,
    id: number,
    view?: string
}>();

const emits = defineEmits<{
    (e: 'showMascotas', id: number): void;
    (e: 'asignarHorario', id: number): void;
}>();
</script>

<template>
    <div class="flex items-center justify-center text-base z-50">
        <button v-if="view === 'clientes'"
        @click="emits('showMascotas', id)"
        class="btn-mascotas flex items-center justify-center text-center w-full py-3 px-4 rounded-md cursor-pointer disabled:cursor-not-allowed hover:text-[#fcf7f2] enabled:hover:bg-[#812c8f] disabled:hover:bg-[#812c8fb2]"
        :disabled="estado!='registrado' ? true : false"
        :class="estado==='registrado' ? 'bg-[#fcf7f2]  text-[#812c8f]' : 'bg-[#fcf7f200]  text-[#812c8fb2]'">
                <span class="px-1">Ver mascotas</span>
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-bone-icon lucide-bone"><path d="M17 10c.7-.7 1.69 0 2.5 0a2.5 2.5 0 1 0 0-5 .5.5 0 0 1-.5-.5 2.5 2.5 0 1 0-5 0c0 .81.7 1.8 0 2.5l-7 7c-.7.7-1.69 0-2.5 0a2.5 2.5 0 0 0 0 5c.28 0 .5.22.5.5a2.5 2.5 0 1 0 5 0c0-.81-.7-1.8 0-2.5Z"/></svg>
        </button>
        <button v-else-if="view === 'trabajadores'"
            @click="emits('asignarHorario', id)"
            class="btn-horarios flex items-center justify-center text-center w-full py-3 px-4 rounded-md cursor-pointer disabled:cursor-not-allowed hover:text-[#fcf7f2] enabled:hover:bg-[#812c8f] disabled:hover:bg-[#812c8fb2]"
            :disabled="estado!='registrado' ? true : false"
            :class="estado==='registrado' ? 'bg-[#fcf7f2]  text-[#812c8f]' : 'bg-[#fcf7f200]  text-[#812c8fb2]'">
            <span class="px-1">Asignar horario</span>
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-clock-icon lucide-clock"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
        </button>
    </div>
</template>