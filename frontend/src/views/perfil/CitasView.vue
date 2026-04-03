<script setup lang="ts">
import ToggleType from '@/components/ToggleType.vue';
import ButtonAdd from '@/components/ButtonAdd.vue';
import FilterButtonCita from '@/components/FilterButtonCita.vue';
import CitaCard from '@/components/CitaCard.vue';
import { ref,watch,computed,onMounted } from 'vue';
import  {useCita} from '@/composables/useCita';
import {useUserStore} from '@/stores/user';
import { useToast } from '@/composables/useToast';
const { showToast } = useToast();
import {CitaInterface} from '@/interfaces/CitaForm';
import AppointMentModalAdd from '@/components/modals/AppointmentModalAdd.vue';
import EditModalAppointment from '@/components/modals/EditModalAppointment.vue';
import LoadingCitasCard from '@/components/LoadingCitasCard.vue';
import Pagination from '@/components/Pagination.vue'
//import { nextTick } from 'vue';
const showModalEdit = ref<boolean>(false);
const state = ref<string>('Agendadas');
const estado = ref<string>('agendada');
const response = ref<any>(null);
const showmodal = ref<boolean>(false);
const user = useUserStore();
const filtros = ref<CitaInterface>({});
const payload = computed<CitaInterface>(()=>({
    ...filtros.value,
  estado:estado.value.toLowerCase().replace(' ', '_')
}));
const currentpage = ref<number>(1)
onMounted(()=>{
    response.value = useCita().ObtenerCita(payload,currentpage.value);
});
const search = (payload2:CitaInterface)=>{
    filtros.value = payload2;
};
const data = ref<any>([]);
watch(state,()=>{
    switch (state.value) {
        case 'Agendadas':
          currentpage.value = 1;
            estado.value = 'agendada';
            break;
        case 'En proceso':
            currentpage.value = 1;
            estado.value = 'en_proceso';
            break;
        case 'Completadas':
            currentpage.value = 1;
            estado.value = 'realizada';
            break;
        case 'Canceladas':
            currentpage.value = 1;
            estado.value = 'cancelada';
            break;
        default:
            break;
    }
})

watch(payload, async ()=>{
    response.value.abort();
    // await nextTick();
     currentpage.value = 1;
    data.value = [];
    response.value =  useCita().ObtenerCita(payload,currentpage.value)

});
const pagination = ref<any>(null);
watch(()=>response.value?.data?.data?.data,()=>{
    if(response.value?.data?.data?.data){
        console.log(response.value.data.data.last_page);
        pagination.value = response.value?.data?.data;
        console.log(pagination);
        data.value = response.value.data?.data?.data;
    }
})
function editModal(cita:any){
    selectedCita.value = cita;
    showModalEdit.value =true;
}
function enviado(message:string){
    showmodal.value = false;
    if(state.value == 'Agendadas'){
        data.value = [];
        currentpage.value = 1;
        response.value =  useCita().ObtenerCita(payload,currentpage.value)
    }
    showToast({status:'created',customMessage:message})
}
function updated(message:string){
    showModalEdit.value = false;
    data.value = [];
    currentpage.value = 1;
    response.value =  useCita().ObtenerCita(payload,currentpage.value)
    showToast({status:'updated',customMessage:message})
}
function quitCard(cita:any){
    showToast({status:'status_changed',customMessage:'El estado de la cita ha sido cambiado'})
    data.value = data.value.filter((item:any)=>item.id !== cita.id)
    //response.value.data.value.data.data = response.value.data.value.data.data.filter((item:any)=>item.id !== cita.id)
}
function createdFicha(cita:any){
    console.log(cita);
    showToast({status:'created',customMessage:'La ficha medica ha sido creada'})
    data.value = data.value.filter((item:any)=>item.id !== cita.id)
}
function createdConsulta(cita:any,payload:any){
    console.log(payload);
    showToast({status:'created',customMessage:'La consulta ha sido creada'})
    const indexCita = data.value.findIndex((item:any)=>item.id === cita.id);
    data.value[indexCita].consulta = payload;
    const CitaFecha = cita.fecha.split('T')[0];
    const time = new Date(`${CitaFecha}T${cita.horario_trabajador.horario.inicio_hora}`).getTime();
    const newIndexCita = data.value.findIndex((item:any,index:number,array:any[])=>{
        const itemFecha = item.fecha.split('T')[0];
        const itemTime = new Date(`${itemFecha}T${item.horario_trabajador.horario.inicio_hora}`).getTime();
        
        if(item.consulta==null){
            return true
        }
        if(time<itemTime){
            return true
        }
        const index1 = index+1;
        if(!array[index1]){
            return true;
        }
        return false;
    })
    const myNewCita = data.value[indexCita] 
    data.value.splice(indexCita,1);
    if(newIndexCita==-1){
        data.value.splice(0,0,myNewCita )
    }else{
        data.value.splice(newIndexCita,0,myNewCita )
    }

   // data.value = data.value.filter((item:any)=>item.id !== cita.id)
}
function cambiarpagina(numero:number){
    data.value =[];
    currentpage.value = numero;
    response.value =  useCita().ObtenerCita(payload,currentpage.value)
}
const selectedCita = ref<any>(null);
</script>

