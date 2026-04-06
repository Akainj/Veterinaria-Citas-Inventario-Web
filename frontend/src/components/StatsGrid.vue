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
}>();

const modoReporte = computed(() => {
  return props.stats?.usuarios !== undefined || props.stats?.mascotas !== undefined;
});

const valorPrincipal = computed(() => {
  if (modoReporte.value) return props.stats?.usuarios ?? 0;
  return props.stats?.pendientes ?? 0;
});

const valorSecundario = computed(() => {
  if (modoReporte.value) return props.stats?.mascotas ?? 0;
  return null;
});

const fechaFormato = computed(() => {
    if(!props.proximaCita) return '';
    const fecha = new Date(props.proximaCita.fecha);
    return fecha.toLocaleDateString('es-ES', { day: '2-digit', month: '2-digit', year: 'numeric' });
});

const horaFormato = computed(() => {
    const hora = props.proximaCita?.horario_trabajador?.horario?.inicio_hora;
    if(!hora) return 'Pendiente';
    return hora.split(':').slice(0, 2).join(':') + ' hrs';
});
</script>

<template>
  <div class="flex flex-col md:flex-row gap-6 py-4 w-full">
    
    <div class="flex-1 bg-[#fcf7f2] rounded-[20px] p-5 flex items-center justify-between transition-all duration-300 shadow-lg">
      <div class="flex flex-col gap-1">
        <span class="text-[#4a2c10] text-[10px] font-bold uppercase opacity-60">
          {{ modoReporte ? 'Registros Globales' : '' }}
        </span>
        <h4 class="text-[#523013] text-xl font-black">
          {{ modoReporte ? 'Nuevos Usuarios' : 'Citas Pendientes' }}
        </h4>
      </div>

      <div v-if="loading">
        <p class="text-[#812c8f] text-base font-bold">Cargando...</p> 
      </div>
      <div v-else class="text-[#812c8f] text-2xl font-bold">
        {{ valorPrincipal }}
      </div>
    </div>

    <div class="flex-1 bg-[#fcf7f2] rounded-[20px] p-5 flex items-center justify-between transition-all duration-300 shadow-lg">
      <div class="flex flex-col gap-1">
        <h3 class="text-[#523013] text-xl font-black leading-tight">
          {{ modoReporte ? 'Nuevas Mascotas' : 'Próxima Cita' }}
        </h3>
        <!--
        <span v-if="!modoReporte && proximaCita" class="text-[#BE570D] text-[11px] font-bold uppercase tracking-widest">
            {{ proximaCita.mascota.nombre }}
        </span>
        -->
      </div>
      
      <div class="text-right">
        <p v-if="loading" class="text-[#b51f1f] text-base font-bold">Cargando...</p>

        <div v-else-if="modoReporte" class="text-[#b51f1f] text-4xl font-black">
          {{ valorSecundario }}
        </div>

        <div v-else-if="proximaCita" class="flex flex-col">
          <p class="text-[#b51f1f] text-base font-bold">
            {{ fechaFormato }} - {{ horaFormato }}
          </p>
          <!--
          <p class="text-[#b51f1f] text-xl font-black">
            {{ horaFormato }}
          </p>
          -->
        </div>

        <p v-else class="text-[#523013]/40 text-sm font-bold italic">
          Sin registros
        </p>
      </div>
    </div>
    
  </div>
</template>

<style scoped>
div {
  -webkit-font-smoothing: antialiased;
  -moz-osx-font-smoothing: grayscale;
}
</style>