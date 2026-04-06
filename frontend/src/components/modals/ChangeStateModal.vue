<script setup  lang="ts">
import {useCita} from '@/composables/useCita.ts';
import {ref,watch} from 'vue';
import {useToast} from '@/composables/useToast.ts';
const props = defineProps<{
    state:string
    id:number
}>()
const emit = defineEmits<{
    (e:'cerrar'):void,
    (e:'aceptar'):void,
}>();

const result = ref<any>(null);
const loading = ref<any>(null);
const code = ref<any>(null);
async function CambiarEstado(state:string){
    if(props.state == 'cancelada'){
        loading.value = true;
        const {data,statusCode }  = await useCita().cancelCita(props.id);
        loading.value = false;
        result.value = data
        code.value = statusCode
    }else{
        loading.value = true;
        const {data,statusCode }= await useCita().changestatus(props.id,{estado:state.toLowerCase()});
        loading.value = false;
        result.value = data
        code.value = statusCode
    }
   
}

watch(code,(nuevovalor)=>{
    if(nuevovalor.value==200){
        emit('aceptar')
    }else{
        loading.value = false;
        const {showToast} = useToast();
         emit('aceptar')
        showToast({status:'error',customMessage:result.value.value.error??result.value.value.message})
    }
},{deep:true})


</script>

<template>
    <div class="flex w-full h-full fixed inset-0 bg-black/40 z-999 backdrop-blur-sm transition-all duration-300 items-center justify-center">
    <transition name="fade" mode="out-in">
    <div class="modal">
        <div class="wrapper-modal ">
            <p v-if="state==='en_proceso'" class="main-text">¿Seguro que quieres iniciar la consulta?</p>
            <p v-else-if="state==='cancelada'" class="main-text">¿Seguro que quieres cancelar la cita?</p>
            <p v-else class="main-text">¿Seguro que quieres cambiar el estado de la cita a pendiente?</p>
            <div class="button-wrapper">
                <button type="button"
                        class="btn-hover flex-1 py-3 font-extrabold rounded-md cursor-pointer transition-all duration-200 bg-[#fcf7f2] text-[#812c8f] hover:scale-105 hover:shadow-2xl hover:text-[#fcf7f2] hover:bg-[#812c8f]"
                        @click="CambiarEstado(state)" :disabled="loading"><div v-if="loading" class="loader"></div><span v-else>Aceptar</span></button>
                <button type="button"
                        class="flex-1 py-3 font-extrabold rounded-md cursor-pointer transition-all duration-200 bg-[#fcf7f2] text-[#b51f1f] hover:scale-105 hover:shadow-2xl hover:text-[#fcf7f2] hover:bg-[#b51f1f]"
                        @click="emit('cerrar')":disabled="loading">Cancelar</button>
            </div>
        </div>
    </div>
    </transition>
    </div>
</template>

<style scoped>

.loader {
    margin:auto;
  width: 25px;
  aspect-ratio: 1;
  border-radius: 50%;
  border: 8px solid #812c8f;
  animation:
    l20-1 0.8s infinite linear alternate,
    l20-2 1.6s infinite linear;
}
.btn-hover:hover .loader{
    border: 8px solid #ffffff;
}
@keyframes l20-1{
   0%    {clip-path: polygon(50% 50%,0       0,  50%   0%,  50%    0%, 50%    0%, 50%    0%, 50%    0% )}
   12.5% {clip-path: polygon(50% 50%,0       0,  50%   0%,  100%   0%, 100%   0%, 100%   0%, 100%   0% )}
   25%   {clip-path: polygon(50% 50%,0       0,  50%   0%,  100%   0%, 100% 100%, 100% 100%, 100% 100% )}
   50%   {clip-path: polygon(50% 50%,0       0,  50%   0%,  100%   0%, 100% 100%, 50%  100%, 0%   100% )}
   62.5% {clip-path: polygon(50% 50%,100%    0, 100%   0%,  100%   0%, 100% 100%, 50%  100%, 0%   100% )}
   75%   {clip-path: polygon(50% 50%,100% 100%, 100% 100%,  100% 100%, 100% 100%, 50%  100%, 0%   100% )}
   100%  {clip-path: polygon(50% 50%,50%  100%,  50% 100%,   50% 100%,  50% 100%, 50%  100%, 0%   100% )}
}
@keyframes l20-2{ 
  0%    {transform:scaleY(1)  rotate(0deg)}
  49.99%{transform:scaleY(1)  rotate(135deg)}
  50%   {transform:scaleY(-1) rotate(0deg)}
  100%  {transform:scaleY(-1) rotate(-135deg)}
}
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
        border-radius:20px;
        top: 50%;
        left: 50%;
        transform: translate(-50%,-50%);
        background-color: #F5EFE6;
        padding: 20px 20px;
    }
</style>