<script setup lang="ts">
import StatsGrid from '@/components/StatsGrid.vue';
import CalendarComponent from '@/components/CalendarComponent.vue';
import CitaCard from '@/components/CitaCard.vue';
import { useDashboard } from '@/composables/useDashboard';
import { onMounted } from 'vue';

const { /*loading,*/ citas, obtenerCitas, cantidadCitas } = useDashboard();

onMounted(() => {
    obtenerCitas();
});


</script>

<template>
    <div class="relative min-h-screen w-full overflow-hidden bg-[#f3e5d8]">

        <div class="absolute inset-0 z-0 pointer-events-none blur-[100px] opacity-50">
            <div class="absolute top-[-10%] left-[-10%] w-[50%] h-[50%] bg-[#BE570D]/30 rounded-full"></div>
            <div class="absolute bottom-[10%] right-[-5%] w-[40%] h-[40%] bg-[#4a2c10]/20 rounded-full"></div>
        </div>

        <div class="relative z-10 grid grid-cols-12 gap-8 p-8 w-full items-start">

            <div class="col-span-12 lg:col-span-8 space-y-12">

                <StatsGrid :citas-pendientes-count="cantidadCitas" :proxima-cita="citas[0]" />

                <section class="flex flex-col gap-6">
                    <div class="flex justify-between items-center px-2">
                        <h2 class="text-[#2F1D01] text-3xl font-black tracking-tight">Citas agendadas</h2>
                        <button class="text-[#BE570D] font-bold text-sm hover:scale-105 transition-transform">
                            Ver historial →
                        </button>
                    </div>

                    <div class="flex flex-col gap-4 overflow-y-auto pr-2 custom-scroll max-h-[calc(100vh-400px)] pb-20">
                        <CitaCard v-for="cita in citas" :key="cita.id" :cita="cita" />

                        <div v-if="citas.length === 0" class="text-center py-10 opacity-30 italic">
                            No hay citas para mostrar
                        </div>
                    </div>
                </section>
            </div>

            <div class="col-span-12 lg:col-span-4 sticky top-8 h-fit">
                <div class="flex flex-col gap-6">
                    <h2 class="text-[#4e342e] text-xs font-black uppercase opacity-50 tracking-[0.3em] ml-4">
                        Calendario
                    </h2>
                    <div class="p-2 flex justify-center">
                        <CalendarComponent :citas="citas" :allow-future="true" />
                    </div>
                </div>
            </div>

        </div>
    </div>
</template>

<style scoped>
.custom-scroll::-webkit-scrollbar {
    width: 6px;
}

.custom-scroll::-webkit-scrollbar-track {
    background: transparent;
}

.custom-scroll::-webkit-scrollbar-thumb {
    background: #D4B8A0;
    border-radius: 10px;
}

.custom-scroll::-webkit-scrollbar-thumb:hover {
    background: #BE570D;
}

.custom-scroll {
    scrollbar-width: thin;
    scrollbar-color: #D4B8A0 transparent;
    scroll-behavior: smooth;
}
</style>