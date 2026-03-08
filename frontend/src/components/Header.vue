<script setup lang="ts">
defineProps<
    {
        titulo: string;
    }
>();
</script>

<template>
    <h1 class="w-full bg-[#523013] rounded-[5px] flex justify-between items-center text-[#fce9d8]">
        {{ titulo }}
    </h1>
</template>
