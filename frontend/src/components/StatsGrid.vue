<script setup lang="ts">
interface ProximaCita {
  fecha: string
  hora: string
}

defineProps<{
  citasPendientesCount: number
  proximaCita: ProximaCita | null
}>()
</script>

<template>
  <div class="flex flex-col md:flex-row gap-4 p-4 w-full">
    
    <div class="flex-1 bg-[#f2e9e0] border-2 border-[#e5d5c5] rounded-2xl p-5 flex items-center justify-between transition-all duration-300 hover:border-[#d4a373] shadow-sm">
      <div class="flex flex-col">
        <span class="text-[#4a2c10] text-xs font-bold uppercase opacity-70">Citas</span>
        <h4 class="text-[#4a2c10] text-2xl font-black">Pendientes</h4>
      </div>
      <div class="text-[#8b0000] text-4xl font-black">
        {{ citasPendientesCount }}
      </div>
    </div>

    <div class="flex-1 bg-[#f2e9e0] border-2 border-[#e5d5c5] rounded-2xl p-5 flex items-center justify-between transition-all duration-300 hover:border-[#d4a373] shadow-sm">
      <div class="flex flex-col">
        <h3 class="text-[#4a2c10] text-2xl font-black leading-tight">Próxima cita</h3>
      </div>
      
      <div class="text-right">
        <template v-if="proximaCita">
          <p class="text-[#4a2c10] text-sm font-bold">{{ proximaCita.fecha }}</p>
          <p class="text-[#4a2c10] text-lg font-black">{{ proximaCita.hora }}</p>
        </template>
        <template v-else>
          <p class="text-[#4a2c10]/40 text-sm font-bold italic">Sin citas</p>
        </template>
      </div>
    </div>
    
  </div>
</template>

<style scoped>

</style>