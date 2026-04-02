<script setup lang="ts">

const props = defineProps<{
    onAcceptedMessage:string,
    TextMessage:string
}>();

</script>

<template>
    <div class="fixed inset-0 bg-black/40 z-[999] backdrop-blur-sm transition-all duration-300 flex items-center justify-center">
        <div class="modal-wrapper bg-[#eddcce] rounded-[20px] px-8 py-8 shadow-[0_10px_30px_rgba(0,0,0,0.15)] flex justify-center items-center flex-col w-[40vw] min-w-[500px] h-auto min-h-[40vh]">
            <h2 class="header header text-[25px] text-center text-[#523013] font-extrabold mt-2">{{props.onAcceptedMessage}}</h2>
            <p class="text text text-[30px] text-center text-[#523013] font-medium mt-4 mb-6">{{props.TextMessage}}</p>
        </div>
    </div>    
</template>

<!--
<style scoped >
    .modal-wrapper{
        position: absolute;
        top: 50%;
        left: 50%;
        width: 40vw;
        height: 50vh;
        min-width: 500px;
        transform: translate(-50%,-50%);
        background-color: #E9E5F0;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .header{
        margin-top: 10px;
        font-size: 40px;
        font-weight: bold;
    }
    .text{
        margin-top: 10px;
        font-size: 30px;
    }
    .onError{
        color: red;
    }
    .onErrorMessage{
        margin-top: 10px;
        font-size: 20px;
    }
</style>
-->