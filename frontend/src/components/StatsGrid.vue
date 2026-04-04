<script setup lang="ts">
import { Cita } from '@/Types/Cita';
import { computed } from 'vue';

const props = defineProps<{
  citasPendientesCount: number | null
  proximaCita: Cita | null
}>()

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
  <div class="flex flex-col md:flex-row gap-6 p-4 w-full">
    
    <div class="flex-1 bg-[#f2e9e0] border-2 border-[#e5d5c5] rounded-3xl p-7 flex items-center justify-between transition-all duration-300 hover:border-[#d4a373] shadow-sm">
      <div class="flex flex-col gap-1">
        <span class="text-[#4a2c10] text-[10px] font-bold uppercase opacity-60 tracking-wider">Citas</span>
        <h4 class="text-[#4a2c10] text-2xl font-black">Pendientes</h4>
      </div>
      <div class="text-[#8b0000] text-5xl font-black">
        {{ citasPendientesCount ?? 0 }}
      </div>
    </div>

    <div class="flex-1 bg-[#f2e9e0] border-2 border-[#e5d5c5] rounded-3xl p-7 flex items-center justify-between transition-all duration-300 hover:border-[#d4a373] shadow-sm">
      <div class="flex flex-col gap-1">
        <h3 class="text-[#4a2c10] text-2xl font-black leading-tight">Próxima cita</h3>
        <span v-if="proximaCita" class="text-[#BE570D] text-[11px] font-bold uppercase tracking-widest opacity-80">
            {{ proximaCita.mascota.nombre }}
        </span>
      </div>
      
      <div class="text-right flex flex-col gap-1">
        <template v-if="proximaCita">
          <p class="text-[#4a2c10] text-[10px] font-bold opacity-60 tracking-tighter">
            {{ fechaFormato }}
          </p>
          <p class="text-[#4a2c10] text-xl font-black">
            {{ horaFormato }}
          </p>
        </template>
        <template v-else>
          <p class="text-[#4a2c10]/40 text-sm font-bold italic">Sin citas</p>
        </template>
      </div>
    </div>
    
  </div>
</template>
