<script setup lang="ts">
import {useUserStore} from "@/stores/user";
import {ref,watch,onMounted,onUnmounted,computed} from "vue";
import {useCita} from "@/composables/useCita";
import vSelect from "vue-select";
import 'vue-select/dist/vue-select.css'; 
onMounted(() => document.addEventListener('click', handleClickOutside))
onUnmounted(() => document.removeEventListener('click', handleClickOutside))
const  clienteSeleccionado = ref<any>('');
const emit = defineEmits<{
    (e:'cerrar'):void
}>()
watch(clienteSeleccionado,(nuevoValor)=>{
    console.log(nuevoValor);
    if(nuevoValor){}
})

const ownerRef = ref<HTMLElement|null>(null)
const pinia = useUserStore();
const awa = ref<string>('');
const owner = ref<string>('');
const showOwner = ref<boolean>(false);
const {data}= useCita().ObtenerPrefetchingCita();
const clientes = ref<any>(null);
const mascota = ref<any>(null);
const trabajador = ref<any>(null);
//editar tr
const trabajadorselected = ref<any>(null);
const veterinario = ref<any>(null);
const Hora = ref<any>(null);
const handleClickOutside = (event: MouseEvent) => {
  if (ownerRef.value && !ownerRef.value.contains(event.target as Node)) {
    showOwner.value = false
  }
}
const mascotaselected = ref<any>(null);
watch(mascotaselected,()=>{
    console.log('selecionada la amscota');
    console.log(mascotaselected.value)
})
/*disabled */


const mascotaDisabled = ref<boolean>(pinia.getUser.rol != 'cliente');
const veterinarioDisabled = ref<boolean>(true);
const horaDisabled = ref<boolean>(true);
const mascotafetch = ref<any>(null);
const tipocita = ref<string>('');
const fechaCita = ref<string>('');
watch(fechaCita,(nuevovalor)=>{
    console.log(nuevovalor);
})
watch(tipocita,(nuevovalor)=>{
    console.log(nuevovalor)
})

watch([fechaCita,trabajadorselected],([fecha,trabajador])=>{
    Hora.value =null;
    if(fecha && trabajador){
         console.log('trabajador:'+ trabajador.id)
           const {data,loading} = useCita().getDisponibilidadHora(trabajador.id,fecha);
           watch(data,(nuevadata)=>{
                Hora.value = nuevadata.data.horas
           })
    }
})

/*search */
const ClienteSearch = ref<string>('');
/*permanentes*/
const permanente = ref<any>(null);

watch(clienteSeleccionado, (nuevoValor) => {
    mascotaselected.value = null;
    if(nuevoValor){
        mascotaDisabled.value=false;
        const {data,loading } = useCita().getMascotasCitas(nuevoValor.id)
        mascota.value = data
        watch(data,(result)=>{
            mascota.value = result;
            console.log(mascota.value.mascotas)
        })
    }else{
        mascotaDisabled.value=true;
    }
})
/*
watch(mascotafetch,(nuevovalor)=>{
    console.log('entro');
    console.log(nuevovalor.data)
},{deep:true})

watch(()=>mascotafetch.value?.data,(data)=>{
    console.log(data);
})
*/
/*loaders */

const loadingClientes = ref<boolean>(false);
watch(data, (nuevoValor) => {
  if (nuevoValor.data.clientes) {
    clientes.value = nuevoValor.data.clientes;
    console.log('inicializaod de cliente')
    console.log(nuevoValor.data.clientes)
    permanente.value = nuevoValor.data.clientes;
  }
  if (nuevoValor.data.mascotas) {
    mascota.value = nuevoValor
  }
  if(nuevoValor.data.trabajador){
    console.log('entro al trabajador')
    trabajador.value = nuevoValor.data.trabajador
    console.log(trabajador.value)
  }
})

const props = defineProps<{
    message:string,
    state?:string
}>();

const shouldBounce = ref<boolean>(false);
watch(shouldBounce, () => {
    if(shouldBounce.value){
    }
})
watch()
const timmmer = ref<number|null>(null);
function timmer(){
    shouldBounce.value = false
    clearTimeout(timmer.value);
     timmer.value= setTimeout(() => {
        shouldBounce.value = true
    }, 2000);
}


