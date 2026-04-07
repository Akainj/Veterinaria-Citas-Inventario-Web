<script setup lang="ts">
import {useUserStore} from "@/stores/user";
import {ref,watch,computed,reactive} from "vue";
import {useCita} from "@/composables/useCita";
import CalendarComponent from "@/components/CalendarComponent.vue";
import vSelect from "vue-select";
import { createPopper } from '@popperjs/core';
import 'vue-select/dist/vue-select.css'; 
import {AppointMentValidator} from '@/validations/AuthValidation.ts';
/*
onMounted(() => document.addEventListener('click', handleClickOutside))
onUnmounted(() => document.removeEventListener('click', handleClickOutside))
*/

const emit = defineEmits<{
    (e:'cerrar'):void,
    (e:'enviado',message:string):void
}>()

const props = defineProps<{
    cita:any
}>();


const pinia = useUserStore();
const  clienteSeleccionado = ref<string>(props.cita.mascota.cliente.user.nombre);
//popper widht --> width:any
function withPopper(dropdownList:any, component:any, { width }:any) {
    dropdownList.style.width = width
    const popper = createPopper(component.$refs.toggle, dropdownList, {
        placement: 'top',  // o 'bottom', 'auto'
        modifiers: [
            { name: 'offset', options: { offset: [0, -1] } }
        ]
    })
    return () => popper.destroy()
}
const prefetching = ref<any>(null);
//const showOwner = ref<boolean>(false);
if(pinia.getUser.rol!='cliente'){

    const {data:value}= useCita().prefetchingEditCita(props.cita.id);
    watch(value,(nuevovalor)=>{
        prefetching.value = nuevovalor;

    })
}

const clientes = ref<any>(null);
const mascota = ref<any>(null);
const trabajador = ref<any>(null);
//editar tr

const trabajadorselected = ref<any>(props.cita.horario_trabajador.trabajador);
const tipocita = ref<string>(props.cita.tipo);
const horaselected = ref<any>(props.cita.horario_trabajador);
//const veterinario = ref<any>(null);
const Hora = ref<any>(null);
const fetching = ref<boolean>(false);
const descripcion = ref<string>(props.cita.descripcion);
const mascotaselected = ref<any>(props.cita.mascota);
/*disabled */
/*search */
const errores = reactive<Record<string,string>>({});
const fields = reactive<Record<string,string>>({});
const loadingMascotas = ref<boolean>(false);
const loadingHoras = ref<boolean>(false);
//const shouldBounce = ref<boolean>(false);
/*permanentes*/

//const mascotaDisabled = ref<boolean>(pinia.getUser.rol != 'cliente');
//const veterinarioDisabled = ref<boolean>(true);
const horaDisabled = ref<boolean>(true);
//const mascotafetch = ref<any>(null);
const fechaCita = ref<string>(props.cita.fecha.slice(0,10));
const abortable = ref<(()=>void)|null>(null);
const CitaInterface = computed<any>(()=>({
    fecha:fechaCita.value,
    tipo:tipocita.value,
    horario_trabajador_id:horaselected.value?.id,
    mascota_id:mascotaselected.value?.id,
    descripcion:descripcion.value
}));

if(pinia.getUser.rol=='cliente'){
    loadingMascotas.value = true;
}

watch(prefetching, (nuevoValor) => {
  if (nuevoValor.data.mascotas) {
    mascota.value = nuevoValor
    loadingMascotas.value = false
  }
  if(nuevoValor.data.trabajadores){
    trabajador.value = nuevoValor.data.trabajadores
    //loadingTrabajadores.value = false;
  }
  if(nuevoValor.data.horarios){
    Hora.value = nuevoValor.data.horarios;
   // Hora.value.push(props.cita.horario_trabajador);
   validarHora()
  }
})
function validarHora(){

    const fecha= props.cita.fecha.split('T')[0];

    const time = new Date(`${fecha}T${props.cita.horario_trabajador.horario.inicio_hora}`).getTime();
    const time2 = new Date().getTime();
    if(time>time2){
        const index = Hora.value.findIndex((i:any)=>{
            return props.cita.horario_trabajador.horario.inicio_hora<i.horario.inicio_hora
        });
        if(index == -1){
            Hora.value.push(props.cita.horario_trabajador);
        }else{
            Hora.value.splice(index,0,props.cita.horario_trabajador);

        }

       // Hora.value.push(props.cita.horario_trabajador);
    }

}
watch([fechaCita,trabajadorselected],([fecha,trabajador])=>{
    Hora.value =null;
        abortable.value?.();
    horaselected.value = null;
    horaDisabled.value = true;
    if(fecha && trabajador){
            loadingHoras.value = true
            const {data,abort} = useCita().getDisponibilidadHora(trabajador.id,fecha);
            abortable.value = abort
            watch(data,(nuevadata)=>{
                horaDisabled.value =false;
                loadingHoras.value = false;
                Hora.value = nuevadata.data.horas
           })
    }
})





