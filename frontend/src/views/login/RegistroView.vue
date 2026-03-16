<script setup lang="ts">


import RegistroCliente from '@/components/modals/RegistroCliente.vue'; 
import MessageModal from '@/components/modals/MessageModal.vue';
import router from '@/router';
function registrado(data:any){
  console.log(data);
  console.log('registrado' + data);
}
function GoLogin(){
  router.push({name:'login'});
  console.log('GoLogin');
}
</script>

<template>
<!--  <MessageModal :message="'Se te ha enviado un correo a'+{{correo}} 'para verificar tu cuenta, revisa la bandeja de spam' ":Header="'Usuario registrado exitosamente'" @cerrarModal="GoLogin"/>-->
  <RegistroCliente :required="true" @success="registrado"/>

</template>