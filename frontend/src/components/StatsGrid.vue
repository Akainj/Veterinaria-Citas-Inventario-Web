<script setup lang="ts">
import { Cita } from '@/Types/Cita';
import { computed } from 'vue';

type StatsData = {
  pendientes?: number,
  usuarios?: number,
  mascotas?: number
}

// LÓGICA: Mantenemos el prop "loading" del primer componente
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
  <!-- DISEÑO: Usamos la estructura y clases del segundo componente -->
  <div class="flex flex-col md:flex-row gap-6 p-4 w-full">
    
    <!-- TARJETA 1: Pendientes / Nuevos Usuarios -->
    <div class="flex-1 bg-[#f2e9e0] border-2 border-[#e5d5c5] rounded-3xl p-7 flex items-center justify-between transition-all duration-300 hover:border-[#d4a373] shadow-sm">
      <div class="flex flex-col gap-1">
        <span class="text-[#4a2c10] text-[10px] font-bold uppercase opacity-60 tracking-wider">
          {{ modoReporte ? 'Registros' : 'Citas' }}
        </span>
        <h4 class="text-[#4a2c10] text-2xl font-black">
          {{ modoReporte ? 'Nuevos Usuarios' : 'Pendientes' }}
        </h4>
      </div>

      <!-- LÓGICA: Estado de Carga vs Datos Reales -->
      <div v-if="loading" class="text-lg font-extrabold text-[#812c8f] animate-pulse">
        Cargando...
      </div>
      <div v-else class="text-[#8b0000] text-5xl font-black">
        {{ modoReporte ? usuarios : citasPendientesCount }}
      </div>
    </div>

    <!-- TARJETA 2: Próxima Cita / Nuevas Mascotas -->
    <div class="flex-1 bg-[#f2e9e0] border-2 border-[#e5d5c5] rounded-3xl p-7 flex items-center justify-between transition-all duration-300 hover:border-[#d4a373] shadow-sm">
      <div class="flex flex-col gap-1">
        <h3 class="text-[#4a2c10] text-2xl font-black leading-tight">
          {{ modoReporte ? 'Nuevas Mascotas' : 'Próxima cita' }}
        </h3>
        <!-- Solo mostramos la mascota si no está cargando y no estamos en modo reporte -->
        <span v-if="proximaCita && !modoReporte && !loading" class="text-[#BE570D] text-[11px] font-bold uppercase tracking-widest opacity-80">
            {{ proximaCita.mascota.nombre }}
        </span>
      </div>
      
      <div class="text-right flex flex-col gap-1">
        <!-- LÓGICA: Estado de Carga -->
        <template v-if="loading">
          <p class="text-lg font-extrabold text-[#b51f1f] animate-pulse">Cargando...</p>
        </template>
        
        <!-- Datos de Reporte -->
        <template v-else-if="modoReporte">
           <div class="text-[#8b0000] text-5xl font-black">
             {{ mascotas }}
           </div>
        </template>
        
        <!-- Datos de Próxima Cita -->
        <template v-else-if="proximaCita">
          <p class="text-[#4a2c10] text-[10px] font-bold opacity-60 tracking-tighter">
            {{ fechaFormato }}
          </p>
          <p class="text-[#4a2c10] text-xl font-black">
            {{ horaFormato }}
          </p>
        </template>
        
        <!-- Sin Datos -->
        <template v-else>
          <p class="text-[#4a2c10]/40 text-sm font-bold italic">Sin citas</p>
        </template>
      </div>
    </div>
    
  </div>
</template>