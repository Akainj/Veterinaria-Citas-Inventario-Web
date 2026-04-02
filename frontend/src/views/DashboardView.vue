<script setup lang="ts">

import Sidebar from '@/components/Sidebar.vue';
import ButtonVoid from '@/components/ButtonVoid.vue';
import {fetchWithVerifying} from '@/services/api2';
import router from '@/router';
//import {token} from '@/stores/auth';
import {useUserStore} from '@/stores/user';
const UserStore = useUserStore();
//const authStore = token();
async function cerrarSesion(){
    const response = await fetchWithVerifying('auth/logout').post().json();
    if(response.statusCode.value==200){
        UserStore.removeToken();
       // UserStore.removeUser();
       // authStore.removeToken();
        router.push('/login');
    }
    console.log(response.statusCode.value);
    //hola
}
</script>

<template>
    <div class = "dashboard-layout flex w-full h-screen">
        <Sidebar/> 
        
        <div class="flex-1 flex flex-col w-full h-full"> 
            <header class="topbar flex w-full h-12 items-center justify-center bg-[#dc7474] px-5 py-2 
            border-b-2 border-[#a07a58]">
                <span class="mr-auto font-extrabold text-[#fcf7f2] text-lg">
                    ¡Bienvenido!
                </span>
                <ButtonVoid texto="Mi Perfil" class="mr-2 bg-[#fcf7f2] border-[#fcf7f2] text-[#812c8f] shadow-2xl hover:bg-[#812c8f] hover:border-[#812c8f] hover:text-[#fcf7f2]">
                    <template #icono-button>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-6" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.982 18.725A7.488 7.488 0 0 0 12 15.75a7.488 7.488 0 0 0-5.982 2.975m11.963 0a9 9 0 1 0-11.963 0m11.963 0A8.966 8.966 0 0 1 12 21a8.966 8.966 0 0 1-5.982-2.275M15 9.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                    </svg>
                    </template>
                </ButtonVoid>
                <ButtonVoid texto="Cerrar Sesión" class="ml-2 bg-[#fcf7f2] text-[#b51f1f] border-[#fcf7f2] shadow-2xl hover:bg-[#b51f1f] hover:border-[#b51f1f] hover:text-[#fcf7f2]" @click="cerrarSesion()">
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
</style>