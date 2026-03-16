<script setup lang="ts">
import ReclamarModal from '@/components/modals/ReclamarModal.vue';
import { ref,watch,computed } from 'vue';
import {useFetch} from '@vueuse/core';
import {token} from '@/stores/auth';
import {useRouter} from 'vue-router';
import {loginForm} from '@/data/loginForm';
import {fetchWithoutVerifying, fetchWithVerifying} from '@/services/api2';


/*modal */
const showModal = ref<boolean>(false);
const reclamar = ref<boolean>(false);
const router = useRouter();
const authStore = token(); 
const campo = ref<string>('');
const password = ref<string>('');
const CampoError = ref<boolean>(false);
const PasswordError = ref<boolean>(false);
const name = ref<string>('');
const form = computed<loginForm>(() => ({
    [name.value]: campo.value,
    password: password.value
}));
const {data,error,statusCode,execute:automatic}=fetchWithVerifying('auth/user',
        {
             immediate:false,
        },
        {
            afterFetch({data}){
                router.push({name:'dashboard'});
                console.log(data);
                return {data};
            }
    }).get().json();

const {isFetching, error:errorLogin,data:dataLogin,execute:login} = fetchWithoutVerifying('auth/login',{
        updateDataOnError:true,
        immediate:false,
    },{
            afterFetch({data}){
            if(data.data.token){
                console.log('hola')
                authStore.setToken(data.data.token);
                router.push({name:'dashboard'});
            }else{
                console.log('data: ',data.data);
            }
        }
      }).post(form).json();

if(authStore.getToken()){
    automatic();
}  

 function validator(){
    if(regex()){
        login();
    }
}
function Verificarmodal(){
    showModal.value=!showModal.value;
    reclamar.value=false;
}
function reclamarModal(){
    showModal.value=!showModal.value;
    reclamar.value=true;
}

function regex():boolean{
    PasswordError.value = false;
    CampoError.value=false;
    const EmailPattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
    const TelefonoPattern = /^[0-9]{10}$/;
    if(!EmailPattern.test(campo.value) && !TelefonoPattern.test(campo.value)){
        CampoError.value=true;
        console.log('entro')
        if(password.value.length <= 8){
             console.log('entro2')
        PasswordError.value = true;
        }
       return false;
    }else{
        CampoError.value = false;
    }
      if(password.value.length <= 8){
             console.log('entro2')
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
    <div>
       <div>
            <h1>Nairobi veterinaria</h1>
            <h2>Ellos no pueden hablar. Déjanos hablar por ellos.</h2>
       </div> 
       <div>
            <h2>Inicio de sesión</h2>
            <h3>Inicia sesión con los datos que ingresaste durante tu registro</h3>
        </div> 
        <form @submit.prevent @keyup.enter="validator" >
            <div>
                 <label for="">Ingresa tu correo electrónico o número telefónico</label>
                 <p v-if="errorLogin">Erorr: {{dataLogin?.message}}</p>
                 <span v-if="CampoError">El campo es incorrecto</span>
                 <input type="text" name="" value="" v-model="campo" placeholder="Ingresa tu correo electrónico o número telefónico">
            </div>
           
           <div>
                <label for="">Ingresa tu contraseña</label>
                <span v-if="PasswordError">El campo es incorrecto</span>
                <input type="text" name="" value="" v-model="password" placeholder="Ingresa tu correo electrónico o número telefónico">
           </div>
            <div>
            <p @click="reclamarModal">Reclamar cuennta</p>
                <RouterLink to="/login">¿Olvidaste tu contraseña?</RouterLink>
            </div>
            <button type="submit" @click="validator">Iniciar sesion</button>
       </form> 
    </div>
    <p>¿No tienes una cuenta?</p> <RouterLink to="/registro">Registrate</RouterLink>
    <p @click="Verificarmodal" style="cursor:pointer;">Verificar correo electronico</p> 
   </div>
   <div v-if="showModal" style="width:100%;height:100%;position:absolute;top:0;left:0;background-color:rgba(0, 0, 0, 0.5);">
       <ReclamarModal :reclamar="reclamar" @cerrar="showModal=false"/>
   </div>
</template>