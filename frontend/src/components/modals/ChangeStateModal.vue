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
    <div class="modal-fondo fixed flex justify-center items-center inset-0 bg-black/40 backdrop-blur-sm transition-all duration-300" style="z-index: 9999999">
        <div v-if="state === 'cancelada'" class="modal-wrapper bg-[#fcf7f2] rounded-[20px] p-5 shadow-[0_10px_30px_rgba(0,0,0,0.15)] flex justify-center items-center flex-col w-[20vw] min-w-[20vw] h-[30vh] min-h-[30vh]">
            <!-- <p v-if="state==='en_proceso'" class="main-text">¿Seguro que quieres iniciar la consulta?</p> -->
            <h2 class="font-extrabold text-2xl text-center text-[#b51f1f] my-2">¿Está seguro de cancelar cita?</h2>
                    <button class="px-5 py-2 my-1 rounded-md bg-[#b51f1f] text-[#fcf7f2] font-extrabold text-center cursor-pointer hover:scale-105 shadow-xl"
                    @click="CambiarEstado(state)">
                        Si, cancelar
                    </button>
                    <button class="px-5 py-2 my-1 rounded-md bg-[#fcf7f2] text-[#812c8f] font-bold text-center cursor-pointer hover:scale-105 shadow-xl"
                    @click="emit('cerrar')">
                        Regresar
                    </button>
        </div>
        <div v-else-if="state === 'en_proceso'" class="modal-wrapper bg-[#fcf7f2] rounded-[20px] p-5 shadow-[0_10px_30px_rgba(0,0,0,0.15)] flex justify-center items-center flex-col w-[20vw] min-w-[20vw] h-[30vh] min-h-[30vh]">
            <!-- <p v-if="state==='en_proceso'" class="main-text">¿Seguro que quieres iniciar la consulta?</p> -->
            <h2 class="font-extrabold text-2xl text-center text-[#812c8f] my-2">¿Está seguro de iniciar la consulta?</h2>
                    <button class="px-5 py-2 my-1 rounded-md bg-[#812c8f] text-[#fcf7f2] font-extrabold text-center cursor-pointer hover:scale-105 shadow-xl"
                    @click="CambiarEstado(state)">
                        Si, iniciar
                    </button>
                    <button class="px-5 py-2 my-1 rounded-md bg-[#fcf7f2] text-[#b51f1f] font-bold text-center cursor-pointer hover:scale-105 shadow-xl"
                    @click="emit('cerrar')">
                        Regresar
                    </button>
        </div>
        <div v-else class="modal-wrapper bg-[#fcf7f2] rounded-[20px] p-5 shadow-[0_10px_30px_rgba(0,0,0,0.15)] flex justify-center items-center flex-col w-[20vw] min-w-[20vw] h-[30vh] min-h-[30vh]">
            <!-- <p v-if="state==='en_proceso'" class="main-text">¿Seguro que quieres iniciar la consulta?</p> -->
            <h2 class="font-extrabold text-2xl text-center text-[#812c8f] my-2">¿Está seguro de cambiar estado de la cita a pendiente?</h2>
                    <button class="px-5 py-2 my-1 rounded-md bg-[#812c8f] text-[#fcf7f2] font-extrabold text-center cursor-pointer hover:scale-105 shadow-xl"
                    @click="CambiarEstado(state)">
                        Si, camibar
                    </button>
                    <button class="px-5 py-2 my-1 rounded-md bg-[#fcf7f2] text-[#b51f1f] font-bold text-center cursor-pointer hover:scale-105 shadow-xl"
                    @click="emit('cerrar')">
                        Regresar
                    </button>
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