import { useUserStore } from '@/stores/user';
import { token } from '@/stores/auth';
import Echo from 'laravel-echo';
import Pusher from 'pusher-js';
window.Pusher = Pusher;

const UserStore = useUserStore();
export const createSocket = () => {
    const AuthStore = token();
    window.Echo = new Echo({
        broadcaster: import.meta.env.VITE_BROADCAST_CONNECTION,
        key: import.meta.env.VITE_REVERB_APP_KEY,
        wsHost: import.meta.env.VITE_REVERB_HOST,
        wsPort: import.meta.env.VITE_REVERB_PORT,
        forceTLS: true,
        enabledTransports: ['ws', 'wss'],
        authEndpoint: import.meta.env.VITE_AUTH_ENDPOINT,
        auth: {
            headers: {
                Authorization: `Bearer ${AuthStore.getToken()}`
            }
        }
    });
}


export function adminConnection(callback: (e: any) => void): void {

    window.Echo.private(`App.Appointment.Admin.${UserStore.getUser.id}`)
        .listen('.AppointmentEvent', (e: any) => {
            callback(e);
        });
}


export function userConnection(callback: (e: any) => void): void {
    window.Echo.private(`App.Appointment.User.${UserStore.getUser.id}`)
        .listen('.AppointmentEvent', (e: any) => {
            callback(e);
        });
}


export function leaveConnection(connectionName: String) {
    window.Echo.leavePrivate(connectionName);
}
