<script setup lang="ts">
import CalendarComponente from '@/components/CalendarComponent.vue';
import {ref,computed,watch} from 'vue';
import vSelect from "vue-select";
import { createPopper } from '@popperjs/core'
import {useCita} from '@/composables/useCita.ts';
import 'vue-select/dist/vue-select.css'; 
import type {PrediagnosticoInterface} from '@/interfaces/CitaForm.ts'

const props = defineProps<{
    cita:any
}>();

const emit = defineEmits<{
    (e:'cerrar')
}>();
console.log(props.cita);

const dueño = ref<string>(props.cita.mascota.cliente.user.nombre);
const mascota = ref<string>(props.cita.mascota.nombre);
const animal = ref<string>(props.cita.mascota.raza.animal.perro)
const raza = ref<string>(props.cita.mascota.raza.nombre)
const descripcion = ref<string>(props.cita.descripcion??'esta cita no tiene descripcion')
const trabajador = ref<string>(props.cita.horario_trabajador.trabajador.user.nombre)
const descripcion_consulta = ref<string>('');
const tipocita = ref<string>(props.cita.tipo)
const prediagnostico = ref<string>('');
const payload = computed<PrediagnosticoInterface>(()=>{
    return {
            prediagnostico: prediagnostico.value,
            descripcion_consulta: descripcion_consulta.value
        }
})
console.log(descripcion.value);
const enviarDatos = ()=>{
    const data = {
        ...payload.value,
        cita_id:props.cita.id
    }
    const citaStore=  useCita().consultaStore(data);
    console.log(citaStore)
    watch(citaStore.data, () => {
        console.log(citaStore.data.value);
    });
    watch(citaStore.statusCode, () => {
        console.log(citaStore.statusCode.value);
        if(citaStore.statusCode.value == 201){
            emit('cerrar');
        }
    });
    watch(citaStore.isFetching, () => {
        console.log(citaStore.isFetching.value);
    });
};


</script>

<template>
    <div class="modal">
        <div class="wrapper-modal">
            <form @submit.prevent>
                <div>
                    <p>Dueño</p>
                    <p> {{dueño}}</p>
                </div>
                <div>
                    <p>Mascota</p>
                    <p> {{mascota}}</p>
                </div>
                <div>
                    <p>Tipo de cita</p>
                    <p>{{tipocita}}</p>
                        
                </div>
                <div >
                    <p>Trabajador</p>
                   <p>{{trabajador}}</p>
                </div>
                <div>
                    <p>descripcion</p>
                    <p>{{descripcion}}</p>
                </div>
                <div>
                    <p>prediagnostico</p>
                    <textarea rows="2" cols="60" v-model="prediagnostico" class="description-text-tarea" :placeholder="'ingrese el diagnostico'"></textarea>
                </div>
                <div>
                    <p>descripcion de la consulta</p>
                    <textarea rows="2" cols="60" v-model ="descripcion_consulta" class="description-text-tarea" :placeholder="'ingrese una descripcion breve de la consulta'"></textarea>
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
    .description-text-tarea{
        resize:none;
    }
    :deep(.vs__actions){
        display:none;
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
        padding: 10px 20px;
    }
</style>