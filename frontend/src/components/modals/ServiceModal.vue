<script setup lang="ts">
import {ref} from 'vue';

const emit = defineEmits<{
    (e:'addproducto',servicio)
}>();


const descripcion = ref<string>('');

function enviarProductos(){
    emit('addproducto',null);
}

</script>


<template>
    <div class="modal2">
        <div class="wrapper-modal">
            <p>Servicios</p>
            <p>Descripcion</p>
            <textarea rows="2" cols="60" v-model ="descripcion" class="description-text-tarea" :placeholder="'ingrese una descripcion breve de la consulta'"></textarea>
            <div>
                <p>Productos</p> 
                <div>
                    <p>Nombre del producto</p>

                </div>
            </div>
        </div>
    </div>
</template>


<style scoped >
    .modal2{
        z-index: 100;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
    }
    .wrapper-modal{
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%,-50%);
        background-color: blue;
        padding: 10px 20px;
    }
</style>