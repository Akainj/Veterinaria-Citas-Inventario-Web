<script setup  lang="ts">
import {useCita} from '@/composables/useCita.ts';
import {ref,watch} from 'vue';
const props = defineProps<{
    state:string
    id:number
}>()

const emit = defineEmits<{
    (e:'cerrar'):void
}>();

const result = ref<any>(null);
const loading = ref<any>(null);
const code = ref<any>(null);
function CambiarEstado(state:string){
   const {isFetching,data,statusCode }= useCita().changestatus(props.id,{estado:state.toLowerCase()});
   loading.value = isFetching;
   console.log(loading.value)
   result.value = data
   code.value = statusCode
   console.log(code.value);
}
watch(result, (nuevovalor)=>{
    if(nuevovalor){
        console.log('resultado')
        console.log(nuevovalor);
    }
});
watch(code,(nuevovalor)=>{
    console.log(nuevovalor.value)
    console.log(nuevovalor)
    if(nuevovalor.value==200){
        emit('cerrar')
    }
    //if(nuevovalor.)
},{deep:true})
watch(loading,()=>{
    console.log('cargando')
    console.log(loading)
})

</script>

<template>
    <div class="modal">
        <div class="wrapper-modal">
            <p>Seguro que quieres marca la cita como en proceso?</p>
            <div>
                <button type="submit" @click="CambiarEstado(state)">Aceptar</button>
                <button type="submit" @click="emit('cerrar')">Cancelar</button>
            </div>
        </div>
    </div>
</template>

<style scoped>
    .modal{
        z-index: 90;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color:rgba(78, 78, 78, 0.05);
        blur: 3px;
        backdrop-filter: blur(1px);
    }
    .wrapper-modal{
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%,-50%);
        background-color: #F9F5F0;
        padding: 10px 20px;
    }
</style>