const mostrarNombre = (cliente:any)=>{
    console.log(cliente.cliente.id); showOwner.value=false
    owner.value = cliente.nombre
};
function buscarClientes(value:string){
    console.log(permanente.value)
    shouldBounce.value = false
     clientes.value = permanente.value
     console.log('permanente');
    ClienteSearch.value = value

    clearTimeout(timmer.value);
    timmer.value = setTimeout(async () => {
        if (!value.length) {
            clientes.value = permanente.value
            return
        }
        loadingClientes.value = true;
        const { data, loading } = await useCita().getClientesCitas(value)
        loadingClientes.value = loading;
        clientes.value = data.value?.data?.clientes
    }, 1000);
       
}
function filtros(option:any,label:string,search:string){
    const query = search;
    return(
    label.toLowerCase().includes(query) || option.telefono?.toString().includes(query) 
    )
}
const horaselected = ref<any>(null);
const CitaInterface = computed<any>(()=>({
    fecha:fechaCita.value,
    tipo:tipocita.value,
    horario_trabajador_id:horaselected.value.id,
    mascota_id:mascotaselected.value.id
}));


function enviarDatos(){
   const {data}= useCita().citastore(CitaInterface.value);
    console.log(CitaInterface.value);
}

</script>

<template>
    <div class="modal">
        <div class="wrapper-modal">
            <form @submit.prevent>
                <div v-if="pinia.getUser.rol != 'cliente'" ref="ownerRef"  >
                    <p>Dueño</p>
                        <v-select
                            :options="clientes??[]"
                            label="nombre"
                            v-model="clienteSeleccionado"
                            @search="buscarClientes"
                            :filterable="true"
                            :filterBy="filtros"
                            placeholder="seleccione un dueño..."
                            :clearSearchOnBlur="()=>false"
                            :loading="loadingClientes"><template #no-options>0 resultados</template>
                           <template #option="option">
                                <div style="display: flex; justify-content: space-between; align-items: center; width: 100%;">
                                    <span style="overflow: hidden; text-overflow: ellipsis; white-space: nowrap; margin-right: 8px;">
                                        {{ option.nombre }}
                                    </span>
                                    <small style="color: gray; flex-shrink: 0;">
                                        {{ option.telefono }}
                                    </small>
                                </div>
                            </template>
                            <template #selected-option="option">
                                {{ option.nombre }}
                            </template>
                        </v-select>
                        
                </div>
                <div>
                    <p>Mascota</p>
                    <v-select
                            :options="mascota?.data?.mascotas??[]"
                            label="nombre"
                            v-model="mascotaselected"
                            @search="buscarClientes"
                            placeholder="seleccione una mascota..."
                            :disabled="mascotaDisabled"/>
                </div>
                <div>
                    <p>Tipo de cita</p>
                    <v-select
                            :options="[`medico`,`estetico`,'mixto']"
                            label="tipo"
                            v-model="tipocita"
                            placeholder="seleccione una mascota..."
                            :disabled="mascotaDisabled"/>
                </div>
                <div>
                    <p>calendario</p>
                    <input type="date" name="" value="" v-model="fechaCita">
                </div>
                <div v-if="pinia.getUser.rol != 'trabajador'">
                    <p>Trabajador</p>
                    <v-select
                            :options="trabajador??[]"
                            :getOptionLabel="(option)=>option.user?.nombre"
                            v-model="trabajadorselected"
                            placeholder="seleccione una mascota..."
                        />
                </div>
                <div >
                    <p>Horario</p>
                    <v-select 
                        :options="Hora??[]"
                        :getOptionLabel="(option)=>option.horario?.inicio_hora"
                        v-model="horaselected"
                        placeholder="seleccione una hora..."
                    />
                </div>
                <div>
                    <button type="submit" @click="enviarDatos">Enviar</button>
                    <button type="button" @click="emit('cerrar')">Cancelar</button>
                </div>
            </form>
        </div>
    </div>
</template>

<style scoped>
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
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%,-50%);
        background-color: #F9F5F0;
        width: clamp(200px, 80%, 1200px);
        padding: 10px 20px;
        height:clamp(200px, 80%, 1200px);
    }
</style>