<template>
<EditModalAppointment v-if="showModalEdit" :cita="selectedCita" @cerrar="showModalEdit=false" @enviado="(message)=>updated(message)"/>
<div class="flex flex-col h-full">
    <div class="sticky top-0 z-40 bg-[#eddcce] pt-3.5">
        <h1 class="w-full z-50 bg-[#523013] rounded-md px-5 py-3.5 flex justify-start items-center text-[#fcf7f2] text-3xl font-extrabold border-2 border-[#523013]">
               Citas
        </h1>
    </div>
    
    <div class="options-banner option-bar flex items-center justify-between py-2 w-full">
        <div>
        <FilterButtonCita :user="user" @search="search"/>
        </div>
        <ButtonAdd @abrirModal="showmodal = true"/>
    </div>
    <div class="wrapper-toggle">
        <ToggleType :type="'Agendadas'" :selected="state" @selected="(val) => state=val" />
        <ToggleType :type="'En proceso'" :selected="state" @selected="(val) => state=val" />
        <ToggleType :type="'Completadas'" :selected="state" @selected="(val) => state=val"/>
        <ToggleType :type="'Canceladas'" :selected="state" @selected="(val) => state=val"/>
    </div>
    <div class="cita-card-wrapper">
       <!-- <MiComponeteCita v-if="response.isLoading"/>-->
        <LoadingCitasCard v-if="response?.isFetching"/>
        <CitaCard v-for="cita in data" :key="cita.id" :cita="cita" 
        @editModal="editModal($event)" 
        @eliminado="(cita:any)=>quitCard(cita)" 
        @creado="(cita :any)=>createdFicha(cita)" 
        @onFail="(message :any)=>showToast({status:'error',customMessage:message??'Error al crear la consulta'})"
        @creadoConsulta="(cita :any,payload:any)=>createdConsulta(cita,payload)"
        />
        <div v-if="data?.length === 0 && !response?.isFetching" class="w-full h-full flex flex-col items-center justify-center">
            <p class="text-[#523013] font-bold text-xl">No se encontraron citas</p>
            <img width="200px" height="200px" src="https://cdni.iconscout.com/illustration/premium/thumb/gato-de-tablero-en-la-pagina-web-illustration-svg-download-png-10163670.png" alt="No hay citas">
        </div>
         <Pagination v-show="data?.length>0" :pages="response?.data?.data?.last_page??1" :modelValue="currentpage??1" @update:modelValue="(value)=>cambiarpagina(value)"/>
    </div>
   
</div>
    <AppointMentModalAdd v-if="showmodal" @cerrar="showmodal=false" @enviado="(message)=>enviado(message)"/>
</template>

<style scoped>
    .wrapper-toggle{
    display: flex;
    gap:5px;
    margin-bottom: 5px;
    flex-wrap: wrap;
    }
    .options-banner{
        width: 100%;
        height: fit-content;
        margin-top: 10px;
        display: flex;
    }
    .cita-card-wrapper{
        width: 100%;
        height: 100%;
        overflow-y: auto;
        display: flex;
        flex-direction: column;
        flex:1;
        gap: 10px;
    }
</style>