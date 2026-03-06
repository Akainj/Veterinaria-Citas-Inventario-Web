<script setup lang="ts">
import { ref, onMounted } from 'vue';
import { useFetch } from '@vueuse/core';
import { useToast } from '../../composables/useToast';

defineProps<{
    header: string
}>();

const { showToast, ToastStatus } = useToast();

const nombre = ref<string>("");
const stock = ref<number>(0);
const precio_compra = ref<number>(0);
const precio_venta = ref<number>(0);
const cantidad = ref<number>(0);
const medida = ref<string>("gramos");
const visibilidad = ref<string>("visible");
const isActive = ref<boolean>(false);

const emit = defineEmits<{
    (e: 'close'): void,
    (e: 'saved'): void
}>();

onMounted(() => {
    setTimeout(() => {
        isActive.value = true;
    }, 10);
});

const cerrarModal = () => {
    isActive.value = false;
    setTimeout(() => {
        emit('close');
    }, 300);
};

// enviar formulario
async function guardarProducto(){
    if(!nombre.value.trim()){
        alert('Por favor ingresa el nombre del producto');
        return;
    }
    
    const payload = {
        nombre: nombre.value.trim(),
        stock: stock.value,
        precio_compra: precio_compra.value,
        precio_venta: precio_venta.value,
        cantidad: cantidad.value,
        visibilidad: visibilidad.value,
        medida: medida.value
    };
    
    try{
        const { error } = await useFetch('/api/v1/producto/store', {
            method: 'POST',
            body: JSON.stringify(payload),
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            }
        });
        
        if(error.value) {
            console.error('Error:', error.value);
            showToast({ status: ToastStatus.ERROR, itemName: 'producto' });
            throw error.value;
        }
        
        showToast({ status: ToastStatus.CREATED, itemName: nombre.value });
        emit('saved');
        cerrarModal();
    }catch(error){
        console.error('Error al guardar el producto:', error);
    }
}
</script>

<template>
 <div class="modal-fondo fixed inset-0 bg-black/50 z-[999] backdrop-blur-sm transition-all duration-300"
    :class="{ 'opacity-100 visible': isActive, 'opacity-0 invisible': !isActive }"
    @click="cerrarModal">
    <div class="modal-wrapper fixed w-[90%] max-w-[500px] max-h-[90vh] overflow-y-auto transition-all duration-300 gap-20 flex flex-col"
    :class="{
        'opacity-100 visible -translate-x-1/2 -translate-y-1/2 scale-100 top-1/2 left-1/2': isActive,
        'opacity-0 invisible': !isActive
        
    }"
    @click.stop>
        <div class="modal-contenido rounded-[20px] p-5 bg-[#FDFAF5] shadow-[0_10px_30px_rgba(0,0,0,0.15)] gap-2 flex flex-col">
            <h2 class = "text-2xl font-bold mb-4 text-[#4a7c59]">{{ header }}</h2>
            <form id="form-producto" class="gap-3 flex flex-col">
                <div class="campos-form mb-[18px]">
                    <label for="nombreProducto" class="block text-[#8B6F47] mb-[6px] font-medium">Nombre</label>
                    <input 
                    v-model ="nombre"
                    type="text"
                    id="nombreProucto"
                    class="modal-input w-full px-4 py-3 rounded-xl bg-[#E8D9C5] text-black focus:outline-none focus:ring-2 focus:ring-[#4a7c59] focus:border-transparent"
                    placeholder="Ingresa el nombre del producto">
                </div>

                <div class="campos-form mb-[18px]">
                    <label for="stock" class="block text-[#8B6F47] mb-[6px] font-medium">Stock</label>
                    <input 
                    v-model ="stock"
                    type="number"
                    id="stockProducto"
                    class="modal-input w-full px-4 py-3 rounded-xl bg-[#E8D9C5] text-black focus:outline-none focus:ring-2 focus:ring-[#4a7c59] focus:border-transparent"
                    placeholder="Ingresa el nombre del producto">
                </div>

                <div class="campos-form mb-[18px]">
                    <label for="precio_compra" class="block text-[#8B6F47] mb-[6px] font-medium">Precio de compra</label>
                    <input 
                    v-model ="precio_compra"
                    type="number"
                    id="precio_compra"
                    class="modal-input w-full px-4 py-3 rounded-xl bg-[#E8D9C5] text-black focus:outline-none focus:ring-2 focus:ring-[#4a7c59] focus:border-transparent"
                    placeholder="Ingresa el precio de compra">
                </div>

                <div class="campos-form mb-[18px]">
                    <label for="precio_venta" class="block text-[#8B6F47] mb-[6px] font-medium">Precio de venta</label>
                    <input 
                    v-model ="precio_venta"
                    type="number"
                    id="precio_venta"
                    class="modal-input w-full px-4 py-3 rounded-xl bg-[#E8D9C5] text-black focus:outline-none focus:ring-2 focus:ring-[#4a7c59] focus:border-transparent"
                    placeholder="Ingresa el precio de venta">
                </div>

                <div class="campos-form mb-[18px]">
                    <label for="medida" class="block text-[#8B6F47] mb-[6px] font-medium">Tipo de medida</label>
                    <select 
                            v-model="medida"
                            name="tipoMedida" 
                            id="tipoMedida" 
                            class="modal-select w-full px-4 py-3 rounded-xl bg-[#E8D9C5] text-black focus:outline-none focus:ring-2 focus:ring-[#4a7c59] focus:border-transparent cursor-pointer max-h-12 overflow-hidden"
                            required>
                        <option value="gramos">gramos</option>
                        <option value="kilos">kilos</option>
                        <option value="mililitros">mililitros</option>
                        <option value="litros">litros</option>
                        <option value="unidad">unidades</option>
                    </select>
                </div>

                <div class="campos-form mb-[18px]">
                    <label for="visibilidad" class="block text-[#8B6F47] mb-[6px] font-medium">Visibilidad</label>
                    <select 
                            v-model="visibilidad"
                            name="tipoMedida" 
                            id="tipoMedida" 
                            class="modal-select w-full px-4 py-3 rounded-xl bg-[#E8D9C5] text-black focus:outline-none focus:ring-2 focus:ring-[#4a7c59] focus:border-transparent cursor-pointer max-h-12 overflow-hidden"
                            required>
                        <option value="visible">Visible</option>
                        <option value="invisible">Invisible</option>
                    </select>
                </div>
                
                <div class="campos-form mb-[18px]">
                    <label for="cantidad" class="block text-[#8B6F47] mb-[6px] font-medium">Cantidad de producto</label>
                    <input 
                    v-model ="cantidad"
                    type="number"
                    id="cantidad"
                    class="modal-input w-full px-4 py-3 rounded-xl bg-[#E8D9C5] text-black focus:outline-none focus:ring-2 focus:ring-[#4a7c59] focus:border-transparent"
                    placeholder="Ingresa la cantidad segun la medida">
                </div>

            </form>

            <div class="botones-modal flex gap-[15px] justify-center mt-5">
                <button class="flex-1 py-3 rounded-xl font-semibold cursor-pointer transition-all duration-200 modal-btn-cancel bg-[#E8D9C5] text-[#8B6F47] hover:bg-[#d6c7b3]" @click="cerrarModal">Cerrar</button>
                <button class="flex-1 py-3 rounded-xl font-semibold cursor-pointer transition-all duration-200 modal-btn-accept bg-[#C4A484] text-white hover:bg-[#b3936d]" @click="guardarProducto">Guardar</button>
            </div>
        </div>
    </div>
</div>
</template>