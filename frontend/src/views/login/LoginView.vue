<script setup lang="ts">
import ReclamarModal from '@/components/modals/ReclamarModal.vue';
import { ref,watch,computed,reactive,onMounted } from 'vue';
import {useFetch} from '@vueuse/core';
import {token} from '@/stores/auth';
import {useRouter} from 'vue-router';
import {loginForm} from '@/data/loginForm';
import AuthService from '@/services/AuthService';
import {useUserStore} from '@/stores/user';
import router from '@/router';
import {fetchWithoutVerifying, fetchWithVerifying} from '@/services/api2';



const visibility = ref<boolean>(false);
const type = ref<string>('');
const authStore = token(); 
const UserStore = useUserStore();
const campo = ref<string>('');
const password = ref<string>('');
const CampoError = ref<boolean>(false);
const PasswordError = ref<boolean>(false);
const name = ref<string>('');
const form = computed<loginForm>(() => ({
    [name.value]: campo.value,
    password: password.value
}));



onMounted(async () => {
  const automaticLogin= await fetchWithVerifying('auth/user').get().json();
    if(automaticLogin.statusCode.value==200){
        localStorage.setItem('user',JSON.stringify({
            name:'nombre',
            rol:'rol'
        }));
       const data2 = localStorage.getItem('user');
       console.log(JSON.parse(data2));
       console.log(typeof authStore);
       console.log(authStore.getToken());
       UserStore.setUser({
           name:automaticLogin.data.value.data.nombre,
           rol:automaticLogin.data.value.data.rol.nombre
       });
        console.log(UserStore.getUser.name);
        
       // useUserStore.setUser(automaticLogin.data.value.data.nombre,automaticLogin.data.value.data.rol.nombre)
        router.push({name:'dashboard'});
    }
});

const loginService = ref(null);
async function loginFuncion(){
    loginService.value = await fetchWithoutVerifying('auth/login').post(form).json();
    if(loginService.value.statusCode==200){
        authStore.setToken(loginService.value.data.data.token);
        UserStore.setUser({
            name:loginService.value.data.data.user.nombre,
            rol:loginService.value.data.data.user.rol.nombre
        })
        router.push({name:'dashboard'});
    }
}

 function validator(){
    if(regex()){
        campo.value = campo.value.toLowerCase();
        console.log(campo.value);
        loginFuncion();
    }
}

function showModal(value:string){
    type.value=value;
    visibility.value=true
}
function regex():boolean{
    PasswordError.value = false;
    CampoError.value=false;
    const EmailPattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
    const TelefonoPattern = /^[0-9]{10}$/;
    if(!EmailPattern.test(campo.value) && !TelefonoPattern.test(campo.value)){
        CampoError.value=true;
        if(password.value.length <= 8){
        PasswordError.value = true;
        }
       return false;
    }else{
        CampoError.value = false;
    }
      if(password.value.length <= 8){
        PasswordError.value = true;
        return false;
        }

    if(EmailPattern.test(campo.value) && password.value.length >= 8){
         CampoError.value = false;
         name.value = 'email';
        return true;
    }
    
    if(TelefonoPattern.test(campo.value) && password.value.length >= 8){
        CampoError.value = false;
        name.value = 'telefono';
        return true;
    }
    PasswordError.value = true;
    return false;
}

</script>

<template>
    <div class=" bg-login w-screen h-screen relative">
        <div class="wrapper-login text-color" >
            <div class="left-wrapper">
                <div class="header-margin">
                    <h1>Nairobi veterinaria</h1>
                    <h2>Ellos no pueden hablar. Déjanos hablar por ellos.</h2>
                </div> 
            </div>
            <div class="right-wrapper" >
                <div class="header-right"> 
                    <h2 class="center">Inicio de sesión</h2>
                    <h3 class="subtext">Inicia sesión con los datos que ingresaste durante tu registro</h3>
                </div> 
                <form @submit.prevent="validator" >
                    <div >
                        <label for="campo">Ingresa tu correo electrónico o número telefónico</label>
                        <p v-if="loginService?.error" class="text-red-500 block">{{loginService?.data?.message}}</p>
                        <span v-if="CampoError" class="text-red-500 block">Telefono o correo electronico no validos</span>
                        <input class="input" type="text" name="campo" value="" v-model="campo" placeholder="example@example.com">
                    </div>
           
                <div>
                    <label for="password">Ingresa tu contraseña</label>
                    <span v-if="PasswordError" class="text-red-500 block">El campo es incorrecto</span>
                    <input class="input" type="password" name="password" value="" v-model="password" placeholder="ingresa tu contraseña">
                </div>
                <div>
                    <span class="pointer" @click="showModal('reclamar')">Reclamar cuenta</span>
                    <span class="pointer" @click="showModal('recuperar')">¿Olvidaste tu contraseña?</span>
                </div>
                <button type="submit" class="pointer">Iniciar sesion</button>
            </form> 
            <span>¿No tienes una cuenta?</span> <RouterLink to="/registro">Registrate</RouterLink>
            <span @click="showModal('verificar')"  class="block pointer">Verificar correo electronico</span>           
        </div>       
        </div>

        
    </div>

    <div v-if="visibility" style="width:100%;height:100%;position:absolute;top:0;left:0;background-color:rgba(0, 0, 0, 0.5);">
       <ReclamarModal :type="type" @cerrar="visibility=false"/>
    </div>
</template>


<style scoped>
   

</style>