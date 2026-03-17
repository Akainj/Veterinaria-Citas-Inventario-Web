<script setup lang="ts">
import router from '@/router';
const props = defineProps<{
    onAcceptedMessage:string,
    TextMessage:string
}>();

</script>

<template>
    <div class="modal-wrapper">
        <h2 class="header">{{props.onAcceptedMessage}}</h2>
        <p class="text">{{props.TextMessage}}</p>
        <button type="submit" @click="router.push('/login')">Ir al Login</button>
    </div>
</template>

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