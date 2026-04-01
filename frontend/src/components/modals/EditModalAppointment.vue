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

console.log()
console.log('cita seleccionada')
console.log(props.cita);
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
    console.log('entro')
    const {data:value}= useCita().prefetchingEditCita(props.cita.id);
    watch(value,(nuevovalor)=>{
        prefetching.value = nuevovalor;
        //console.log(nuevovalor)
    })
}

const clientes = ref<any>(null);
const mascota = ref<any>(null);
const trabajador = ref<any>(null);
//editar tr
console.log(props.cita.horario_trabajador.trabajador.user.nombre)
const trabajadorselected = ref<any>(props.cita.horario_trabajador.trabajador);
const tipocita = ref<string>(props.cita.tipo);
console.log(props.cita.horario_trabajador.horario.inicio_hora)
const horaselected = ref<any>(props.cita.horario_trabajador);
console.log(trabajadorselected.value)
//const veterinario = ref<any>(null);
const Hora = ref<any>(null);
const fetching = ref<boolean>(false);
const descripcion = ref<string>(props.cita.descripcion);
const mascotaselected = ref<any>(props.cita.mascota);
console.log(mascotaselected.value)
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
    console.log('entro al trabajador')
    trabajador.value = nuevoValor.data.trabajadores
    console.log(trabajador.value)
    //loadingTrabajadores.value = false;
  }
  if(nuevoValor.data.horarios){
    console.log(horaselected.value)
    Hora.value = nuevoValor.data.horarios;
   // Hora.value.push(props.cita.horario_trabajador);
   validarHora()
    console.log(Hora.value);
  }
})
function validarHora(){
    console.log(props.cita.fecha);
    const fecha= props.cita.fecha.split('T')[0];
    console.log(props.cita.horario_trabajador.horario.inicio_hora)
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
            console.log('no entro al index -1')
        }
        console.log(index);
       // Hora.value.push(props.cita.horario_trabajador);
    }
    console.log(time2);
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
    fields['descripcion'] = CitaInterface.value?.descripcion
}
async function enviarDatos(){
    assignField()
    Object.keys(errores).forEach(key => {
            delete errores[key];
        });
    const result = AppointMentValidator(fields);
    Object.assign(errores,result.errors)
    if(result.isValid){
        console.log('hola');
        fetching.value = true;
        const {data,statusCode} = await useCita().updateCita(props.cita.id,CitaInterface.value);
        fetching.value = false;
        console.log(statusCode);
        if(statusCode.value == 200){
            emit('enviado',data.value?.message)
        }

    }

}
/*
function enviarDatos(){

   const {data}= useCita().updateCita(props.cita.id,CitaInterface.value);
    console.log(CitaInterface.value);
    console.log(data.value);
}
*/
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
                    <p>Dueño</p>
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
                    <p>Mascota</p>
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
                    <p>Tipo de cita</p>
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
                    <p>Trabajador</p>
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
                    <p>Horario</p>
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
                    <p>calendario</p>
                    <span class="error">{{errores?.['fecha']}}</span>
                    <CalendarComponent :allow-future="true" :isForAppointment="true" v-model:modelValue="fechaCita " :shouldBeClienteDissable="true" />
                   <!-- <input type="date" name="" value="" v-model="fechaCita">-->
                </div>
                
                
                <div>
                    <p>descripcion</p>
                    <span class="error">{{errores?.['descripcion']}}</span>
                    <textarea class="texttarea-tx" v-model="descripcion"></textarea>
                </div>
                    </div>
                </div>

                <div class="buttons-wrapper">
                <button type="button"
                        class="flex-1 py-3 font-extrabold rounded-md cursor-pointer transition-all duration-200 bg-[#fcf7f2] text-[#812c8f] hover:scale-105 hover:shadow-2xl hover:text-[#fcf7f2] hover:bg-[#812c8f]"
                        @click="enviarDatos">Enviar</button>
                <button type="button"
                        class="flex-1 py-3 font-extrabold rounded-md cursor-pointer transition-all duration-200 bg-[#fcf7f2] text-[#b51f1f] hover:scale-105 hover:shadow-2xl hover:text-[#fcf7f2] hover:bg-[#b51f1f]"
                        @click="emit('cerrar')">Cancelar</button>
                </div>

            </form>
        </div>
    </div>
</template>

<style scoped>
 .buttons-wrapper{
        margin-top:10px;
        width:100%;
        display:flex;
        align-items:center;
        justify-content: center;
        gap: 10px;
    }
.texttarea-tx{
        border:1px solid black;
        border-radius:5px;
        outline:none;
        width:280px;
        resize: none;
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
        overflow-y:auto;
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%,-50%);
        background-color: #e2d2c4;
        padding: 10px 20px;
        height:clamp(200px, 80%, 1200px);
        border-radius: 10px;
        
    }
</style>