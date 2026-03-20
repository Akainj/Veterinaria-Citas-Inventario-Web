<script setup lang="ts">
import {ref,reactive,watch} from 'vue';
import {registerValidator} from '@/validations/AuthValidation';
import {useRoute} from 'vue-router';
import useAuth from '@/composables/useAuth';



const emit = defineEmits<{
    (e:'success'):void,
    (e:'error'):void
}>();

const route = useRoute();
const data = ref<any>(null);
const formData = reactive<Record<string,string>>({});
const errors = reactive<Record<string,string>>({});
formData['password']='';
formData['passwordConfirmation']='';



async function sendPassword(){
    const result = registerValidator(formData);
    Object.keys(errors).forEach(key => delete errors[key])
    Object.assign(errors, result.errors);
    console.log(result);
    if(result.isValid){
        const payload = {...formData};
        data.value=await useAuth().setpassword(payload,route.query.token as string);
        console.log(data);
       if(data.value.statusCode==200){
            console.log('llego');
            emit('success');
        }else{
            console.log('no llego');
            emit('error',data.value.data.message);
        }
    }
}

</script>

<template>
    <div class="modal-wrapper">
        <h2 class="header">Ingresa tu contraseña 0w0</h2>
        <form class="form" @submit.prevent>
            <span>owow</span>
            <label for="password">Ingresa tu contraseña</label>
            <span>{{errors['password']}}</span>
            <input v-model="formData['password']" type="password" name="password" value="" placeholder="********">
            <label for="passwordConfirmation">Repite tu contraseña</label>
            <span>{{errors['passwordConfirmation']}}</span>
            <input v-model="formData['passwordConfirmation']" type="password" name="passwordConfirmation" value="" placeholder="********">
            <button type="submit" class="btn-send" @click="sendPassword">Enviar</button>
        </form>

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
        font-size: 20px;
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
    .form{
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    .btn-send{
        align-self: center;
        border-radius: 5px;
        border: 0;
        background-color: var(--button-color);
        color: blue;
        font-weight: 600;        
        line-height: 1; 
        font-size: 20px;
    }
</style>