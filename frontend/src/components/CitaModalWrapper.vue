<script setup lang="ts">
import AppointmentModalAdd from './modals/AppointmentModalAdd.vue';

defineProps<{
    show: boolean
}>();

const emit = defineEmits(['close', 'accept']);

const handleEnviado = (mensaje: string) => {
    emit('accept', mensaje);
};

const handleClose = () => {
    emit('close');
};
</script>

<template>
    <div v-if="show" class="global-modal-wrapper">
        
        <AppointmentModalAdd 
            @cerrar="handleClose" 
            @enviado="handleEnviado" 
        />
    </div>
</template>

