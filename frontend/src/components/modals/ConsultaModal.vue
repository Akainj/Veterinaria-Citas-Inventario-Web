<script setup lang="ts">
//import CalendarComponente from '@/components/CalendarComponent.vue';
import {ref,computed,watch,reactive} from 'vue';
//import vSelect from "vue-select";
//import { createPopper } from '@popperjs/core'
import {useCita} from '@/composables/useCita.ts';
import 'vue-select/dist/vue-select.css'; 
import {PreconsutaValidator} from '@/validations/AuthValidation.ts';
//import type {PrediagnosticoInterface} from '@/interfaces/CitaForm.ts'

const props = defineProps<{
    cita:any
}>();

const emit = defineEmits<{
    (e:'cerrar'):void,
    (e:'onFail',message:string):void,
    (e:'creadoConsulta',payload:any):void
}>();
console.log(props.cita);

const dueño = ref<string>(props.cita.mascota.cliente.user.nombre);
const mascota = ref<string>(props.cita.mascota.nombre);
//const animal = ref<string>(props.cita.mascota.raza.animal.perro)
//const raza = ref<string>(props.cita.mascota.raza.nombre)
const descripcion = ref<string>(props.cita.descripcion??'esta cita no tiene descripcion')
const trabajador = ref<string>(props.cita.horario_trabajador.trabajador.user.nombre)
//const descripcion_consulta = ref<string>('');
const tipocita = ref<string>(props.cita.tipo)
const prediagnostico = ref<string>('');
const errores = reactive<Record<string,string>>({});
const fields = reactive<Record<string,string>>({});
fields['prediagnostico'] = prediagnostico.value;
const payload = computed<any>(()=>{
    
    return {
            pre_diagnostico: prediagnostico.value,
        }
})
console.log(descripcion.value);
const enviarDatos = ()=>{
    Object.keys(errores).forEach(key => {
            delete errores[key];
        });
        fields['prediagnostico'] = prediagnostico.value;
        console.log(fields);
    const result = PreconsutaValidator(fields);
    console.log(result);
    Object.assign(errores,result.errors);
    if(!result.isValid){
        return;   
    }

    const data = {
        ...payload.value,
        cita_id:props.cita.id
    }
    console.log('llego')
    const citaStore=  useCita().consultaStore(data);
    watch([citaStore.statusCode,citaStore.data], () => {
        console.log(citaStore.statusCode.value);
        if(citaStore.statusCode.value == 201 && citaStore.data.value){
            console.log('entro al true del code 201')
            console.log(citaStore.data);
            emit('creadoConsulta', citaStore.data.value.data);
        }else if(citaStore.statusCode.value && citaStore.data.value){
            emit('onFail',citaStore?.data?.value?.message);
        }else{
            console.error('algo muy raro acaba de pasar')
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
            <h3 class="header-consulta">Consulta: {{mascota}}</h3>
            <div class="linea-separadora"></div>
            <form @submit.prevent>
                <div class="form-group">
                    <div class="form-group-left">
                        <div>
                            <p class="text-color font-size-text">Dueño</p>
                            <p class="info-p-cita"> {{dueño}}</p>
                        </div> 
                        <div>
                            <p class="text-color font-size-text">Tipo de cita</p>
                            <p class="info-p-cita">{{tipocita}}</p>    
                        </div>
                    </div>

                    <div class="form-group-rigth">
                        <div>
                            <p class="text-color font-size-text">Mascota</p>
                            <p class="info-p-cita"> {{mascota}}</p>
                        </div>
                        <div >
                            <p class="text-color font-size-text">Trabajador</p>
                            <p class="info-p-cita">{{trabajador}}</p>
                        </div>
                    </div>
                </div>
                <div>
                    <p class="text-color font-size-text">descripcion</p>
                    <p class="info-p-cita">{{descripcion}}</p>
                </div>
            <div class="linea-separadora"></div>
                <div>
                    <p class="text-color font-size-text">prediagnostico</p>
                    <span>{{errores['prediagnostico']}}</span>
                    <textarea rows="2" cols="60" v-model="prediagnostico" class="description-text-tarea text-tarea-consulta "  :placeholder="'Ingrese el diagnostico inicial'"></textarea>
                </div>
            <div class="linea-separadora"></div>
                <div class="btn-wrapper">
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
.header-consulta{
    color:#4B2E2B;
    font-size:20px;
    font-weight:bold;
}
.btn-wrapper{
    margin-top:20px;
        width:100%;
        display:flex;
        align-items:center;
        justify-content: center;
        gap: 10px;
}
.text-tarea-consulta{
    margin-top:10px;
    outline:none;
    border: 1px solid #a7825d;
    color: #3B2A1A;
    background-color: #f0e6da;
    border-radius: 8px;
    resize: none;
    padding: 8px;
}
.text-tarea-consulta:focus{
    border: 1px solid #BE570D;
    box-shadow: 0 0 5px rgba(190, 87, 13, 0.5);
}
.info-p-cita{
    border: 1px solid #a7825d;
    background-color: #f0e6da;
    padding: 4px 8px;
    border-radius: 4px;
    margin-top:3px;
    margin-bottom:5px;
}
.text-color{
    color: #a7825d;
}
.font-size-text{
    font-size:14px;
}
    .linea-separadora{
    width:100%;
    height:1px;
    background-color:#D7CCC8;
    margin:10px 0px;
    }
 .form-group{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:20px;
 }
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
        border-radius: 20px;
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%,-50%);
        background-color: #F9F5F0;
        padding: 10px 20px;
    }
</style>