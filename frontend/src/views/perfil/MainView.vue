<script setup lang="ts">
import StatsGrid from '@/components/StatsGrid.vue';
import CalendarComponent from '@/components/CalendarComponent.vue';
import CitaCard from '@/components/CitaCard.vue';
import { useDashboard } from '@/composables/useDashboard';
import { onMounted } from 'vue';

const {loading, citas, obtenerCitas} = useDashboard();

onMounted(()=>{
    obtenerCitas();
});

const ejemploCitas = [
  {
    id: 1,
    estado: 'agendada',
    fecha: '2024-01-15T00:00:00.000000Z',
    descripcion: 'Vacunación anual de refuerzo',
    mascota: { nombre: 'Firulais' },
    horario_trabajador: {
      horario: { inicio_hora: '15:30:00' }
    }
  },
  {
    id: 2,
    estado: 'en_proceso',
    fecha: '2024-01-16T00:00:00.000000Z',
    descripcion: 'Revisión dental rutinaria',
    mascota: { nombre: 'Luna' },
    horario_trabajador: {
      horario: { inicio_hora: '10:00:00' }
    }
  },
  {
    id: 3,
    estado: 'agendada',
    fecha: '2024-01-17T00:00:00.000000Z',
    descripcion: 'Control de peso y desparasitación',
    mascota: { nombre: 'Max' },
    horario_trabajador: {
      horario: { inicio_hora: '17:45:00' }
    }
  }
];

const ejemploCitasPendientes = ejemploCitas.filter(c => ['agendada', 'en_proceso'].includes(c.estado)).length;
const ejemploProximaCita = {
  fecha: ejemploCitas[0].fecha.slice(0,10).split('-').reverse().join('/'),
  hora: ejemploCitas[0].horario_trabajador.horario.inicio_hora.slice(0,5)
};
</script>

<template>
  <div class="relative min-h-screen w-full overflow-hidden bg-[#f3e5d8]">
    
    <div class="absolute inset-0 z-0 pointer-events-none blur-[100px] opacity-50">
       <div class="absolute top-[-10%] left-[-10%] w-[50%] h-[50%] bg-[#BE570D]/30 rounded-full"></div>
       <div class="absolute bottom-[10%] right-[-5%] w-[40%] h-[40%] bg-[#4a2c10]/20 rounded-full"></div>
       </div>

    <div class="relative z-10 grid grid-cols-12 gap-8 p-8 w-full items-start">
      
      <div class="col-span-12 lg:col-span-8 space-y-12">
        
        <StatsGrid 
          :citas-pendientes-count="ejemploCitasPendientes" 
          :proxima-cita="ejemploProximaCita"
        />

        <section class="flex flex-col gap-6">
          <div class="flex justify-between items-center px-2">
            <h2 class="text-[#2F1D01] text-3xl font-black tracking-tight">Próximas Citas</h2>
            <button class="text-[#BE570D] font-bold text-sm hover:scale-105 transition-transform">
              Ver historial →
            </button>
          </div>

          <div class="flex flex-col gap-4">
            <CitaCard 
              v-for="cita in ejemploCitas" 
              :key="cita.id" 
              :cita="cita" 
            />
          </div>
        </section>
      </div>

      <div class="col-span-12 lg:col-span-4 sticky top-10">
         <div class="flex flex-col gap-6">
           <h2 class="text-[#4e342e] text-xs font-black uppercase opacity-50 tracking-[0.3em] ml-4">
              Calendario
           </h2>
           
           <div class="p-2 flex justify-center">
              <CalendarComponent />
           </div>
         </div>
      </div>

    </div>
  </div>
</template>

<style scoped>
</style>