/*loaders */


function assignField(){
    if(pinia.getUser.rol!='trabajador'){
        fields['trabajador'] = trabajadorselected.value?.id
    }
    fields['fecha'] = CitaInterface.value?.fecha
    fields['tipo'] = CitaInterface.value?.tipo
    fields['horario'] = CitaInterface.value?.horario_trabajador_id
    fields['mascota'] = CitaInterface.value?.mascota_id
    fields['descripcion'] = CitaInterface.value?.descripcion?.trim()
}
async function enviarDatos(){
    assignField()
    Object.keys(errores).forEach(key => {
            delete errores[key];
        });
    const result = AppointMentValidator(fields);
    Object.assign(errores,result.errors)
    if(result.isValid){

        fetching.value = true;
        const {data,statusCode} = await useCita().updateCita(props.cita.id,CitaInterface.value);
        fetching.value = false;

        if(statusCode.value == 200){
            emit('enviado',data.value?.message)
        }

    }

}

const dissable = ()=>{
    if(pinia.getUser.rol =='cliente'){
        return true;
    }else{
        return false;
    }
}
</script>

<template>
    
    <div class="modal-fondo fixed flex justify-center items-center inset-0 bg-black/40 backdrop-blur-sm transition-all duration-300" style="z-index: 9999999">
        <div class="rounded-[20px] p-5 bg-[#e2d2c4] shadow-[0_10px_30px_rgba(0,0,0,0.15)] flex flex-col max-h-[90vh]">
            <h2 class="text-2xl font-extrabold text-[#523013]">Editar cita</h2>
            <form @submit.prevent >
                <div class="form flex flex-col pt-2 border-t-2 border-[#a07a58]">
                    <div class="grid grid-cols-2">
                        <div class="selects mr-2 w-76">
                            <div v-if="pinia.getUser.rol != 'cliente'">
                            <p class="block text-[#523013] font-bold">Dueño</p>
                            <span class="error">{{errores?.['cliente']}}</span>
                                <v-select
                                    :disabled="true"
                                    :options="clientes??[]"
                                    label="nombre"
                                    v-model="clienteSeleccionado"
                                    :filterable="true"
                                    placeholder="Seleccione un dueño..."
                                    :clearSearchOnBlur="()=>false">
                                    <template #no-options>0 resultados</template>
                                    <template #option="option:any">
                                        <div style="display: flex; justify-content: space-between; align-items: center; width: 100%;">
                                            <span style="overflow: hidden; text-overflow: ellipsis; white-space: nowrap; margin-right: 8px;">
                                                {{ option.nombre }}
                                            </span>
                                            <small style="color: gray; flex-shrink: 0;">
                                                {{ option.telefono }}
                                            </small>
                                        </div>
                                    </template>
                                    <template #selected-option="option:any">
                                        {{ option.nombre }}
                                    </template>
                                </v-select>    
                            </div>
                            <div>
                                <p class="block text-[#523013] font-bold">Mascota</p>
                                <span class="error"> {{errores?.['mascota']}}</span>
                                <v-select
                                    :options="mascota?.data?.mascotas??[]"
                                    label="nombre"
                                    v-model="mascotaselected"
                                    placeholder="Seleccione una mascota..."
                                    :searchable="false"
                                    :loading="false"
                                    :disabled="dissable()">
                                    <template #no-options>0 resultados</template>
                                </v-select>
                            </div>
                            <div>
                                <p class="block text-[#523013] font-bold">Tipo de cita</p>
                                <span class="error">{{errores?.['tipo']}}</span>
                                <v-select
                                    :options="[`medico`,`estetico`,'mixto']"
                                    label="tipo"
                                    v-model="tipocita"
                                    :searchable="false"
                                    placeholder="Seleccione un tipo de cita."
                                    :disabled="dissable()"/>
                            </div>
                            <div v-if="pinia.getUser.rol != 'trabajador'">
                                <p class="block text-[#523013] font-bold">Trabajador</p>
                                <span class="error"> {{errores?.['trabajador']}}</span>
                                <v-select
                                    :options="trabajador??[]"
                                    :getOptionLabel="(option:any)=>option.user.nombre"
                                    :searchable="false"
                                    :disabled="dissable()"
                                    :loading="false"
                                    v-model="trabajadorselected"
                                    placeholder="seleccione un trabajador"
                                />
                            </div>
                            <div >
                                <p class="block text-[#523013] font-bold">Horario</p>
                                <span class="error">{{errores?.['horario']}}</span>
                                <v-select 
                                    :options="Hora??[]"
                                    :getOptionLabel="(option:any)=>option.horario?.inicio_hora"
                                    v-model="horaselected"
                                    :loading="loadingHoras"
                                    :searchable="false"
                                    :disabled="dissable()"
                                    :calculate-position=" withPopper"
                                    append-to-body
                                    
                                    placeholder="seleccione una hora...">
                                    <template #no-options>
                                        0 resultados
                                    </template>
                                </v-select>
                            </div>
                        </div>
                        <div class="calendar ml-2">
                            <p class="block text-[#523013] font-bold">Calendario</p>
                            <span class="error">{{errores?.['fecha']}}</span>
                            <CalendarComponent :allow-future="true" :isForAppointment="true" v-model:modelValue="fechaCita"   />
                        </div>
                    </div>

                    <div>
                    <p class="block text-[#523013] font-bold">Descripción</p>
                    <span class="error">{{errores?.['descripcion']}}</span>
                    <textarea class="text-tarea modal-input w-full py-3 px-4  rounded-md bg-[#fcf7f2] box-border font-extrabold text-[#523013] border-b-2 border-b-[#812c8f] resize-none"  v-model="descripcion"></textarea>

                    <div class="flex gap-3.75 justify-center mt-5 pt-4 border-t-2 border-[#a07a58]">
                        <button type="button"
                        class=" btn-hover flex-1 py-3 font-extrabold rounded-md cursor-pointer transition-all duration-200 bg-[#fcf7f2] text-[#b51f1f] hover:scale-105 hover:shadow-2xl hover:text-[#fcf7f2] hover:bg-[#b51f1f]"
                        @click="emit('cerrar')" :disabled="fetching">Cerrar</button>
                        <button type="button"
                                class=" btn-hover flex-1 py-3 font-extrabold rounded-md cursor-pointer transition-all duration-200 bg-[#fcf7f2] text-[#812c8f] hover:scale-105 hover:shadow-2xl hover:text-[#fcf7f2] hover:bg-[#812c8f]"
                                @click="enviarDatos" :disabled="fetching"><div v-if="fetching" class="loader">
                                </div><span v-else>Aceptar</span>
                        </button>
                </div> 
                </div>
                </div>
            </form>
        </div>
    </div>
