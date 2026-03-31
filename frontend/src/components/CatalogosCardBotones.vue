<script setup lang="ts">
defineProps<{
    isVisible: boolean,
    id: number
}>();

const emits = defineEmits<{
    (e: 'cambiarEstado', id: number): void;
    (e: 'editar', id: number): void;
    (e: 'eliminar', id: number): void;
}>();
</script>

<template>
    <div class="flex items-center justify-center ">
        <button 
        @click="emits('cambiarEstado', id)"
        class="btn-cambiar-estado items-center justify-center text-center w-1/2 py-3 px-3 rounded-l-md cursor-pointer"
        :class="isVisible ? 'bg-[#fcf7f2]  text-[#dc7474] hover:bg-[#dc7474] hover:text-[#fcf7f2]' : 'bg-[#fcf7f200]  text-[#dc7474cd] hover:bg-[#dc7474cd] hover:text-[#fcf7f2]'">
            <svg v-if="isVisible" xmlns="http://www.w3.org/2000/svg" width="35" height="35" viewBox="0 0 24 24"
                fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"
                class="lucide lucide-eye-icon lucide-eye">
                <path
                    d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0" />
                <circle cx="12" cy="12" r="3" />
            </svg>
            <svg v-else xmlns="http://www.w3.org/2000/svg" width="35" height="35" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                class="lucide lucide-eye-closed-icon lucide-eye-closed">
                <path d="m15 18-.722-3.25" />
                <path d="M2 8a10.645 10.645 0 0 0 20 0" />
                <path d="m20 15-1.726-2.05" />
                <path d="m4 15 1.726-2.05" />
                <path d="m9 18 .722-3.25" />
            </svg>
        </button>
        <button 
        @click="emits('editar', id)"
        class="btn-editar items-center justify-center text-center w-1/2 py-3 px-3 rounded-none cursor-pointer"
        :class="isVisible ? 'bg-[#fcf7f2]  text-[#812c8f] hover:bg-[#812c8f] hover:text-[#fcf7f2]' : 'bg-[#fcf7f200]  text-[#812c8fb2] hover:bg-[#812c8fb2] hover:text-[#fcf7f2]'">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-6">
                <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
            </svg>
        </button>
        <button
        @click="emits('eliminar', id)" 
        class="btn-eliminar flex items-center justify-center py-3 px-3 rounded-r-md cursor-pointer" 
        :class="isVisible ? 'bg-[#fcf7f2]  text-[#b51f1f] hover:bg-[#b51f1f] hover:text-[#fcf7f2]' : 'bg-[#fcf7f200]  text-[#b51f1fb2] hover:bg-[#b51f1fb2] hover:text-[#fcf7f2]'">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-6">
                <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
            </svg>
        </button>
    </div>
</template>