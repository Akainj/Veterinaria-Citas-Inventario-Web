<script setup lang="ts">
import ButtonAccept from '@/components/ButtonAccept.vue';
import Dots from '@/components/Dots.vue';
const props = defineProps<{
    cita: any
}>();
console.log(props.cita);
</script>

<template>
    <div class="card-wrapper">
        <div>
            
        </div>
            <div>
                <p class="tittle">{{cita.mascota.nombre}}</p>
                <div class="time-wrapper">
                    <p class="subtitle">Fecha: </p><span class="time-color">{{cita.fecha.slice(0,10).split('-').reverse().join('/')}}</span>
                    <p class="subtitle">Hora</p><span >{{cita.horario_trabajador.horario.inicio_hora.slice(0,5)}}</span>
                </div>
                <p class="subtitle">Motivo:</p>
                <div class="sub-wrapper">
                    <p class="text-info-card">{{cita.descripcion ?? 'no se especifico un motivo'}}</p>
                    <ButtonAccept v-if="cita.estado==='en_proceso'" :message="'Iniciar consulta'" :state="'En proceso'"/>
                    <ButtonAccept v-else-if="cita.estado==='agendada'" :message="'Aceptar'" :state="'Agendada'"/>
                    <ButtonAccept v-else-if="cita.estado==='realizada'" :message="'ver consulta'" :state="'Completada'"/>
                    <p v-else-if="cita.estado==='cancelada'" class="cancel-text">Cancelada</p>
                </div>
                
            
        </div>
    </div>
</template>
   

<style scoped>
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
        position: relative;
        background-color: #edd9c8;
        box-shadow: 0px 4px 4px rgba(0, 0, 0, 0.05);
        padding: 16px;
        border-radius: 10px;
        border: 1.5px solid #D7CCC8;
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