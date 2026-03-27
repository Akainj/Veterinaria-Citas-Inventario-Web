<script setup lang="ts">
import { ref, watch } from 'vue';
const props = defineProps < {
    pages: number;
    modelValue: number;
} > ();

const emit = defineEmits < {
    (e: 'update:modelValue', value: number): void
}> ();

const paginaActual = ref < number > (props.modelValue || 1);

watch(() => props.modelValue, (valor) => {
    paginaActual.value = valor;
});

const pagPrevia = () => {
    if (paginaActual.value > 1) {
        paginaActual.value--;
        emit('update:modelValue', paginaActual.value);
    }
};

const pagSiguiente = () => {
    if (paginaActual.value < props.pages) {
        paginaActual.value++;
        emit('update:modelValue', paginaActual.value);
    }
};

</script>

<template>
    <div class="flex items-center gap-2">
        <button @click="pagPrevia" :disabled="paginaActual === 1"
            class="px-2 py-1 rounded bg-gray-200 disabled:bg-gray-400">
            ◀
        </button>

        <div class="px-3 py-1 border rounded bg-white text-center w-12">
            {{ paginaActual }}
        </div>

        <button @click="pagSiguiente" :disabled="paginaActual === props.pages"
            class="px-2 py-1 rounded bg-gray-200 disabled:bg-gray-400">
            ▶
        </button>
    </div>
</template>