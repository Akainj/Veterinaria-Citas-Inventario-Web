<script setup>
import { ref } from 'vue';

defineProps({
    texto: String,
    isExpanded: Boolean,
    isSelected: Boolean,
    
});

const emit = defineEmits(['select']);
const isDropped = ref(false);
const clicked = () => {
    emit('select'); 
    isDropped.value = !isDropped.value;
}
</script>

<template>
    <button @click="clicked" class="sidebar-item relative group flex flex-row items-center font-extrabold border-[#523013]
    cursor-pointer text-[#523013] hover:text-[#fcf7f2]"
    :class="[
        isExpanded ? 'justify-start px-5 hover:pl-10 py-2' : 'justify-center py-4',
        //isSelected ? 'bg-[#523013] text-[#fce9d8]' : '',
        //isSelected&&isExpanded ? 'px-10' : '',
        isDropped ? 'bg-[#9f4934] text-[#fcf7f2]' : '',
        isDropped&&isExpanded ? 'pr-5 pl-10' : '',
    ]" >
        <slot name="icono"></slot>
        <span v-if="isExpanded" class="px-2 text-sm">{{ texto }}</span>

        <div v-if="isExpanded" class="flex-1 flex justify-end">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" class="size-6"
        :class="isDropped ? 'rotate-180' : 'rotate-0'">
            <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
        </svg>
        </div>

        <div v-if="!isExpanded" 
            class="absolute left-full ml-4 px-5 py-1.5 bg-[#9f4934] text-[#fcf7f2] border-2 border-[#a07a58] text-base rounded-md shadow-lg whitespace-nowrap z-50 pointer-events-none
                    opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 origin-left scale-95 group-hover:scale-100">
            <div class="absolute top-1/2 -left-3.5 -mt-1 w-2.5 h-2.5 bg-[#9f4934] border-2 border-[#a07a58] rounded-full"></div>
            {{ texto }}
        </div>
    </button>

    <div v-show="isDropped && isExpanded" class="flex flex-col transition-all">
            <slot name="sub-items"></slot>
        </div>
</template> 

<style>
@reference "tailwindcss";

.sidebar-item:hover {
    @apply bg-[#dc7474];
}
</style>