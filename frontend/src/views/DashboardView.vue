 <script setup lang="ts">

import Sidebar from '@/components/Sidebar.vue';
import ButtonVoid from '@/components/ButtonVoid.vue';
import {fetchWithVerifying} from '@/services/api2';
import router from '@/router';
import {useUserStore} from '@/stores/user';
import {onMounted,onUnmounted,ref,watch, nextTick} from 'vue';
import {computePosition, shift, flip} from '@floating-ui/dom';
import {createSocket,adminConnection,userConnection,leaveConnection} from '@/services/broadcastingService.ts';
import { useRoute } from 'vue-router'
import ModalConfirm from '@/components/ModalConfirm.vue';
import CitaModal from '@/components/modals/CitaModal.vue';

const route = useRoute()

createSocket()

const UserStore = useUserStore()

const notifications = ref<any[]>([]);

const button = ref<any>(null);
const notwrapper = ref<any>(null);
const notifyme = ref<boolean>(false);
const showCitaModal = ref<boolean>(false);
const selectedCita = ref<any>(null);

const visibilityHanddler = (event : MouseEvent)=>{
    if (notwrapper.value && ((!button.value.contains(event.target as Node) ) && !notwrapper.value.contains(event.target as Node))) {
    notifyme.value = false
    }
}

const confirmAction = ref<string | null>('');

onMounted(() => {
    const updatePosition = async ()=>{
        await nextTick();
        if (!button.value || !notwrapper.value) return;

        computePosition(button.value,notwrapper.value,{
             placement: 'bottom-start',
            middleware: [
        flip(), // cambia de lado si no cabe
        shift({ padding: 8 }) // lo mueve para que no se salga
    ]}).then(({x,y})=>{
        Object.assign(notwrapper.value?.style,{
            left:`${x}px`,
            top:`${y}px`
        });
    });
    }
    updatePosition()
    window.addEventListener('resize', updatePosition)
    window.addEventListener('click', visibilityHanddler, true);
   if(!window.Echo){
    console.error('no connection available');
    return;
   }
    if(UserStore.getUser?.rol=='administrador'){
        console.log('trying to conenct to admin channel')
       adminConnection((e)=>{
        console.log(e);
        notifications.value.push(e);
        console.log(notifications.value)
       })
    }

    if(UserStore.getUser?.rol=='cliente'|| UserStore.getUser?.rol=='trabajador'){
       userConnection((e)=>{
        console.log('trying to conenct to users channel')
            console.log(e);
            notifications.value.push(e)
            //notifications.value.push(e);
       })
    }

});
onUnmounted(() => {
    window.addEventListener('click', visibilityHanddler, true);
    const connectionName = UserStore.getUser?.rol == 'administrador' ? `App.Appointment.Admin.${UserStore.getUser.id}` : `App.Appointment.User.${UserStore.getUser.id}`;
    leaveConnection(connectionName);
});

const abrirModalConfirm = () => {
    confirmAction.value = 'logout';
};

//const authStore = token();
async function cerrarSesion(){
    const response = await fetchWithVerifying('auth/logout').post().json();
    if(response.statusCode.value==200){
        UserStore.removeToken();
        UserStore.setUser({rol:"",name:"",id:""});
        router.push('/login');
    }
    console.log(response.statusCode.value);
    //hola
}
function asRead(notification:any){
    const index = notifications.value.findIndex((element)=>{
       return  element.data.uuid == notification.data.uuid;
    })
    notifications.value.splice(index,1);
}
const pendingAppointment = ref<any>(null);
watch( () => route.path, async(newPath) => {
    if(newPath==='/dashboard/perfil/citas' && pendingAppointment.value){
        await nextTick();
        selectedCita.value =pendingAppointment.value;
        pendingAppointment.value = null;
        showCitaModal.value = true;
    }
})

async function verCita(notification:any){
    notifyme.value = false;
    if(route.path === '/dashboard/perfil/citas'){
        selectedCita.value = notification.cita;
        showCitaModal.value = true;
    }else{
        pendingAppointment.value = notification.cita;
        await router.replace('/dashboard/perfil/citas')
    }
    
    
    const index = notifications.value.findIndex((element)=>{
       return  element.data.uuid == notification.data.uuid;
    })
    notifications.value.splice(index,1);

}
</script>

