import {useUserStore} from '@/stores/user';
import {token} from '@/stores/auth';
import Echo from 'laravel-echo';
import Pusher from 'pusher-js';
window.Pusher  = Pusher;
/*

VITE_REVERB_APP_KEY="tsg8nsrjvsm4xlg9971c"
VITE_REVERB_HOST="localhost"
VITE_REVERB_PORT="8080"
VITE_REVERB_SCHEME="http"
VITE_BROADCAST_CONNECTION="reverb"
VITE_AUTH_ENDPOINT="http://localhost:8000/broadcasting/auth"
*/
const channels = new Map<string,string>();
const UserStore = useUserStore();
export const createSocket = ()=>{
    const AuthStore = token();
    window.Echo = new Echo({
    broadcaster: import.meta.env.VITE_BROADCAST_CONNECTION,
    key: import.meta.env.VITE_REVERB_APP_KEY,
    wsHost: import.meta.env.VITE_REVERB_HOST,
    wsPort: import.meta.env.VITE_REVERB_PORT,
   // wssPort: 8080,
    forceTLS: false,//(import.meta.env.VITE_REVERB_SCHEME ?? 'https') === 'https',
    enabledTransports: ['ws', 'wss'],
    authEndpoint:import.meta.env.VITE_AUTH_ENDPOINT,auth: {
        headers: {
            Authorization: `Bearer ${AuthStore.getToken()}`
        }
    }
});
}


export function adminConnection(callback: (e:any)=>void):void{
    console.log('connection admin')
const channelName = `App.Appointment.Admin.${UserStore.getUser.id}`;
   const channel =  window.Echo.private(channelName)
    .listen('.AppointmentEvent',(e:any)=>{
        callback(e);
    });
    channels.set(channelName, channel);
}



export function userConnection(callback: (e:any)=>void):void{
    console.log('connection user')
    const channelName = `App.Appointment.User.${UserStore.getUser.id}`;
    const channel = window.Echo.private(channelName)
    .listen('.AppointmentEvent',(e:any)=>{
        callback(e);
    });
    channels.set(channelName, channel);
}


export function leaveConnection(connectionName:string){
    console.log('the connection has been stopped');
    if(channels.has(connectionName)){
        window.Echo.leave(connectionName);
        channels.delete(connectionName);
    }
    
}
