<script setup lang="ts">
import StatsGrid from '@/components/StatsGrid.vue';
import CalendarComponent from '@/components/CalendarComponent.vue';
import CitaCard from '@/components/CitaCard.vue';
import { useDashboard } from '@/composables/useDashboard';
import { useUserStore } from '@/stores/user';
import { createSocket, userConnection, adminConnection, leaveConnection } from '@/services/broadcastingService.ts';
import { onMounted, onUnmounted } from 'vue';

const { loading, citas, obtenerCitas, cantidadCitas } = useDashboard();
const userStore = useUserStore();

const handleCitaEvent = (e: any) => {
    // Eventos que afectan próximas citas
    const reloadEvents = ['creation', 'modificacion', 'estado'];
    if (reloadEvents.includes(e.action)) {
        console.log('Evento cita detectado:', e.action, '- Recargando datos de MainView...');
        obtenerCitas();
    }
};

onMounted(() => {
    obtenerCitas();
    
    // WebSocket real-time citas (igual DashboardView)
    createSocket();
    
    if (userStore.getUser?.rol === 'cliente' || userStore.getUser?.rol === 'trabajador') {
        userConnection(handleCitaEvent);
    } else if (userStore.getUser?.rol === 'administrador' && userStore.getUser?.id) {
        adminConnection(handleCitaEvent);
    }
});

onUnmounted(() => {
    const rol = userStore.getUser?.rol;
    const userId = userStore.getUser?.id;
    if (userId) {
        const channelName = rol === 'administrador' 
            ? `App.Appointment.Admin.${userId}` 
            : `App.Appointment.User.${userId}`;
        leaveConnection(channelName);
    }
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
                
                <div v-if="loading" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div v-for="i in 2" :key="i" 
                        class="h-32 bg-white/60 rounded-[2.5rem] border border-white/20 p-8 flex flex-col justify-center gap-3 animate-pulse">
                        <div class="h-3 w-24 bg-[#4a2c10]/10 rounded-full"></div>
                        <div class="h-8 w-16 bg-[#4a2c10]/20 rounded-lg"></div>
                    </div>
                </div>
                <StatsGrid v-else :stats="{pendientes: cantidadCitas}" :proxima-cita="citas[0]" />

                <section class="flex flex-col gap-6">
                    <div class="flex justify-between items-center px-2">
                        <h2 class="text-[#2F1D01] text-3xl font-black tracking-tight">Citas agendadas</h2>
                        <button v-if="!loading" class="text-[#BE570D] font-bold text-sm hover:translate-x-1 transition-transform">
                            Ver historial →
                        </button>
                    </div>

                    <div v-if="loading" class="flex flex-col gap-4">
                        <div v-for="i in 3" :key="i" 
                            class="h-28 bg-white/40 rounded-[2.5rem] border border-white/20 p-6 flex items-center gap-6 animate-pulse">
                            <div class="w-16 h-16 bg-[#4a2c10]/10 rounded-2xl shrink-0"></div>
                            <div class="flex-1 space-y-3">
                                <div class="h-4 w-1/3 bg-[#4a2c10]/15 rounded-full"></div>
                                <div class="h-3 w-1/2 bg-[#4a2c10]/10 rounded-full"></div>
                            </div>
                        </div>
                    </div>

                    <div v-else class="flex flex-col gap-4 overflow-y-auto pr-2 custom-scroll max-h-[calc(100vh-400px)] pb-20">
                        <CitaCard v-for="cita in citas" :key="cita.id" :cita="cita" />
                        <div v-if="citas.length === 0" class="text-center py-20 bg-white/10 rounded-[2.5rem] border border-dashed border-[#4a2c10]/10 italic text-[#4a2c10]/30">
                            No hay citas pendientes
                        </div>
                    </div>
                </section>
            </div>

            <div class="col-span-12 lg:col-span-4 sticky top-8 h-fit">
                <div class="flex flex-col gap-6">
                    <h2 class="text-[#4e342e] text-xs font-black uppercase opacity-40 tracking-[0.3em] ml-4">
                        Calendario
                    </h2>
                    
                    <div v-if="loading" class="w-full h-[380px] p-4 flex flex-col gap-6 animate-pulse opacity-50">
                        <div class="h-6 w-1/2 bg-[#4a2c10]/10 rounded-full mx-auto"></div>
                        <div class="grid grid-cols-7 gap-4">
                            <div v-for="d in 28" :key="d" class="aspect-square bg-[#4a2c10]/5 rounded-xl"></div>
                        </div>
                    </div>

                    <div v-else class="flex justify-center transition-all duration-500 ease-in-out">
                        <CalendarComponent 
                            :citas="citas" 
                            :allow-future="true" 
                            class="w-full bg-transparent"
                        />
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