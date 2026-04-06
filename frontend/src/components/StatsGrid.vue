<script setup lang="ts">
import { Cita } from '@/Types/Cita';
import { computed } from 'vue';

type StatsData = {
  pendientes?: number,
  usuarios?: number,
  mascotas?: number
}

const props = defineProps<{
  stats?: StatsData
  proximaCita: Cita | null
  loading: boolean
}>()

const citasPendientesCount = computed(() => {
  return props.stats?.pendientes ?? 0;
});

const modoReporte = computed(() => {
   return props.stats?.usuarios !== undefined || props.stats?.mascotas !== undefined;
});

const usuarios = computed(() => {
  return props.stats?.usuarios ?? 0;
});

const mascotas = computed(() => {
  return props.stats?.mascotas ?? 0;
});

const fechaFormato = computed(() => {
    if(!props.proximaCita) return '';
    const fecha = new Date(props.proximaCita.fecha);
    const dia = fecha.getDate().toString().padStart(2, '0');
    const mes = (fecha.getMonth() + 1).toString().padStart(2, '0'); 
    const año = fecha.getFullYear();
    return `${dia}/${mes}/${año}`;
});

const horaFormato = computed(() => {
    if(!props.proximaCita) return ''; 
    const hora = props.proximaCita.horario_trabajador?.horario?.inicio_hora;
    if(!hora) return 'Hora pendiente'
    return hora.split(':').slice(0, 2).join(':') + ' hrs';
});
</script>

<template>
  <div class="flex flex-col md:flex-row gap-6 py-2 w-full">
    
    <div class="flex-1 bg-[#fcf7f2] rounded-[20px] px-5 py-4 flex items-baseline justify-between transition-all duration-300 shadow-lg">
      <h4 class="text-[#523013] text-xl font-extrabold">Citas Pendientes</h4>
      <span v-if="loading" class="text-base font-extrabold text-[#812c8f]">
        Cargando...
      </span>
      <span v-else class="text-2xl font-extrabold text-[#812c8f]">
        {{ citasPendientesCount ?? 0 }}
      </span>
    </div>

    <div class="flex-1 bg-[#fcf7f2] rounded-[20px] px-5 py-4 flex items-center justify-between transition-all duration-300 shadow-lg">
        <h3 class="text-[#523013] text-xl font-extrabold leading-tight">Próxima cita</h3>
        <span v-if="loading" class="text-base font-extrabold text-[#b51f1f]">
        Cargando...
        </span>
        <span v-else-if="proximaCita" class="text-[#b51f1f] text-base font-bold">
            {{ fechaFormato }} - {{ horaFormato }}
        </span>
        <span v-else class="text-[#523013] text-base font-bold">
            Sin citas
        </span>
      
      <!--
      <div class="text-right flex flex-col gap-1">
        <template v-if="proximaCita">
          <p class="text-[#523013] text-[10px] font-bold opacity-60 tracking-tighter">
            {{ fechaFormato }}
          </p>
          <p class="text-[#b51f1f] text-xl font-bold">
            {{ horaFormato }}
          </p>
        </template>
        <template v-else>
          <p class="text-[#523013] text-sm font-bold italic">Sin citas</p>
        </template>
      </div>
      -->
    </div>
    
  </div>
</template>