<template>
    <ModalConfirm :action="confirmAction !== '' ? 'logout' : ''" 
    @confirm="cerrarSesion(), confirmAction = ''"
    @close="confirmAction = ''"
    />
    <CitaModal v-if="showCitaModal" :cita="selectedCita" @cerrar="showCitaModal=false" />

    <div :class="['wrapper-notis', { visible: notifyme }]" id="wrapper-not" ref="notwrapper">
     <div class="text-wrapper" v-for="notification in notifications" >
        <div>
            <p class="text-notification">{{notification.cita.mascota.nombre}}</p>
                <div class="notification-wrapper" >
                    <div>
                        <p class="notification-message">{{notification.data?.mensaje}}</p>
                        <div class="status-row" v-if="notification?.action=='estado'">
                            <span  :class="['tag', notification.data.antiguo]" >{{notification.data.antiguo.replace('_', ' ')}}</span>
                            <span> → </span>
                            <span  :class="['tag', notification.data.nuevo]">{{notification.data.nuevo.replace('_', ' ')}}</span>
                        </div>
                        <div style="display:flex; align-items:center;" v-else-if="notification?.action=='creation'">
                            <span  class="tag creation" >Cita nueva</span>
                        </div>
                        <div  v-else-if="notification?.action=='modificacion'">
                            <span  class="tag modification">Cita modificada</span>
                        </div>
                        <p class="name-noti">por {{notification.sendBy.nombre}}</p>
                    </div>
                    
                    <div class="btn-action-wrapper">
                        <button type="button" class="btn-actions" @click="asRead(notification)">Leido</button>
                        <button type="button" class="btn-actions primary" @click.stop="verCita(notification)">Ver cita</button>
                    </div>
                </div>
        </div>
     </div>
     <div v-show="notifications.length <= 0" class="empty-state">
        <p class="empty-title">Nada por aquí</p>
        <p class="empty-subtitle">
            Te notificaremos cuando algo nuevo succeda
        </p>
     </div>
    </div>
    <div class = "dashboard-layout flex w-full h-screen">
        <Sidebar/> 
        
        <div class="flex-1 flex flex-col w-full h-full"> 
            <header class="topbar flex w-full h-12 items-center justify-center bg-[#dc7474] px-5 py-2 
            border-b-2 border-[#a07a58]">
                <span class="mr-auto font-extrabold text-[#fcf7f2] text-lg">
                    ¡Bienvenido, {{UserStore.getUser?.name || "Usuario"}}!
                </span>
                <div ref="button"  @click="notifyme=true" style="position:relative; margin-right:10px;">
                    <p class="notification-number" v-if="notifications.length > 0" >{{notifications.length}}</p>
                    <svg class="svg-bell" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <g clip-path="url(#clip0_15_159)"> <rect width="24" height="24"></rect> <path d="M9.5 19C8.89555 19 7.01237 19 5.61714 19C4.87375 19 4.39116 18.2177 4.72361 17.5528L5.57771 15.8446C5.85542 15.2892 6 14.6774 6 14.0564C6 13.2867 6 12.1434 6 11C6 9 7 5 12 5C17 5 18 9 18 11C18 12.1434 18 13.2867 18 14.0564C18 14.6774 18.1446 15.2892 18.4223 15.8446L19.2764 17.5528C19.6088 18.2177 19.1253 19 18.382 19H14.5M9.5 19C9.5 21 10.5 22 12 22C13.5 22 14.5 21 14.5 19M9.5 19C11.0621 19 14.5 19 14.5 19" stroke="currentColor " stroke-linejoin="round"></path> <path d="M12 5V3" stroke="currentColor " stroke-linecap="round" stroke-linejoin="round"></path> </g> <defs> <clipPath id="clip0_15_159"> <rect width="24" height="24" fill="white"></rect> </clipPath> </defs> </g></svg>
                </div>
                <ButtonVoid texto="Mi Perfil" class="mr-2 bg-[#fcf7f2] border-[#fcf7f2] text-[#812c8f] shadow-2xl hover:bg-[#812c8f] hover:border-[#812c8f] hover:text-[#fcf7f2]">
                    <template #icono-button>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-6" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.982 18.725A7.488 7.488 0 0 0 12 15.75a7.488 7.488 0 0 0-5.982 2.975m11.963 0a9 9 0 1 0-11.963 0m11.963 0A8.966 8.966 0 0 1 12 21a8.966 8.966 0 0 1-5.982-2.275M15 9.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                    </svg>
                    </template>
                </ButtonVoid>
                <ButtonVoid texto="Cerrar Sesión" class="ml-2 bg-[#fcf7f2] text-[#b51f1f] border-[#fcf7f2] shadow-2xl hover:bg-[#b51f1f] hover:border-[#b51f1f] hover:text-[#fcf7f2]" 
                @click="abrirModalConfirm">
                    <template #icono-button>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-6" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 9V5.25A2.25 2.25 0 0 1 10.5 3h6a2.25 2.25 0 0 1 2.25 2.25v13.5A2.25 2.25 0 0 1 16.5 21h-6a2.25 2.25 0 0 1-2.25-2.25V15M12 9l3 3m0 0-3 3m3-3H2.25" />
                    </svg>
                    </template>
                </ButtonVoid>
            </header>

            <main class="w-full flex-1 relative overflow-hidden px-0 py-2 h-full">
                <div class="absolute inset-0 flex items-center justify-center gap-20 pt-40 px-20 pointer-events-none z-0 opacity-10">
                    <svg xmlns="http://www.w3.org/2000/svg" width="70%" height="70%" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-paw-print-icon lucide-paw-print text-[#523013] -rotate-90">
                        <circle cx="11" cy="4" r="2"/><circle cx="18" cy="8" r="2"/><circle cx="20" cy="16" r="2"/><path d="M9 10a5 5 0 0 1 5 5v3.5a3.5 3.5 0 0 1-6.84 1.045Q6.52 17.48 4.46 16.84A3.5 3.5 0 0 1 5.5 10Z"/>
                    </svg>

                    <svg xmlns="http://www.w3.org/2000/svg" width="70%" height="70%" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-paw-print-icon lucide-paw-print text-[#523013]">
                        <circle cx="11" cy="4" r="2"/><circle cx="18" cy="8" r="2"/><circle cx="20" cy="16" r="2"/><path d="M9 10a5 5 0 0 1 5 5v3.5a3.5 3.5 0 0 1-6.84 1.045Q6.52 17.48 4.46 16.84A3.5 3.5 0 0 1 5.5 10Z"/>
                    </svg>
                </div>
                <!--modified flex flex-col h-full-->
                <div class="absolute inset-0 px-4 pt-0 py-3.5 z-10 h-full flex flex-col">
                    <router-view></router-view>
                </div>
            </main>
        </div>
    </div>
</template>

<style scoped>
    
    @reference "tailwindcss";
    .dashboard-layout {
        background: #eddcce;
    }
    .noti{
        background-color:gray;
    }
    .circle{
        border-radius:50%;
        background-color:gray;
        width:30px;
        height:30px;
    }
    .noti:hover{
        cursor:pointer;
    }
    .notification-message{
    font-size:13px;
    color:#7a6a5a;
    line-height:1.4;
}
    .wrapper-notis{
        scrollbar-width: none;
        border-radius:8px;
        background-color:#f0e6da;
        display:flex;
        flex-direction:column;  
        gap:10px;
        margin-top:10px;
        width:100%;
        max-width:350px;
        max-height:250px;
        overflow-y:auto;
        position:absolute;
        top: 0;
        left: 0;
        z-index:30;
        visibility: hidden;
         box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }
    .visible{
        visibility:visible;
    }
    .text-wrapper{
    padding:10px;
    width:100%;
    border-radius:8px;
    transition: background .2s ease;
}

.text-wrapper:hover{
    background-color:#e2d2c4;
    cursor:pointer;
}
    .agendada{
    background-color:#f1efe8;
    color:#BE570D;
}

.en_proceso{
    background-color:#e1f5ee;
    color:#2F1D01;
}

.cancelada{
    background-color:#eecdcd;
    color:#a32d2d;
}
.consulta{
    background-color:#dcdcdc;
    color:#000000;
}
    .event-tag{
    display:inline-block;
    font-size:11px;
    font-weight:500;
    padding:2px 6px;
    border-radius:6px;
    background-color:#e6ded4;
    color:#5a4a3a;
}
.tag.creation{
    background-color:#e6ded4;
    color:#5a4a3a;
}

.tag.modification{
    background-color:#e6ded4;
    color:#5a4a3a;
}
.tag{
    display:inline-block;
    font-size:11px;
    font-weight:500;
    padding:2px 6px;
    border-radius:6px;
    line-height:1.2;
}
    .realizada{
    background-color:#c8e6c9;
    color:#256029;
}
    .name-noti{
        overflow-wrap: break-word; font-size:13px;
    }
    .modificacion{
        overflow-wrap: break-word;
        border-radius: 10px;
        padding: 2px 4px;
        background-color:#dcdcdc;
        color: #000000;
        font-weight: bold;
        font-size: 9px;
    }
    .svg-bell{
        width:30px;
        color: #fcf7f2;
    }
    .svg-bell:hover{
        cursor:pointer;
        width:30px;
        color: #000000;
    }
    .notification-number{
        cursor:pointer;
        position:absolute; 
        bottom:-5px; right:0;
        font-size:10px;
        background-color:#a32d2d;
        color:#f0e6da;
        padding: 0px 4px;
        border-radius:50%;
    }
    .notification-wrapper{
    width:100%;
    display:grid;
    grid-template-columns: 1fr auto;
    gap:10px;
    align-items:center;
}
   .btn-actions{
    cursor:pointer;
    padding:5px 10px;
    font-size:12px;
    border:none;
    border-radius:6px;
    background-color:#e6ded4;
    color:#3a2a1a;
    transition: all .2s ease;
}

.btn-actions:hover{
    background-color:#d8cbbd;
}
.btn-actions.primary{
    background-color:#523013;
    color:#fff;
}

.btn-actions.primary:hover{
    background-color:#3f240d;
}
.btn-action-wrapper{
    display:flex;
    flex-direction:column;
    gap:6px;
}
    .text-notification{
        overflow-wrap: break-word;
        font-size:13px;
        font-size:14px;
    font-weight:600;
    color:#3a2a1a;
    margin-bottom:4px;
    }
    .name-noti{
    font-size:12px;
    color:#6b5a4a;
    margin-top:4px;
}
.status-row{
    display:flex;
    align-items:center;
    gap:6px;
    margin-top:4px;
}
    .empty-state {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  height: 100%;
  padding: 20px;
  text-align: center;
  color: #7a6a5a;
  opacity: 0.9;
}

.empty-title {
  font-size: 16px;
  font-weight: 600;
  color: #523013;
  margin-bottom: 6px;
}

.empty-subtitle {
  font-size: 13px;
  color: #8a7a6a;
  max-width: 220px;
  line-height: 1.4;
}
</style>