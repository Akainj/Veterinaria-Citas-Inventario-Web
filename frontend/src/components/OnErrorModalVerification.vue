<script setup lang="ts">

const props = defineProps<{
    onErrorMessage:string
}>();

</script>

<template>
    <div class="modal-wrapper">
        <h2 class="header">Algo acaba de salir terriblemente mal</h2>
        <p class="text">No se pudo verificar tu cuenta</p>
        <p class="onErrorMessage">Mensaje de error: <span class="onError">{{props.onErrorMessage}}</span></p>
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
        font-size: 25px;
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