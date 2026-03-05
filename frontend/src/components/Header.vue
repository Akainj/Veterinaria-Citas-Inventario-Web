<script setup lang="ts">

defineProps<
    {
        titulo: string;
    }
>();
</script>

<template>
    <h1 class="w-full bg-[#583500] rounded-[10px] flex justify-between items-center">
        {{ titulo }}
    </h1>
</template>
