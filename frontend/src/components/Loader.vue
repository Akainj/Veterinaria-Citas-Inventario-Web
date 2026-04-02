<script lang="ts" setup>
defineProps<{
    state:string;
}>();
</script>

<template>
    <div class="w-full h-full rounded-[20px] z-[999] transition-all duration-300 flex items-center justify-center">
        <div class="modal-wrapper bg-[#fcf7f2] rounded-[20px] p-5 shadow-[0_10px_30px_rgba(0,0,0,0.15)] flex justify-center items-center flex-col w-[20vw] min-w-[20vw] h-[30vh] min-h-[30vh]">
            
            <transition name="fade" mode="out-in">
                <div v-if="state === 'loading'" class="flex flex-col items-center w-full">
                    <div class="loading flex justify-center items-center h-32 w-full">
                        <div class="circle-red w-12 h-12 rounded-full bg-[#b51f1f]"></div>
                        <div class="circle-pink w-6 h-6 rounded-full bg-[#dc7474] mx-1"></div>
                        <div class="circle-purple w-12 h-12 rounded-full bg-[#812c8f]"></div>
                    </div>
                    <h2 class="font-extrabold text-2xl text-center text-[#dc7474] my-2">Cargando...</h2>
                </div>           
            
                <div v-else-if ="state === 'error'" class="flex flex-col items-center w-full">
                    <div class="success flex justify-center items-center h-32 w-full text-[#b51f1f]">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-28 h-28 lucide lucide-circle-x" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="m15 9-6 6"/><path d="m9 9 6 6"/></svg>
                    </div>
                    <h2 class="font-extrabold text-2xl text-center text-[#b51f1f] my-2">Algo salió mal...</h2>
                </div>

                <div v-else-if ="state === 'success'" class="flex flex-col items-center w-full">
                    <div class="success flex justify-center items-center h-32 w-full text-[#812c8f]">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-28 h-28 lucide lucide-circle-check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg>
                    </div>
                    <h2 class="font-extrabold text-2xl text-center text-[#812c8f] my-2">¡Hecho!</h2>
                </div>
            </transition>    
        </div>
    </div>
</template>

<style scoped>
.circle-red {
    animation: redMove 1.2s ease-in-out infinite;
}


.circle-purple {
    animation: purpleMove 1.2s ease-in-out infinite;
}

@keyframes redMove {
    0% {
        transform: translateX(0px);
        scale: 0.5;
    }
    50% {
        transform: translateX(110px);
        scale: 1;
    }
    100% {
        transform: translateX(0px);
        scale: 0.5;
    }
}

@keyframes purpleMove {
    0% {
        transform: translateX(0px);
        scale: 0.5;
    }
    50% {
        transform: translateX(-110px);
        scale: 1;
    }
    100% {
        transform: translateX(0px);
        scale: 0.5;
    }
}

.fade-enter-active,
.fade-leave-active {
    transition: opacity 0.2s ease, transform 0.2s ease;
}

.fade-enter-from,
.fade-leave-to {
    opacity: 0;
    transform: scale(0.95); 
}
</style>