<script setup lang="ts">
import ButtonAccept from '@/components/ButtonAccept.vue';
import ChangeStateModal from '@/components/modals/ChangeStateModal.vue'
//import Dots from '@/components/Dots.vue';
import {useUserStore} from '@/stores/user.ts';
import ConsultaModal from '@/components/modals/ConsultaModal.vue';
import {onMounted,onUnmounted,ref} from 'vue';
import FichaModal from '@/components/modals/FichaModal.vue';
import CitaModal from '@/components/modals/CitaModal.vue';
const Nav = ref<HTMLElement | null>(null)
const isOpen = ref(false);
onMounted(() =>document.addEventListener('click',enventHandlernav, true));
onUnmounted(()=>document.addEventListener('click',enventHandlernav, true));


const pinia = useUserStore();
const props = defineProps<{
    cita: any
}>();

const emit = defineEmits<{
    (e:'editModal',citaselected:any):void,
    (e:'eliminado',cita:any):void,
    (e:'creado',cita:any):void,
    (e:'onFail',message?:string):void,
    (e:'creadoConsulta',cita:any,payload:any):void
}>();

const citaModal = ref<boolean>(false);
const Day:Date = new Date();
const canBeShown = ref<boolean>(false)
const MyDay  = props.cita?.fecha.slice(0,10);
const myNewDate = new Date(MyDay)
const state = ref<any>(props.cita.estado);
function enventHandlernav(event :MouseEvent){
    if(Nav.value && !Nav.value.contains(event.target as Node)){
        isOpen.value = false
    }
}

 
    const utc1 = new Date(Day.getFullYear(), Day.getMonth(), Day.getDate());
    const utc2 = new Date(myNewDate.getFullYear(), myNewDate.getMonth(), myNewDate.getDate());
    const diference = utc2.getTime()-utc1.getTime();
    const diffInDays = diference /(1000 * 60 * 60 * 24);
    if((diffInDays>=1 && pinia.getUser.rol=="cliente" && props.cita.estado=="agendada") || (pinia.getUser.rol!='cliente')){
         canBeShown.value=true;
    }

const visibilityModal = ref<boolean>(false);
//const state = ref<string>('')
const citaState = ref<string>(props.cita.estado);
function changeStatus(estado:string){
    state.value = estado;
    visibilityModal.value = true;
}
const showConsultaModal = ref<boolean>(false);
const showFichaModal = ref<boolean>(false);
function modalestado(estado:string){
    switch (estado) {
        case 'en_proceso':
            showConsultaModal.value = true;
            break;
        case 'Consulta':
            showFichaModal.value = true;
            break;
        case 'agendada':
            state.value = 'en_proceso'
            visibilityModal.value = true;
            break;
        default:
            break;
    }
}
function quitCard(){
    visibilityModal.value = false;
    emit('eliminado',props.cita)
}

function createdficha(){
    showFichaModal.value = false;
    emit('creado',props.cita);
}
function showModal(){
    if(props.cita.consulta && props.cita.estado!='realizada'){
        citaState.value = 'consulta'
    }
    citaModal.value=true
}

</script>

