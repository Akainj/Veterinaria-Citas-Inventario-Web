<script setup lang="ts">
const emit = defineEmits<{
    (e: 'abrirModal'): void
}>();
defineProps<{
    texto?: string
}>();
</script>

<template>
    <button @click="emit('abrirModal')" class="btn-optionbar flex items-center border-2 bg-[#fcf7f2] text-[#dc7474] border-[#fcf7f2] w-1/4 gap-2 px-5 py-2 rounded-md justify-center font-extrabold text-xl cursor-pointer shadow-2xs">
            Agregar {{ texto }} 
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-plus-icon lucide-plus "><path d="M5 12h14"/><path d="M12 5v14"/></svg>
    </button>
</template>