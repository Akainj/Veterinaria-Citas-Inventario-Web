<script setup lang="ts">
import LoadingModalVerification from '@/components/LoadingModalVerification.vue';
import OnErrorModalVerification from '@/components/OnErrorModalVerification.vue';
import OnAcceptedModalVerification from '@/components/OnAcceptedModalVerification.vue';
import SettingPasswordModal from '@/components/SettingPasswordModal.vue';
import useAuth from '@/composables/useAuth';
import {ref,onMounted} from 'vue';
import {useRoute} from 'vue-router';
const route = useRoute();
const data = ref<any>(null)
const success = ref(false);
onMounted(async () => {
   data.value=await useAuth().verificartoken(route.query.token as string);
})

// watch(data,(nuevoValor:any)=>{
//    console.log(data.value.data.message);
// })
</script>

<template>
   <div class="wrapper-reclamacion">
      <LoadingModalVerification v-if="data?.statusCode==null"/>
      <SettingPasswordModal v-else-if="data?.statusCode==200 && !success" @success="success=true" @error="data.statusCode=404"/>
      <OnAcceptedModalVerification v-else-if="success" :onAcceptedMessage="'Contraseña establecida'" :TextMessage="'La contraseña ya fue establecida, ya puedes cerrar esta ventana'"/> 
      <OnErrorModalVerification v-else-if="data?.statusCode!=200" :onErrorMessage="data?.data.message"/>
   </div>
</template>

<style scoped>
   .wrapper-reclamacion{
      position: relative;
      width: 100%;
      height: 100dvh;
      background-color: #F9F5F0;
   }
</style>