<template>
<CitaModal v-if="citaModal" :cita="cita" :type="citaState" @cerrar="citaModal=false"/>
<ConsultaModal v-if="showConsultaModal":cita="cita" @cerrar="showConsultaModal=false" @creadoConsulta="(payload)=>{showConsultaModal=false;emit('creadoConsulta',props.cita,payload)}" @onFail="(message)=>emit('onFail',message)"/>
<FichaModal v-if="showFichaModal":cita="cita" @cerrar="showFichaModal=false" @creado="createdficha()"/>
<ChangeStateModal v-if="visibilityModal" :state="state":id="cita.id" @cerrar="visibilityModal=false" @aceptar="quitCard()"/>
    <div class="card-wrapper" @click.stop="showModal()"> <!--esto es el dot-->
        <div class="dots" v-if="(cita.estado!=='realizada' && cita.estado!=='cancelada')&&(!cita.consulta) && (canBeShown)" ref="Nav"@click.stop="isOpen=!isOpen">
            <p class="dots-sub" >. . . </p>
            <div  class="state-subnav" v-if="isOpen">
                <div v-if="cita.estado!='en_proceso' " @click="emit('editModal',cita)" class="option-subnav">
                    Editar
                </div>
                <div v-if="cita.estado!='agendada' " @click="changeStatus('agendada')" class="option-subnav">
                    cambiar estado
                </div>
                <div v-if="cita.estado!='en_proceso'" @click="changeStatus('cancelada')" class="option-subnav">
                    Cancelar
                </div>
            </div>
        </div>
        <div> <!--Esto es la cita-->
                <p class="tittle">{{cita.mascota.nombre}}</p>
                <div class="time-wrapper">
                    <p class="subtitle">Fecha: </p><span class="time-color">{{cita.fecha.slice(0,10).split('-').reverse().join('/')}}</span>
                    <p class="subtitle">Hora</p><span >{{cita.horario_trabajador.horario.inicio_hora.slice(0,5)}}</span>
                </div>
                <p class="subtitle">Motivo:</p>
                <div class="sub-wrapper">
                    <p class="text-info-card">{{cita.descripcion ?? 'no se especifico un motivo'}}</p>
                    <ButtonAccept v-if="cita.estado==='en_proceso' &&  pinia.getUser.rol!='cliente' && !cita.consulta" :message="'Iniciar consulta'" :state="'en_proceso'" :id="cita.id" @modal='(state:any)=>modalestado(state)'/>
                    <ButtonAccept v-else-if="cita.estado==='agendada' &&  pinia.getUser.rol!='cliente'" :message="'Aceptar'" :state="'agendada'" :id="cita.id" @modal='(state:any)=>modalestado(state)'/>
                    <ButtonAccept v-else-if="cita.estado==='realizada'" :message="'ver consulta'" :state="'Completada'" :id="cita.id" @modal="citaModal=true"/>
                    <ButtonAccept v-else-if="cita.estado==='en_proceso' && cita.consulta &&  pinia.getUser.rol!='cliente'"  :message="'Generar ficha medica'" :state="'Consulta'" :id="cita.id" @modal='(state:any)=>modalestado(state)'/>
                    <p v-else-if="cita.estado==='cancelada'" class="cancel-text">Cancelada</p>
                </div>
        </div>
    </div>
</template>
   

<style scoped>
    .state-subnav{
        padding:10px;
        border: 1px solid #D7CCC8;
        border-radius: 10px;
        background-color:#e2d2c4;
        display:flex;
        flex-direction:column;
        

    }
    .option-subnav{
        
        box-sizing: border-box;
        font-size: 14px;
        color: #2F1D01;
        font-weight: bold;
        cursor: pointer;
        transition: all 0.2s ease-in-out;
    }
    .option-subnav:hover{
        color: #BE570D;
    }
    .dots{
        display:flex;
        flex-direction:column;
        position:absolute;
        right:16px;
        z-index:100;
    }
    .dots-sub{
        align-self:end;
    }
    .cancel-text{
        color: #b51f1f;
        font-weight: bold;
        font-size: 16px;
        margin-left:auto;
    }
    .tittle{
        color: #2F1D01;
        font-weight: bold;
        font-size: 20px;
    }
    .time-color{
        color: #BE570D;
        font-weight: bold;
        font-size: 16px;
    }
    .subtitle{
        color: #2F1D01;
        font-weight: bold;
        font-size: 16px;
    }
    .card-wrapper{
        cursor:pointer;
        position: relative;
        background-color: #edd9c8;
        box-shadow: 0px 4px 4px rgba(0, 0, 0, 0.05);
        padding: 16px;
        border-radius: 10px;
        border: 1.5px solid #D7CCC8;
    }
    .card-wrapper:hover{
        background-color:#e0c9b5;
    }
    .time-wrapper{
        display: flex;
        gap: 10px;
    }
    .sub-wrapper{
        display: flex;
        gap: 10px;
       /* background-color: blue;*/
    }
    .text-info-card{
        overflow: hidden;
        display: -webkit-box;
        -webkit-line-clamp: 2; /* número de líneas */
        -webkit-box-orient: vertical;
    }
   
</style>