</template>

<style scoped>
@reference "tailwindcss";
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
    .error{
        @apply text-sm text-[#b51f1f] font-bold;
    }
    
    :deep(.vs__dropdown-toggle) {
        @apply w-full w-full py-1 px-2 rounded-md bg-[#fcf7f2] cursor-pointer  font-medium text-[#523013] border-b-2 border-b-[#812c8f] overflow-hidden;
}

:deep(.vs__search) {
  color: #3B2A1A;
}

:deep(.vs__dropdown-menu) {
    width:200px;
    max-height:200px;
margin-top:4px;
  background-color: #F5EBE0;
  border: 0.5px solid #D4B8A0;
}
:depp(.vs_no-options){
    display: none;
}
:deep(.vs__dropdown-option--highlight) {
  background-color: #C0392B;
  color: white;
}
:deep(.vs__selected-options){
    flex-wrap:nowrap;
    overflow-y:auto;
    scrollbar-width: none;
}
:deep(.vs__selected) {
  color: #3B2A1A;
  background-color: #EDD9C8;
  border: 0.5px solid #D4B8A0;
  white-space: nowrap;
}
.searcher-input{
    width:200px;
    }
.wrapper-results{
        width:clamp(150px,100%,300px);
        background-color: #A9F5F0;
        margin-top: 10px;
        max-height: 100px;
        overflow-y: auto;
    }

        .searcher-modal{
        position: absolute;
        z-index: 100;
        
 }
    .searcher{
        display: inline-block;
        width:200px;
        cursor: pointer;
        color: gray;
        background-color: #A9F5F0;
    }
    
</style>