<script setup lang="ts">
defineProps({
    titulo: String,
    texto: String,
    advice: Boolean,
    loading: Boolean
});

const emit = defineEmits(['abrirModal']);
</script>

<template>
    <div class="sticky top-0 z-40 bg-[#eddcce]">
        <div class="main-header w-full flex items-center justify-center py-2 px-5 rounded-md bg-[#523013] text-[#fcf7f2]">
            <h1 class="z-50 flex text-start text-xl font-extrabold mr-auto">
                    {{ titulo }}
            </h1>
            <label v-if="advice" class="z-50 flex text-end text-sm font-medium ml-auto px-2">
                Haz click en un registro para ver todos sus datos
            </label>
            <svg v-if="advice" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-info-icon lucide-info text-sm"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/></svg>
        </div>
        <div class="option-bar flex items-center justify-center py-2 w-full">
            <form class="w-3/6 mr-auto">
                <input type="text" :placeholder="texto + ' a buscar...'" class="search-bar px-5 py-2 placeholder-[#5230139e] border-2 w-full bg-[#fcf7f2] border-[#fcf7f2] border-b-3 border-b-[#812c8f] text-[#523013] font-extrabold text-base selection:border-[#fce9d8] rounded-md shadow-2xs hover:scale-102"
                :disabled="loading"
                :class="loading ? 'cursor-wait' : ''">
            </form>
            <button @click="emit('abrirModal')" class="btn-optionbar flex items-center border-2 bg-[#fcf7f2] text-[#dc7474] border-[#fcf7f2] w-1/4 gap-2 px-5 py-2 rounded-md justify-center font-extrabold text-base cursor-pointer shadow-2xs"
            :disabled="loading"
            :class="loading ? 'cursor-wait' : ''">
                Agregar {{ texto }} 
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-plus-icon lucide-plus "><path d="M5 12h14"/><path d="M12 5v14"/></svg>
            </button>
        </div>
    </div>
</template>

<style>
@reference "tailwindcss";

.btn-optionbar:hover {
    @apply scale-105 border-[#dc7474] bg-[#dc7474] text-[#fcf7f2];
}
</style>

