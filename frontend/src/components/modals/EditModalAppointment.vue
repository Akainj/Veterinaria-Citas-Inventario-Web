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
    <div class="modal">
        <div class="wrapper-modal">
            <form @submit.prevent>
                <div class="form">
                    <div>
                        <div v-if="pinia.getUser.rol != 'cliente'">
                    <p class="text-color font-size-text">Dueño</p>
                        <v-select
                            :disabled="true"
                            :options="clientes??[]"
                            label="nombre"
                            v-model="clienteSeleccionado"
                            placeholder="seleccione un dueño..."
                            :clearSearchOnBlur="()=>false">
                            <template #no-options>0 resultados</template>
                            <template #option="option:any">
                                <div style="display: flex; justify-content: space-between; align-items: center; width: 100%;">
                                    <span style="overflow: hidden; text-overflow: ellipsis; white-space: nowrap; margin-right: 8px;">
                                        {{ option?.nombre }}
                                    </span>
                                    <small style="color: gray; flex-shrink: 0;">
                                        {{ option?.telefono }}
                                    </small>
                                </div>
                            </template>
                            <template #selected-option="option:any">
                                {{ option.nombre }}
                            </template>
                        </v-select>
                        
                    </div>
                    <div>
                    <p class="text-color font-size-text">Mascota</p>
                    <span class="error"> {{errores?.['mascota']}}</span>
                    <v-select
                            :options="mascota?.data?.mascotas??[]"
                            label="nombre"
                            v-model="mascotaselected"
                            placeholder="seleccione una mascota..."
                            :searchable="false"
                            :loading="false"
                            :disabled="dissable()">
                            <template #no-options>0 resultados</template>
                    </v-select>
                    </div>
                    <div>
                    <p class="text-color font-size-text">Tipo de cita</p>
                    <span class="error">{{errores?.['tipo']}}</span>
                    <v-select
                            :options="[`medico`,`estetico`,'mixto']"
                            label="tipo"
                            v-model="tipocita"
                            :searchable="false"
                            placeholder="seleccione un tipo de cita."
                            :disabled="dissable()"/>
                    </div>

                    <div v-if="pinia.getUser.rol != 'trabajador'">
                    <p class="text-color font-size-text">Trabajador</p>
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
                    <p class="text-color font-size-text">Horario</p>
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
                        <<template #no-options>
                            0 resultados
                        </template>
                    </v-select>
                    </div>
                    </div>
        <!--aqui divide-->
                    <div>
                        <div>
                    <p class="text-color font-size-text">calendario</p>
                    <span class="error">{{errores?.['fecha']}}</span>
                    <CalendarComponent :allow-future="true" :isForAppointment="true" v-model:modelValue="fechaCita " :shouldBeClienteDissable="true" />
                   <!-- <input type="date" name="" value="" v-model="fechaCita">-->
                </div>
                
                
                
                    </div>
                </div>
                <div>
                    <p class="text-color font-size-text">descripcion</p>
                    <span class="error">{{errores?.['descripcion']}}</span>
                    <textarea class="text-tarea" v-model="descripcion"></textarea>
                </div>
                <div class="buttons-wrapper">
                <button type="button"
                        class=" btn-hover flex-1 py-3 font-extrabold rounded-md cursor-pointer transition-all duration-200 bg-[#fcf7f2] text-[#812c8f] hover:scale-105 hover:shadow-2xl hover:text-[#fcf7f2] hover:bg-[#812c8f]"
                        @click="enviarDatos" :disabled="fetching"><div v-if="fetching" class="loader"></div><span v-else>Aceptar</span></button>
                <button type="button"
                        class="flex-1 py-3 font-extrabold rounded-md cursor-pointer transition-all duration-200 bg-[#fcf7f2] text-[#b51f1f] hover:scale-105 hover:shadow-2xl hover:text-[#fcf7f2] hover:bg-[#b51f1f]"
                        @click="emit('cerrar')" :disabled="fetching">Cancelar</button>
                </div>

            </form>
        </div>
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
    .error{
        color: #C0392B;
        font-size: 12px;
    }
 .buttons-wrapper{
        margin-top:10px;
        width:100%;
        display:flex;
        align-items:center;
        justify-content: center;
        gap: 10px;
    }
.text-tarea{
    margin-top:10px;
    outline:none;
    border: 1px solid #a7825d;
    color: #3B2A1A;
    background-color: #f0e6da;
    border-radius: 8px;
    resize: none;
    padding: 8px;
    width:100%
}
.text-tarea:focus{
    border: 1px solid #BE570D;
    box-shadow: 0 0 5px rgba(190, 87, 13, 0.5);
}
.form{
        gap:1rem;
        width:100%;
        height:100%;
        display:grid;
        grid-template-columns:1fr 1fr;
    }
    :deep(.vs__dropdown-toggle) {
        width:200px;
  background-color: #F5EBE0;
  border: 0.5px solid #D4B8A0;
  border-radius: 8px;
  padding: 4px 8px;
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
:deep(.vs__search){
    background-color:transparent;
}
:deep(.vs__open-indicator){
    background-color:transparent;
}
:deep(.vs__clear){
    background-color:transparent;
}
:deep(.vs__selected) {
  color: #3B2A1A;
  background-color: #EDD9C8;
  border: 0.5px solid #D4B8A0;
  white-space: nowrap;
}
.searcher-input{
    width:200px;
    background-color: blue;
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
        border-radius:20px;
        overflow-y:auto;
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%,-50%);
        background-color: #F5EFE6;
        padding: 10px 20px;
        height:clamp(200px, 80%, 1200px);
        border-radius: 10px;
        
    }
    .text-color{
    color: #a7825d;
}
.font-size-text{
    font-size:14px;
    margin-top: 3px;
  margin-bottom: 5px;
}
</style>