<script setup lang="ts">
import {useUserStore} from "@/stores/user";
import {ref,watch,onMounted,onUnmounted} from "vue";
import {useCita} from "@/composables/useCita";
import vSelect from "vue-select";
import 'vue-select/dist/vue-select.css'; 
onMounted(() => document.addEventListener('click', handleClickOutside))
onUnmounted(() => document.removeEventListener('click', handleClickOutside))
const  clienteSeleccionado = ref<any>('');

watch(clienteSeleccionado,(nuevoValor)=>{
    console.log(nuevoValor);
})

const ownerRef = ref<HTMLElement|null>(null)
const pinia = useUserStore();
const awa = ref<string>('');
const owner = ref<string>('');
const showOwner = ref<boolean>(false);
const {data}= useCita().ObtenerPrefetchingCita();
const clientes = ref<any>(null);
const mascota = ref<any>(null);
const Hora = ref<any>(null);
const handleClickOutside = (event: MouseEvent) => {
  if (ownerRef.value && !ownerRef.value.contains(event.target as Node)) {
    showOwner.value = false
  }
}

/*disabled */


const mascotaDisabled = ref<boolean>(pinia.getUser.rol != 'cliente');
const veterinarioDisabled = ref<boolean>(true);
const horaDisabled = ref<boolean>(true);
/*search */
const ClienteSearch = ref<string>('');
/*permanentes*/
const permanente = ref<any>(null);
watch(clienteSeleccionado, (nuevoValor) => {
    console.log(nuevoValor);
    if(nuevoValor){
        mascotaDisabled.value=false;
    }else{
        mascotaDisabled.value=true;
    }
})

watch(data, (nuevoValor) => {
    console.log(nuevoValor);
  if (nuevoValor.data.clientes) {
    clientes.value = nuevoValor;
    permanente.value = nuevoValor;
    console.log(clientes.value)
  }
  if (nuevoValor.data.mascotas) {
    mascota.value = nuevoValor
    console.log(mascota.value);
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
    shouldBounce.value = false
     clientes.value = permanente.value
     console.log('permanente');
     console.log(clientes.value)
     console.log(permanente.value);
    ClienteSearch.value = value

    clearTimeout(timmer.value);
     timmer.value= setTimeout(async () => {
        shouldBounce.value = true
        
        if(value.length>0){
            console.log('valor: '+value);
        permanente.value = clientes.value
        const {data} =  await useCita().getClientesCitas(value)
        clientes.value = data.value
      console.log(clientes.value.data);
        }else{
            console.log('vacio')
            console.log(permanente.value);
            clientes.value = permanente.value
            console.log(clientes.value);
        }
      
    }, 2000);
}

</script>

<template>
    <div class="modal">
        <div class="wrapper-modal">
            <form @submit.prevent>
                <div v-if="pinia.getUser.rol != 'cliente'" ref="ownerRef" @keydown.enter.prevent >
                        <v-select
                            :options="clientes?.data.clientes"
                            label="nombre"
                            v-model="clienteSeleccionado"
                            @search="buscarClientes"
                            placeholder="seleccione un dueño..."
                        />
                </div>
                <div>
                    <v-select
                            :options="mascota?.data.mascotas"
                            label="nombre"
                            v-model="owo"
                            @search="buscarClientes"
                            placeholder="seleccione una mascota..."
                            :disabled="mascotaDisabled"
                        />
                </div>
                <div>
                    tipo
                </div>
                <div v-if="pinia.getUser.rol != 'trabajador'">
                    Veterinario
                </div>
                <div >
                    Hora
                </div>
                <div>
                    <button type="submit">Enviar</button>
                    <button type="button">Cancelar</button>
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
margin-top:4px;
  background-color: #F5EBE0;
  border: 0.5px solid #D4B8A0;
}

:deep(.vs__dropdown-option--highlight) {
  background-color: #C0392B;
  color: white;
}

:deep(.vs__selected) {
  color: #3B2A1A;
  background-color: #EDD9C8;
  border: 0.5px solid #D4B8A0;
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