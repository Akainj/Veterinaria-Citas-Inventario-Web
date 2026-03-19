<script setup lang="ts">


import RegistroCliente from '@/components/modals/RegistroCliente.vue'; 
import MessageModal from '@/components/modals/MessageModal.vue';
import RegisterModal from '@/components/RegisterModal.vue';
import router from '@/router';
import {ref} from 'vue';

const showmodal = ref(false);

function GoLogin(){
  router.push({name:'login'});
  console.log('GoLogin');
}
</script>

<template>
   <div class="flex items-center justify-center h-screen w-full bg-[#eddcce]">
<!--  <MessageModal :message="'Se te ha enviado un correo a'+{{correo}} 'para verificar tu cuenta, revisa la bandeja de spam' ":Header="'Usuario registrado exitosamente'" @cerrarModal="GoLogin"/>-->
    <RegistroCliente :required="true" @success="showmodal=true"/>
    <RegisterModal v-if="showmodal" :onAcceptedMessage="'Usuario registrado correctamente'" TextMessage="'Se te ha enviado un correo a tu correo para verificar tu cuenta, revisa la bandeja de spam'"/>
  </div>
</template>