import { useUserStore } from '@/stores/user';
import { token } from '@/stores/auth';
import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

window.Pusher = Pusher;
const channels = new Map<string, any>();

export const createSocket = () => {
    if (window.Echo) return;

    const authStore = token();
    
    window.Echo = new Echo({
        broadcaster: import.meta.env.VITE_BROADCAST_CONNECTION,
        key: import.meta.env.VITE_REVERB_APP_KEY,
        wsHost: import.meta.env.VITE_REVERB_HOST,
        wsPort: import.meta.env.VITE_REVERB_PORT,
        forceTLS: false,
        enabledTransports: ['ws', 'wss'],
        authEndpoint: import.meta.env.VITE_AUTH_ENDPOINT,
        auth: {
            headers: {
                Authorization: `Bearer ${authStore.getToken()}`
            }
        }
    });
}

export function adminConnection(callback: (e: any) => void): void {
    const userStore = useUserStore();
    const userId = userStore.getUser?.id;
    
    if (!userId) return;

    const channelName = `App.Appointment.Admin.${userId}`;

    if (channels.has(channelName)) {
        console.log(`[WS] Ya existe una suscripción activa para: ${channelName}`);
        return;
    }

    console.log('[WS] Conectando como Admin al canal:', channelName);

    const channel = window.Echo.private(channelName)
        .listen('.AppointmentEvent', (e: any) => {
            callback(e);
        });

    channels.set(channelName, channel);
}

export function userConnection(callback: (e: any) => void): void {
    const userStore = useUserStore();
    const userId = userStore.getUser?.id;

    if (!userId) return;

    const channelName = `App.Appointment.User.${userId}`;

    if (channels.has(channelName)) {
        console.log(`[WS] Ya existe una suscripción activa para: ${channelName}`);
        return;
    }

    console.log('[WS] Conectando como Usuario al canal:', channelName);

    const channel = window.Echo.private(channelName)
        .listen('.AppointmentEvent', (e: any) => {
            callback(e);
        });

    channels.set(channelName, channel);
}

export function leaveConnection(connectionName: string) {
    if (channels.has(connectionName)) {
        window.Echo.leave(connectionName);
        channels.delete(connectionName);
        console.log(`[WS] Conexión cerrada y removida: ${connectionName}`);
    }
}