<script setup lang="ts">
import { ref, watch, nextTick, onMounted, onBeforeUnmount, onUnmounted } from 'vue';
import StatsGrid from '@/components/StatsGrid.vue';
import CalendarComponent from '@/components/CalendarComponent.vue';
import CitaCard from '@/components/CitaCard.vue';
import Loader from '@/components/Loader.vue';
import { useDashboard } from '@/composables/useDashboard';
import { useUserStore } from '@/stores/user';
import { 
  createSocket, 
  userConnection, 
  adminConnection, 
  leaveConnection 
} from '@/services/broadcastingService.ts';

const { citas, obtenerCitas, cantidadCitas } = useDashboard();
const userStore = useUserStore();
const loaderState = ref<string | null>('loading');

const scrollContainer = ref<HTMLElement | null>(null);
const hasScrollbar = ref(false);
let resizeObserver: ResizeObserver | null = null;

const checkScrollbar = () => {
    if (scrollContainer.value) {
        hasScrollbar.value = scrollContainer.value.scrollHeight > scrollContainer.value.clientHeight;
    }
};

const handleCitaEvent = async (e: any) => {

    console.log(`[WS MainView] Evento detectado: ${e.action}`);
    const reloadEvents = ['creation', 'modificacion', 'estado'];

    const action = e.action;
    
    if (reloadEvents.includes(action)) {
        console.log(`[WS MainView] Evento de ${action} detectado. Sincronizando lista...`);

        await obtenerCitas();

        await nextTick();
        checkScrollbar();
    }
};

const connectWebSocket = () => {
    const user = userStore.getUser;
    if (!user?.id || !user?.rol) return;

    createSocket();
    
    console.log(`[WS MainView] Escuchando cambios para el rol: ${user.rol}`);
    if (user.rol === 'cliente' || user.rol === 'trabajador') {
        userConnection(handleCitaEvent);
    } else if (user.rol === 'administrador') {
        adminConnection(handleCitaEvent);
    }
};

const disconnectWebSocket = () => {
    const user = userStore.getUser;
    if (user?.id) {
        const channelName = user.rol === 'administrador' 
            ? `App.Appointment.Admin.${user.id}` 
            : `App.Appointment.User.${user.id}`;
        leaveConnection(channelName);
    }
};

onMounted(async () => {
    const success = await obtenerCitas();
    loaderState.value = success ? 'success' : 'error';

    setTimeout(() => {
        loaderState.value = null;
    }, 800);

    connectWebSocket();
});

watch(loaderState, async (newVal) => {
    if (newVal === null) {
        await nextTick(); 
        if (scrollContainer.value) {
            resizeObserver = new ResizeObserver(checkScrollbar);
            resizeObserver.observe(scrollContainer.value);
            checkScrollbar(); 
        }
    }
});

watch(() => userStore.getUser?.id, (newId) => {
    if (newId) connectWebSocket();
});

onBeforeUnmount(() => {
    if (resizeObserver) resizeObserver.disconnect();
});

onUnmounted(() => {
    disconnectWebSocket();
});
</script>

<template>
    <div class="flex w-full h-full">
        <div class="h-full w-4/6">
            <StatsGrid :stats="{pendientes: cantidadCitas}" :proxima-cita="citas[0]" 
            :loading="loaderState === 'loading'"
            />

                <section class="flex flex-col gap-2">
                    <div class="flex justify-between items-center px-5 mt-3">
                        <h2 class="text-[#523013] text-2xl font-black tracking-tight">Citas agendadas</h2>
                        <button class="text-[#812c8f] flex items-center font-bold text-lg hover:scale-105 transition-transform cursor-pointer">
                            <span class="px-1">Ver historial</span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" 
                            class="lucide lucide-move-right-icon lucide-move-right"><path d="M18 8L22 12L18 16"/><path d="M2 12H22"/></svg>
                        </button>
                    </div>

                    <div class="content bg-[#52301338] rounded-[20px] h-[76vh] flex flex-col overflow-hidden"
                    :class="[loaderState ? '' : 'py-2', hasScrollbar ? 'pl-5 pr-2' : 'px-5']">
                        <Transition name="fade-tabla" mode="out-in">
                        <div v-if="loaderState" class="w-full h-full flex items-center justify-center">
                        <Loader :state="loaderState" />
                        </div>
                        <div v-else-if="citas.length === 0" class="w-full h-full flex flex-col justify-center items-center text-[#523013]">
                            <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" fill="none" viewBox="0 0 24 24" stroke-width="3"
                                stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5m-9-6h.008v.008H12v-.008ZM12 15h.008v.008H12V15Zm0 2.25h.008v.008H12v-.008ZM9.75 15h.008v.008H9.75V15Zm0 2.25h.008v.008H9.75v-.008ZM7.5 15h.008v.008H7.5V15Zm0 2.25h.008v.008H7.5v-.008Zm6.75-4.5h.008v.008h-.008v-.008Zm0 2.25h.008v.008h-.008V15Zm0 2.25h.008v.008h-.008v-.008Zm2.25-4.5h.008v.008H16.5v-.008Zm0 2.25h.008v.008H16.5V15Z" />
                            </svg>
                            <p class="text-lg font-extrabold py-2">No se encontraron Citas. Intenta agregar una.</p>
                        </div>
                        <div v-else ref="scrollContainer" class="w-full h-full flex flex-col gap-2 min-h-0 py-2 overflow-y-auto custom-scrollbar">
                            <CitaCard v-for="cita in citas" :key="cita.id" :cita="cita" />
                        </div>
                    </Transition>
                    </div>
                </section>
        </div>

        <div class="h-full w-2/6">
            <h2 class="text-[#4e342e] text-xs font-black uppercase opacity-50 tracking-[0.3em] ml-4">
                Calendario
            </h2>
            <div class="p-2 flex justify-center">
                <CalendarComponent :citas="citas" :allow-future="true" />
            </div>
        </div>
    </div>
</template>

<style scoped>
.fade-tabla-enter-active,
.fade-tabla-leave-active {
  transition: opacity 0.2s ease;
}

.fade-tabla-enter-from,
.fade-tabla-leave-to {
  opacity: 0;
}
</style>