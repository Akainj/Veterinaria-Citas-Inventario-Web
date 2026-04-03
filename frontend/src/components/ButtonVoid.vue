<script setup lang="ts">
defineProps({
    texto: String
});
</script>

<template>
    <button class="btn-void flex items-center text-sm gap-1 rounded-md px-4 py-1 border-2 font-extrabold cursor-pointer"> 
        <span class="px-1">{{ texto }}</span>
        <slot name="icono-button">
        </slot>
    </button>
</template>

<style scoped>
@reference "tailwindcss";

.btn-void:hover {
        @apply scale-105 shadow-xl;
    }
</style>