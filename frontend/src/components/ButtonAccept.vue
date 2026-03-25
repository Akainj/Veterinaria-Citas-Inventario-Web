<script setup lang="ts">
import {useCita} from '@/composables/useCita.ts';
import ChangeStateModal from '@/components/modals/ChangeStateModal.vue'
import {ref,watch} from 'vue';

const props = defineProps<{
    message:string,
    state?:string,
    id:number
}>();


const visibilityModal = ref<boolean>(false);


</script>

<template >
    <!--<div class="modal2" @click.self="$emit('close')">
       <div class="wrapper-modal">
        <p> hohola como la</p>
       </div>
    </div>-->
    <ChangeStateModal v-if="visibilityModal" :state="state":id="id" @cerrar="visibilityModal=false"/>
    <button type="" class="btn-style" @click="visibilityModal= !visibilityModal">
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

    
</style>