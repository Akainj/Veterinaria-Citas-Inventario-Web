<script setup lang="ts">

const props = defineProps<{
    onErrorMessage:string
}>();

</script>

<template>
    <div class="fixed inset-0 bg-black/40 z-[999] backdrop-blur-sm transition-all duration-300 flex items-center justify-center">
        <div class="bg-[#eddcce] rounded-[20px] px-8 py-8 shadow-[0_10px_30px_rgba(0,0,0,0.15)] flex justify-center items-center flex-col w-[40vw] min-w-[500px] h-auto min-h-[40vh]">
            <h2 class="header text-[25px] text-center text-[#523013] font-extrabold mt-2">Algo acaba de salir terriblemente mal</h2>
            <p class="text text-[30px] text-center text-[#523013] font-medium mt-4 mb-6">No se pudo verificar tu cuenta</p>
            <p class="onErrorMessage text-[20px] text-center text-[#523013] font-medium">Mensaje de error: <span class="onError text-[#b51f1f] font-bold block mt-1">{{props.onErrorMessage}}</span></p>
        </div>
    </div>   
</template>