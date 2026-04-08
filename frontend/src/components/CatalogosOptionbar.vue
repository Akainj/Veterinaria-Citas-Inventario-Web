<script setup lang="ts">
import { ref, watch } from 'vue';
import type { CampoForm } from '@/interfaces/CamposForm';

const props = defineProps<{
    titulo: string;
    texto: string;
    advice: boolean;
    loading: boolean;
    modelValue: Record<string, any>;
    campos: CampoForm[];
}>();

const emit = defineEmits(['abrirModal', 'update:modelValue']);

const camposFiltrables = props.campos.filter(c => c.type !== 'password' && c.type !== 'textarea');
const criterioActual = ref<CampoForm>(camposFiltrables[0]);

const filtros = ref({ ...props.modelValue });

const actualizarPadre = () => {
    emit('update:modelValue', { ...filtros.value });
};

const cambiarCriterio = (key: string) => {
    const campo = camposFiltrables.find(c => c.modelKey === key);
    if (campo) {
        criterioActual.value = campo;
        Object.keys(filtros.value).forEach(k => filtros.value[k] = '');
        actualizarPadre();
    }
};

watch(() => props.modelValue, (newVal) => {
    if (JSON.stringify(newVal) !== JSON.stringify(filtros.value)) {
        filtros.value = { ...newVal };
    }
}, { deep: true });

watch(() => props.campos, (newCampos) => {
    if (!newCampos || newCampos.length === 0) return;
    
    const campoFresco = newCampos.find(c => c.modelKey === criterioActual.value.modelKey);
    
    if (campoFresco) {
        criterioActual.value = campoFresco;
    }
}, { deep: true, immediate: true });
</script>

<template>
    <div class="sticky top-0 z-40 bg-[#eddcce]">
        <div class="main-header w-full flex items-center justify-center py-2 px-5 rounded-md bg-[#523013] text-[#fcf7f2]">
            <h1 class="z-50 flex text-start text-xl font-extrabold mr-auto uppercase tracking-tighter">
                {{ titulo }}
            </h1>
            <label v-if="advice" class="z-50 flex text-end text-sm font-medium ml-auto px-2">
                Haz click en un registro para ver todos sus datos
            </label>
            <svg v-if="advice" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-info-icon lucide-info text-sm">
                <circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/>
            </svg>
        </div>

        <div class="option-bar flex items-center justify-center py-2 w-full gap-3">
            
            <div class="flex w-3/6 mr-auto shadow-2xs rounded-md overflow-hidden border-2 border-[#fcf7f2] border-b-3 border-b-[#812c8f] hover:scale-102 transition-transform duration-200">
                <select 
                    :value="criterioActual.modelKey"
                    @change="cambiarCriterio(($event.target as HTMLSelectElement).value)"
                    class="bg-[#523013] text-white pl-4 pr-9 py-2 font-extrabold text-xs outline-none cursor-pointer hover:bg-[#3d240e] transition-colors border-none appearance-none"
                    :disabled="loading"
                >
                    <option v-for="campo in camposFiltrables" :key="campo.modelKey" :value="campo.modelKey">
                        {{ campo.label }}
                    </option>
                </select>

                <div class="flex-1 bg-[#fcf7f2] relative">
                    <select 
                        v-if="criterioActual.type === 'select'"
                        v-model="filtros[criterioActual.modelKey]"
                        @change="actualizarPadre"
                        class="search-bar w-full h-full px-5 py-2 text-[#523013] font-extrabold outline-none bg-transparent appearance-none"
                        :disabled="loading"
                    >
                        <option value="">Cualquier {{ criterioActual.label.toLowerCase() }}...</option>
                        <option v-for="opt in criterioActual.options" :key="opt.value" :value="opt.value">
                            {{ opt.label }}
                        </option>
                    </select>

                    <input 
                        v-else
                        :type="criterioActual.type === 'date' ? 'date' : 'text'"
                        v-model="filtros[criterioActual.modelKey]"
                        @input="actualizarPadre"
                        :placeholder="`Buscar por ${criterioActual.label.toLowerCase()}...`"
                        class="search-bar w-full h-full px-5 py-2 text-[#523013] font-extrabold outline-none bg-transparent placeholder-[#5230139e]"
                        :disabled="loading"
                        :class="loading ? 'cursor-wait' : ''"
                    />
                </div>
            </div>

            <button @click="emit('abrirModal')" 
                class="btn-optionbar flex items-center border-2 bg-[#fcf7f2] text-[#dc7474] border-[#fcf7f2] w-1/4 gap-2 px-5 py-2 rounded-md justify-center font-extrabold text-base cursor-pointer shadow-2xs"
                :disabled="loading"
                :class="loading ? 'cursor-wait' : ''">
                AGREGAR {{ texto.toUpperCase() }}
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-plus">
                    <path d="M5 12h14"/><path d="M12 5v14"/>
                </svg>
            </button>
        </div>
    </div>
</template>

<style scoped>
@reference "tailwindcss";

.btn-optionbar {
    transition: all 0.2s ease;
}

.btn-optionbar:hover {
    @apply scale-105 border-[#dc7474] bg-[#dc7474] text-[#fcf7f2];
}

select {
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%23523013' stroke-width='3'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M19.5 8.25l-7.5 7.5-7.5-7.5' /%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 0.7rem center;
    background-size: 0.8rem;
}

select.bg-\[\#523013\] {
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='white' stroke-width='3'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M19.5 8.25l-7.5 7.5-7.5-7.5' /%3E%3C/svg%3E");
    background-position: right 0.6rem center;
}
</style>