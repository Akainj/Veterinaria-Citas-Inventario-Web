<script setup>
defineProps({
    texto: String
});
</script>

<template>
    <button class="btn-void flex items-center gap-1 rounded-md px-4 py-2 border-2 font-extrabold cursor-pointer"> 
        <span class="px-1">{{ texto }}</span>
        <slot name="icono"></slot>
    </button>
</template>

<style scoped>
@reference "tailwindcss";

.btn-void:hover {
        @apply scale-110 shadow-2xl;
    }
</style>