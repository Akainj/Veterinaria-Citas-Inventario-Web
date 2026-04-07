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
    let data2:any = null;
    if(props.state == 'cancelada'){
        loading.value = true;
        const {data,statusCode }  = await useCita().cancelCita(props.id);
        loading.value = false;
        console.log(data.value);
         data2 = data.value 
        code.value = statusCode.value
    }else{
        loading.value = true;
        const {data,statusCode }= await useCita().changestatus(props.id,{estado:state.toLowerCase()});
        loading.value = false;
        console.log(data.value);
        data2 = data.value 
        
        code.value = statusCode.value
    }
    console.log(data2);
     newCode(code.value,data2.error??data2.message)
   
}
function newCode(code:number,message?:any){
    console.log(message)
    console.log(code);
    if(code==200){
         console.log('status code'+code)
        emit('aceptar')
    }else{
        loading.value = false;
        const {showToast} = useToast();
        showToast({status:'error',customMessage:message})
         emit('aceptar')
    }
}
/*
watch(code,(nuevovalor)=>{
    console.log('fetching')
    console.log(nuevovalor)
    if(nuevovalor.value==200){
         console.log('status code'+ nuevovalor.value)
        emit('aceptar')
    }else{
        loading.value = false;
        const {showToast} = useToast();
         emit('aceptar')
        showToast({status:'error',customMessage:result.value.value.error??result.value.value.message})
    }
},{deep:true})**/


</script>

<template>
    
    <transition name="fade" mode="out-in">
    <div class="modal-fondo fixed flex justify-center items-center inset-0 bg-black/40 backdrop-blur-sm transition-all duration-300" style="z-index: 9999999">
        <div v-if="state === 'cancelada'" class="modal-wrapper bg-[#fcf7f2] rounded-[20px] p-5 shadow-[0_10px_30px_rgba(0,0,0,0.15)] flex justify-center items-center flex-col w-[20vw] min-w-[20vw] h-[30vh] min-h-[30vh]">
            <!-- <p v-if="state==='en_proceso'" class="main-text">¿Seguro que quieres iniciar la consulta?</p> -->
            <h2 class="font-extrabold text-xl text-center text-[#b51f1f] my-2">¿Está seguro de cancelar cita?</h2>
                    <button :disabled="loading" class="px-5 py-2 my-1 rounded-md bg-[#b51f1f] text-[#fcf7f2] font-extrabold text-center cursor-pointer hover:scale-105 shadow-xl"
                    :class="loading ? 'disabled:cursor-wait' : ''"
                    @click="CambiarEstado(state)">
                        <span>{{ loading?'Cargando...':' Si, cancelar' }}</span>
                    </button>
                    <button  :disabled="loading"class="px-5 py-2 my-1 rounded-md bg-[#fcf7f2] text-[#812c8f] font-bold text-center cursor-pointer hover:scale-105 shadow-xl"
                    :class="loading ? 'disabled:cursor-wait' : ''"
                    @click="emit('cerrar')">
                        Regresar
                    </button>
        </div>
        <div v-else-if="state === 'en_proceso'" class="modal-wrapper bg-[#fcf7f2] rounded-[20px] p-5 shadow-[0_10px_30px_rgba(0,0,0,0.15)] flex justify-center items-center flex-col w-[20vw] min-w-[20vw] h-[30vh] min-h-[30vh]">
            <!-- <p v-if="state==='en_proceso'" class="main-text">¿Seguro que quieres iniciar la consulta?</p> -->
            <h2 class="font-extrabold text-xl text-center text-[#812c8f] my-2">¿Está seguro de iniciar la consulta?</h2>
                    <button :disabled="loading" class="px-5 py-2 my-1 rounded-md bg-[#812c8f] text-[#fcf7f2] font-extrabold text-center cursor-pointer hover:scale-105 shadow-xl"
                    :class="loading ? 'disabled:cursor-wait' : ''"
                    @click="CambiarEstado(state)">
                    <span>{{ loading?'Cargando...':' Si, iniciar' }}</span>
                    </button>
                    <button :disabled="loading" class="px-5 py-2 my-1 rounded-md bg-[#fcf7f2] text-[#b51f1f] font-bold text-center cursor-pointer hover:scale-105 shadow-xl"
                    :class="loading ? 'disabled:cursor-wait' : ''"
                    @click="emit('cerrar')">
                        Regresar
                    </button>
        </div>
        <div v-else class="modal-wrapper bg-[#fcf7f2] rounded-[20px] p-5 shadow-[0_10px_30px_rgba(0,0,0,0.15)] flex justify-center items-center flex-col w-[20vw] min-w-[20vw] h-[30vh] min-h-[30vh]">
            <!-- <p v-if="state==='en_proceso'" class="main-text">¿Seguro que quieres iniciar la consulta?</p> -->
            <h2 class="font-extrabold text-xl text-center text-[#812c8f] my-2">¿Está seguro de cambiar estado de la cita a pendiente?</h2>
                    <button  :disabled="loading"class="px-5 py-2 my-1 rounded-md bg-[#812c8f] text-[#fcf7f2] font-extrabold text-center cursor-pointer hover:scale-105 shadow-xl"
                    :class="loading ? 'disabled:cursor-wait' : ''"
                    @click="CambiarEstado(state)">
                        <span>{{ loading?'Cargando...':' Si, iniciar' }}</span>
                    </button>
                    <button  :disabled="loading" class="px-5 py-2 my-1 rounded-md bg-[#fcf7f2] text-[#b51f1f] font-bold text-center cursor-pointer hover:scale-105 shadow-xl"
                    :class="loading ? 'disabled:cursor-wait' : ''"
                    @click="emit('cerrar')">
                        Regresar
                    </button>
        </div>
    </div>
    </transition>
</template>

<style scoped>
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.2s ease;
}

.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}
</style>
