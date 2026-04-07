<script setup lang="ts">
import { ref, reactive, watch, onMounted } from 'vue';
import { CampoForm } from '../../interfaces/CamposForm';

const props = defineProps<{
    header: string;
    campos: CampoForm[];
    show: boolean;
    modelValue?: Record<string, any> | null;
}>();

const emit = defineEmits<{
    (e: 'close'): void,
    (e: 'accept', data: Record<string, any>): void,
    (e: 'invalid', message: string): void
    (e: 'update:modelValue', value: Record<string, any>): void
}>();

const isActive = ref<boolean>(false);
const formData = reactive<Record<string, any>>({});
const isEdit = ref<boolean>(false);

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
        if (c.type === 'number') {
            formData[c.modelKey] = 0;
        } else if (c.type === 'select') {
            formData[c.modelKey] = null;
        } else {
            formData[c.modelKey] = '';
        }
    });
};

onMounted(() => {
    if (props.show) {
        isActive.value = true;
    }
});

watch(formData, (newForm) => {

    emit('update:modelValue', { ...newForm });

    props.campos.forEach(campo => {

        if (campo.dependsOn && campo.filterFn) {

            const parentValue = newForm[campo.dependsOn];

            campo.options = campo.filterFn(parentValue, newForm);

            const existe = campo.options?.some(
                opt => opt.value === newForm[campo.modelKey]
            );

            if (!existe && campo.options?.length) {
                formData[campo.modelKey] = campo.options[0].value;
            }
        }

    });
}, { deep: true });

watch(() => props.show, (val) => {
    isActive.value = val;
    if (!val) return;

    if (props.modelValue?.id) {
        isEdit.value = true;
        resetModal();
        Object.assign(formData, props.modelValue);

        props.campos.forEach(c => {
            if (c.type === 'select' && c.options?.length) {
                formData[c.modelKey] = formData[c.modelKey]
                    || props.modelValue?.[c.modelKey]
                    || c.options[0].value;
            }
        });

    } else {
        isEdit.value = false;
        resetModal();

        props.campos.forEach(c => {
            if (c.type === 'select' && c.options?.length) {
                formData[c.modelKey] = c.options[0].value;
            }
        });
    }
}, {immediate: true});

</script>

<template>
    <div class="modal-fondo fixed inset-0 bg-black/40 backdrop-blur-sm transition-all duration-300" style="z-index: 9999999"
        :class="{ 'opacity-100 visible': isActive, 'opacity-0 invisible': !isActive }" @click="cerrarModal">
        <div class="modal-wrapper z-[10000] fixed max-h-[90vh] transition-all duration-300 gap-20 flex flex-col"
            :class="{
                'opacity-100 visible -translate-x-1/2 -translate-y-1/2 scale-100 top-1/2 left-1/2': isActive,
                'opacity-0 invisible': !isActive

            }" @click.stop>

            <div
                class="modal-contenido rounded-[20px] p-5 bg-[#e2d2c4] shadow-[0_10px_30px_rgba(0,0,0,0.15)] flex flex-col max-h-[90vh]">
                <!-- Header -->
                <h2 class="text-2xl font-extrabold text-[#523013] mb-1">{{ header }}</h2>

                <!-- Contenedor scrolleable de campos por si se extiende mucho-->
                <div class="flex-1 overflow-y-auto pr-2 -mr-2 pt-2 border-t-2 border-[#a07a58]">
                     <form class="grid gap-x-3" :class="campos.length > 4 ? 'grid-cols-2 w-[80vh] max-w-[80vh]' : 'grid-cols-1 w-[90vh] max-w-[540px]'">
                        <div v-for="campo in campos" :key="campo.modelKey" class="campos-form" :class="{ 'col-span-2': campo.type === 'textarea' && campos.length > 4}">
                            <label class="block text-[#523013] mb-[6px] font-bold">
                                {{ campo.label }}
                                <span v-if="campo.required" class="text-[#b51f1f]">*</span>
                            </label>

                            <!-- select -->
                            <template v-if="campo.type === 'select'">
                                <select v-model="formData[campo.modelKey]"
                                    class="modal-select w-full py-3 px-4 rounded-md bg-[#fcf7f2] cursor-pointer max-h-12 font-extrabold text-[#523013] border-b-2 border-b-[#812c8f] overflow-hidden"
                                    :required="campo.required" :disabled="campo.disabled">
                                    <option v-for="opt in campo.options" :key="opt.value" :value="opt.value">
                                        {{ opt.label }}
                                    </option>
                                </select>
                            </template>

                            <!-- textarea -->
                            <template v-else-if="campo.type === 'textarea'">
                                <textarea v-model="formData[campo.modelKey]" :placeholder="campo.placeholder"
                                    :required="campo.required" :disabled="campo.disabled" :rows="campo.rows || 3"
                                    class="modal-input w-full py-3 px-4  rounded-md bg-[#fcf7f2] box-border font-extrabold text-[#523013] border-b-2 border-b-[#812c8f] resize-none"></textarea>
                            </template>

                            <!-- los otros tipos 👍 con gorra de caterpillar -->
                            <template v-else>
                                <input :type="campo.type" v-model="formData[campo.modelKey]"
                                    :placeholder="campo.placeholder" :required="campo.required"
                                    :disabled="campo.disabled" :min="campo.min" :max="campo.max"
                                    :pattern="campo.pattern"
                                    class="modal-input w-full py-3 px-4 rounded-md bg-[#fcf7f2] font-extrabold text-[#523013] placeholder-[#523013a4] box-border rounded-t-md border-b-2 border-b-[#812c8f]">
                            </template>
                        </div>
                    </form>
                </div>

                <div class="flex gap-[15px] justify-center mt-5 pt-4 border-t-2 border-[#a07a58]">
                    <button type="button"
                        class="flex-1 py-3 font-extrabold rounded-md cursor-pointer transition-all duration-200 bg-[#fcf7f2] text-[#b51f1f] hover:scale-105 hover:shadow-2xl hover:text-[#fcf7f2] hover:bg-[#b51f1f]"
                        @click="cerrarModal">Cerrar</button>
                    <button type="button"
                        class="flex-1 py-3 font-extrabold rounded-md cursor-pointer transition-all duration-200 bg-[#fcf7f2] text-[#812c8f] hover:scale-105 hover:shadow-2xl hover:text-[#fcf7f2] hover:bg-[#812c8f]"
                        @click="aceptarModal">{{ isEdit ? 'Actualizar' : 'Guardar' }}</button>
                </div>
            </div>
        </div>
    </div>
</template>