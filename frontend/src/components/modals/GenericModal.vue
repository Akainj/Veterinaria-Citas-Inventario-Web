<script setup lang="ts">
import { ref, reactive, watch } from 'vue';
import { CampoForm } from '../../interfaces/CamposForm';

const props= defineProps<{
    header: string;
    campos: CampoForm[];
    show: boolean;
    modelValue?: Record<string, any> | null;
}>();

const emit = defineEmits<{
    (e: 'close'): void,
    (e: 'accept', data: Record<string, any>): void,
    (e: 'invalid', message: string): void
}>();

const isActive = ref<boolean>(false);
const formData = reactive<Record<string, any>>({});
const isEdit = ref<boolean>(false);

watch( () => props.campos, (newCampos) => {
    newCampos.forEach(c => {
        if (!(c.modelKey in formData)) formData[c.modelKey] = '';
    });
}, { immediate: true});

watch(() => props.show, (val) => {
    isActive.value = val;
    if (!val) return;

    if(props.modelValue){
        isEdit.value = true;
        resetModal();
        Object.assign(formData, props.modelValue);
    }else{
        isEdit.value = false;
        resetModal();
    }
});

const cerrarModal = () => {
    isActive.value = false;
    resetModal();
    setTimeout(() => {
        emit('close');
    }, 400)
};

const aceptarModal = () => {

    for (const c of props.campos) {

        const value = formData[c.modelKey];

        if (c.required && !value) {
            emit('invalid', `Falta el campo: ${c.label}`);
            return;
        }

        if (c.pattern) {
            const regex = new RegExp(c.pattern);

            if (!regex.test(value)) {
                emit('invalid', `Formato inválido en: ${c.label}`);
                return;
            }
        }

    }

    emit('accept', { ...formData });
    cerrarModal();
};

const resetModal = () => {
    props.campos.forEach(c => {
        if (c.type === 'number') formData[c.modelKey] = 0;
        else if (c.type === 'select' && c.options?.length) formData[c.modelKey] = c.options[0].value;
        else formData[c.modelKey] = '';
    });
};

</script>

<template>
    <div class="modal-fondo fixed inset-0 bg-black/50 z-[999] backdrop-blur-sm transition-all duration-300"
        :class="{ 'opacity-100 visible': isActive, 'opacity-0 invisible': !isActive }" @click="cerrarModal">
        <div class="modal-wrapper fixed w-[90%] max-w-[540px] max-h-[90vh] transition-all duration-300 gap-20 flex flex-col"
            :class="{
                'opacity-100 visible -translate-x-1/2 -translate-y-1/2 scale-100 top-1/2 left-1/2': isActive,
                'opacity-0 invisible': !isActive

            }" @click.stop>
            <div
                class="modal-contenido rounded-[20px] p-5 bg-[#FDFAF5] shadow-[0_10px_30px_rgba(0,0,0,0.15)] flex flex-col max-h-[90vh]">
                <!-- Header -->
                <h2 class="text-2xl font-bold text-[#4a7c59] mb-4">{{ header }}</h2>

                <!-- Contenedor scrolleable de campos por si se extiende mucho-->
                <div class="flex-1 overflow-y-auto pr-2 -mr-2">
                    <form class="flex flex-col gap-3">
                        <div v-for="campo in campos" :key="campo.modelKey" class="campos-form">
                            <label class="block text-[#8B6F47] mb-[6px] font-medium">
                                {{ campo.label }}
                                <span v-if="campo.required" class="text-red-500">*</span>
                            </label>
                            
                            <!-- select -->
                            <template v-if="campo.type === 'select'">
                                <select 
                                    v-model="formData[campo.modelKey]" 
                                    class="modal-select w-full py-3 px-4 border-none rounded-xl bg-[#E8D9C5] box-border cursor-pointer max-h-12 overflow-hidden"
                                    :required="campo.required"
                                    :disabled="campo.disabled"
                                >
                                    <option v-for="opt in campo.options" :key="opt.value" :value="opt.value">
                                        {{ opt.label }}
                                    </option>
                                </select>
                            </template>

                            <!-- textarea -->
                            <template v-else-if="campo.type === 'textarea'">
                                <textarea 
                                    v-model="formData[campo.modelKey]"
                                    :placeholder="campo.placeholder"
                                    :required="campo.required"
                                    :disabled="campo.disabled"
                                    :rows="campo.rows || 3"
                                    class="modal-input w-full py-3 px-4 border-none rounded-xl bg-[#E8D9C5] box-border resize-none"
                                ></textarea>
                            </template>

                            <!-- los otros tipos 👍 con gorra de caterpillar -->
                            <template v-else>
                                <input 
                                    :type="campo.type"
                                    v-model="formData[campo.modelKey]"
                                    :placeholder="campo.placeholder"
                                    :required="campo.required"
                                    :disabled="campo.disabled"
                                    :min="campo.min"
                                    :max="campo.max"
                                    :pattern="campo.pattern"
                                    class="modal-input w-full py-3 px-4 border-none rounded-xl bg-[#E8D9C5] box-border"
                                >
                            </template>
                        </div>
                    </form>
                </div>

                <div class="flex gap-[15px] justify-center mt-5 pt-4 border-t border-[#E8D9C5]">
                    <button
                        type="button"
                        class="flex-1 py-3 rounded-xl font-semibold cursor-pointer transition-all duration-200 bg-[#E8D9C5] text-[#8B6F47] hover:bg-[#d6c7b3]"
                        @click="cerrarModal">Cerrar</button>
                    <button
                        type="button"
                        class="flex-1 py-3 rounded-xl font-semibold cursor-pointer transition-all duration-200 bg-[#C4A484] text-white hover:bg-[#b3936d]"
                        @click="aceptarModal">{{ isEdit ? 'Actualizar' : 'Guardar' }}</button>
                </div>
            </div>
        </div>
    </div>
</template>

