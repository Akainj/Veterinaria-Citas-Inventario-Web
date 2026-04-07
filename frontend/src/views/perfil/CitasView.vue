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
import Pagination from '@/components/Pagination.vue';
import Loader from '@/components/Loader.vue';
import CatalogosContainer from '@/components/CatalogosContainer.vue';
//import { nextTick } from 'vue';
const showModalEdit = ref<boolean>(false);
const state = ref<string>('Agendadas');
const estado = ref<string>('agendada');
const response = ref<any>(null);
const showmodal = ref<boolean>(false);
const user = useUserStore();
const filtros = ref<CitaInterface>({});
//import Loader from '@/components/Loader.vue';
const payload = computed<CitaInterface>(()=>({
    ...filtros.value,
  estado:estado.value.toLowerCase().replace(' ', '_')
}));
const currentpage = ref<number>(1)

const loaderState = ref<string | null>('loading');

onMounted(()=>{
    response.value = fetching(payload,currentpage.value)
    //response.value = useCita().ObtenerCita(payload,currentpage.value);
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
    response.value?.abort();
    // await nextTick();
     currentpage.value = 1;
    data.value = [];
    response.value = fetching(payload,currentpage.value)

});
const pagination = ref<any>(null);
watch(()=>response.value?.data?.data?.data,()=>{
    if(response.value?.data?.data?.data){
        loaderState.value ='success';
        setTimeout(() => {
            loaderState.value =null;
        }, 800);
        pagination.value = response.value?.data?.data;
        data.value = response.value.data?.data?.data; 
    }
});

watch(()=>response?.value?.statusCode,()=>{
        if(response.value?.statusCode!=200 && response.value?.statusCode ){
        console.log('entro al error');
        loaderState.value ='error';
        setTimeout(() => {
            loaderState.value =null;
        }, 800);
    }
});
function editModal(cita:any){
    selectedCita.value = cita;
    showModalEdit.value =true;
}
function enviado(message:string){
    showmodal.value = false;
    if(state.value == 'Agendadas'){
        data.value = [];
        currentpage.value = 1;
       response.value = fetching(payload,currentpage.value)
    }
    showToast({status:'created',customMessage:message})
}

 function fetching(payload:any,currentpage:number){
    loaderState.value = 'loading';
    return useCita().ObtenerCita(payload,currentpage);
}

function updated(message:string){
    showModalEdit.value = false;
    data.value = [];
    currentpage.value = 1;
   response.value = fetching(payload,currentpage.value)
    showToast({status:'updated',customMessage:message})
}
function quitCard(cita:any){
    showToast({status:'status_changed',customMessage:'El estado de la cita ha sido cambiado'})
    data.value = data.value.filter((item:any)=>item.id !== cita.id)
}
function createdFicha(cita:any){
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
    response.value = fetching(payload,currentpage.value)
}
const selectedCita = ref<any>(null);
</script>

<template>
<EditModalAppointment v-if="showModalEdit" :cita="selectedCita" @cerrar="showModalEdit=false" @enviado="(message)=>updated(message)"/>
<div class="flex flex-col h-full">
    <div class="main-header w-full flex items-center justify-center py-2 px-5 mt-2 rounded-md bg-[#523013] text-[#fcf7f2]">
            <h1 class="z-50 flex text-start text-xl font-extrabold mr-auto">
                    Citas
            </h1>
            <label class="z-50 flex text-end text-sm font-medium ml-auto px-2">
                Haz click en un registro para ver todos sus datos
            </label>
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-info-icon lucide-info text-sm"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/></svg>
        </div>
    
    <div class="option-bar flex items-center justify-center py-2 w-full">
        <div >
        <FilterButtonCita :loading="!! loaderState" :user="user" @search="search"/>
        </div>
        <ButtonAdd :loading="!!loaderState" @abrirModal="showmodal = true" class=""/>
    </div>
    <div class="wrapper-toggle flex flex-1 gap-5">
        <ToggleType :type="'Agendadas'" :selected="state" @selected="(val) => state=val" />
        <ToggleType :type="'En proceso'" :selected="state" @selected="(val) => state=val" />
        <ToggleType :type="'Completadas'" :selected="state" @selected="(val) => state=val"/>
        <ToggleType :type="'Canceladas'" :selected="state" @selected="(val) => state=val"/>
    </div>
    <div class="content bg-[#52301338] mt-2 rounded-[20px] h-[80vh] flex flex-col overflow-hidden"
    :class="loaderState ? '' : 'py-2 px-5'">

    <Transition name="fade-tabla" mode="out-in">
        <div v-if="loaderState" class="w-full h-full flex justify-center items-center">
            <Loader :state="loaderState" />
        </div>

        <div v-else-if="data.length === 0 && loaderState!='loading'" class="w-full h-full flex flex-col justify-center items-center text-[#523013]">
            <p class="text-[#523013] font-bold text-xl">No se encontraron citas</p>
            <img width="200px" height="200px" src="https://cdni.iconscout.com/illustration/premium/thumb/gato-de-tablero-en-la-pagina-web-illustration-svg-download-png-10163670.png" alt="No hay citas">
        </div>

        <div v-else class="w-full h-full flex flex-col min-h-0">
            <CatalogosContainer :header="false">
                <template #content-cards>
                    <CitaCard v-for="cita in data" :key="cita.id" :cita="cita"  :main="true"
                    @editModal="editModal($event)" 
                    @eliminado="(cita:any)=>quitCard(cita)" 
                    @creado="(cita :any)=>createdFicha(cita)" 
                    @onFail="(message :any)=>showToast({status:'error',customMessage:message??'Error al crear la consulta'})"
                    @creadoConsulta="(cita :any,payload:any)=>createdConsulta(cita,payload)"
                    />    
                </template>

                <template #pagination>
                    <Pagination v-show="data?.length>0" :pages="response?.data?.data?.last_page??1" :modelValue="currentpage??1" @update:modelValue="(value)=>cambiarpagina(value)"/>
                </template>
            </CatalogosContainer>
        </div>
    </Transition>
    </div>
</div>
    <AppointMentModalAdd v-if="showmodal" @cerrar="showmodal=false" @enviado="(message)=>enviado(message)"/>
</template>


<style scoped>
.fade-tabla-enter-active,
.fade-tabla-leave-active {
  transition: opacity 0.2s ease;
}

.fade-tabla-enter-from,
.fade-tabla-leave-to {
  opacity: 0;
}
</style>