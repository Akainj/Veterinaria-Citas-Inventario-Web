<script setup lang="ts">
import { ref } from 'vue'
import { useFetch } from '@vueuse/core'

const baseURL:string = 'http://127.0.0.1:8000/api/v1/'
const nombre = ref<string>('')

const token:string = '8|w33lllxgoOro5SMYV9qOhcplg64wqCmAd74mIwKrda36d489'

const {data,isFetching,error,execute} = useFetch(`${baseURL}animal/store`,{
    headers:{
        'Accept':'application/json',
        'Content-type':'application/json',
        'Authorization':`bearer ${token}`
    },
},{immediate:false}).post(()=>({
    nombre:nombre.value
})).json()

async function enviar(){
const res = await execute()
console.log(data);
console.log(res);
}
</script>

<template>
  <div class="" >
    <input class="bg-blue-500 hover:bg-fuchsia-500 border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring focus:ring-blue-500"
    v-model="nombre" placeholder="Nombre animal">

    <button @click="enviar" :disabled="isFetching">
      {{ isFetching ? 'Enviando...' : 'Enviar' }}
    </button>

    <pre v-if="data">{{ data }}</pre>
    <p v-if="error">{{ error }}</p>
  </div>
</template>