<script setup lang="ts">
const props = defineProps<{
    message:string,
    state?:string
}>();

</script>

<template>
    <!--<div class="modal2" @click.self="$emit('close')">
       <div class="wrapper-modal">
        <p> hohola como la</p>
       </div>
    </div>-->
    <button type="" class="btn-style">
        {{props.message}}
    </button>
</template>

<style scoped>
    .btn-style{
        align-self: start;
        padding: 10px 20px;
        border-radius: 10px;
        margin-left:auto;
        color: #523013;
        border: 1.5px solid rgba(109, 76, 65, 0.51);
        cursor: pointer;
        overflow-wrap: break-word;
        max-width: 150px;
    }
    .btn-style:hover{
        background-color: #6D4C41;
        color: white;
        box-shadow: 0px 4px 4px 0px rgba(0, 0, 0, 0.15);
        transition: 0.1s background-color ease-in-out;
    }

    .modal{
        z-index: 90;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color:rgba(78, 78, 78, 0.05);
        blur: 3px;
        backdrop-filter: blur(1px);
    }
    .wrapper-modal{
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%,-50%);
        background-color: #F9F5F0;
        padding: 10px 20px;
    }
</style>