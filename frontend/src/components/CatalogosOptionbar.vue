<script setup>
defineProps({
    titulo: String,
    texto: String
})

const emit = defineEmits(['abrirModal']);
</script>

<template>
    <div class="sticky top-0 z-40 bg-[#eddcce] pt-3.5">
        <h1 class="w-full z-50 bg-[#523013] rounded-md px-5 py-3.5 flex justify-start items-center text-[#fcf7f2] text-3xl font-extrabold border-2 border-[#523013]">
                {{ titulo }}
        </h1>
        <div class="option-bar flex items-center justify-center py-2 w-full">
            <form class="w-3/6 mr-auto">
                <input type="text" :placeholder="texto + ' a buscar...'" class="search-bar px-5 py-2 placeholder-[#5230139e] border-2 w-full bg-[#fcf7f2] border-[#fcf7f2] border-b-3 border-b-[#812c8f] text-[#523013] font-extrabold text-xl selection:border-[#fce9d8] rounded-md shadow-2xs hover:scale-102">
            </form>
            <button @click="emit('abrirModal')" class="btn-optionbar flex items-center border-2 bg-[#fcf7f2] text-[#dc7474] border-[#fcf7f2] w-1/4 gap-2 px-5 py-2 rounded-md justify-center font-extrabold text-xl cursor-pointer shadow-2xs">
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

