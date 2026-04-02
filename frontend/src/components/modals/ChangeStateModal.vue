<script setup  lang="ts">
import {useCita} from '@/composables/useCita.ts';
import {ref,watch} from 'vue';
const props = defineProps<{
    state:string
    id:number
}>()
console.log(props.state);
const emit = defineEmits<{
    (e:'cerrar'):void,
    (e:'aceptar'):void,
}>();

const result = ref<any>(null);
const loading = ref<any>(null);
const code = ref<any>(null);
function CambiarEstado(state:string){
    if(props.state == 'cancelada'){
        const {isFetching,data,statusCode }  = useCita().cancelCita(props.id);
        loading.value = isFetching;
        result.value = data
        code.value = statusCode
    }else{
        const {isFetching,data,statusCode }= useCita().changestatus(props.id,{estado:state.toLowerCase()});
        loading.value = isFetching;
        result.value = data
        code.value = statusCode
    }
   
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
        emit('aceptar')
    }
},{deep:true})
watch(loading,()=>{
    console.log('cargando')
    console.log(loading)
})

</script>

<template>
    <div class="modal">
        <div class="wrapper-modal">
            <p v-if="state==='en_proceso'" class="main-text">¿Seguro que quieres iniciar la consulta?</p>
            <p v-else-if="state==='cancelada'" class="main-text">¿Seguro que quieres cancelar la cita?</p>
            <p v-else class="main-text">¿Seguro que quieres cambiar el estado de la cita a pendiente?</p>
            <div class="button-wrapper">
                <button type="button"
                        class="flex-1 py-3 font-extrabold rounded-md cursor-pointer transition-all duration-200 bg-[#fcf7f2] text-[#812c8f] hover:scale-105 hover:shadow-2xl hover:text-[#fcf7f2] hover:bg-[#812c8f]"
                        @click="CambiarEstado(state)">Aceptar</button>
                <button type="button"
                        class="flex-1 py-3 font-extrabold rounded-md cursor-pointer transition-all duration-200 bg-[#fcf7f2] text-[#b51f1f] hover:scale-105 hover:shadow-2xl hover:text-[#fcf7f2] hover:bg-[#b51f1f]"
                        @click="emit('cerrar')">Cancelar</button>
            </div>
        </div>
    </div>
</template>

<style scoped>
    .button-wrapper{
        margin-top: 20px;
        display: flex;
        justify-content: center;
        gap: 20px;
    }
    .main-text{
        font-size: 28px;
        font-weight: 500;
    }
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
        background-color: #e2d2c4;
        padding: 20px 20px;
    }
</style>