<script setup lang="ts">
import { ref, onMounted } from 'vue';

defineProps<{
    header: string
}>();

const nombre = ref<string>("");
const stock = ref<number>(0);
const precio_compra = ref<number>(0);
const precio_venta = ref<number>(0);
const cantidad = ref<number>(0);
const medida = ref<string>("");
const isActive = ref<boolean>(false);

const emit = defineEmits<{
    (e: 'close'): void
}>();

onMounted(() => {
    setTimeout(() => {
        isActive.value = true;
    }, 10);
});

const closeModal = () => {
    isActive.value = false;
    setTimeout(() => {
        emit('close');
    }, 300);
};
</script>

<template>
<div class="modal-fondo fixed inset-0 bg-black/50 z-[999] backdrop-blur-sm transition-all duration-300"
    :class="{ 'opacity-100 visible': isActive, 'opacity-0 invisible': !isActive }"
    @click="closeModal">
    <div class="modal-wrapper fixed w-[90%] max-w-[500px] transition-all duration-300 gap-20 flex flex-col"
    :class="{
        'opacity-100 visible -translate-x-1/2 -translate-y-1/2 scale-100 top-1/2 left-1/2': isActive,
        'opacity-0 invisible': !isActive
        
    }"
    @click.stop>
        <div class="modal-contenido rounded-[20px] p-[30px_25px] bg-[#FDFAF5] shadow-[0_10px_30px_rgba(0,0,0,0.15)] gap-2 flex flex-col">
            <h2 class = "text-2xl font-bold mb-4 text-[#4a7c59]">{{ header }}</h2>
            <form id="form-producto">
                <div class="campos-form mb-4">
                    <label for="nombreProducto" class="block text-sm font-medium text-gray-700 mb-1">Nombre</label>
                    <input 
                    v-model ="nombre"
                    type="text"
                    id="nombreProucto"
                    class="modal-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#4a7c59] focus:border-transparent text-black"
                    placeholder="Ingresa el nombre del producto">
                </div>

                <div class="campos-form mb-6">
                    <label for="stock" class="block text-sm font-medium text-gray-700 mb-1">Stock</label>
                    <input 
                    v-model ="stock"
                    type="number"
                    id="stockProducto"
                    class="modal-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#4a7c59] focus:border-transparent text-black"
                    placeholder="Ingresa el nombre del producto">
                </div>

                <div class="campos-form mb-6">
                    <label for="precio_compra" class="block text-sm font-medium text-gray-700 mb-1">Precio de compra</label>
                    <input 
                    v-model ="precio_compra"
                    type="number"
                    id="precio_compra"
                    class="modal-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#4a7c59] focus:border-transparent text-black"
                    placeholder="Ingresa el precio de compra">
                </div>

                <div class="campos-form mb-6">
                    <label for="precio_venta" class="block text-sm font-medium text-gray-700 mb-1">Precio de venta</label>
                    <input 
                    v-model ="precio_venta"
                    type="number"
                    id="precio_venta"
                    class="modal-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#4a7c59] focus:border-transparent text-black"
                    placeholder="Ingresa el precio de venta">
                </div>

                <div class="campos-form mb-6">
                    <label for="medida" class="block text-sm font-medium text-gray-700 mb-1">Tipo de medida</label>
                    <select 
                            v-model="medida"
                            name="tipoMedida" 
                            id="tipoMedida" 
                            class="modal-select w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#4a7c59] focus:border-transparent bg-white text-black"
                            required>
                        <option value="gramos">gramos</option>
                        <option value="kilos">kilos</option>
                        <option value="mililitros">mililitros</option>
                        <option value="litros">litros</option>
                        <option value="unidad">unidad</option>
                    </select>
                </div>
                
                <div class="campos-form mb-6">
                    <label for="cantidad" class="block text-sm font-medium text-gray-700 mb-1">Cantidad de producto</label>
                    <input 
                    v-model ="cantidad"
                    type="number"
                    id="cantidad"
                    class="modal-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#4a7c59] focus:border-transparent text-black"
                    placeholder="Ingresa la cantidad segun la medida">
                </div>

            </form>

            <div class="flex justify-end">
                <button class="modal-button mr-2 border border-black-300" @click="closeModal">Cerrar</button>
                <button class="modal-button" @click="closeModal">Guardar</button>
            </div>
        </div>
    </div>
</div>
</template>