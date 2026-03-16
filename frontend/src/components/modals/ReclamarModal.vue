<script setup lang="ts">
import {registerValidator} from '@/validations/AuthValidation'
import { ref,watch,reactive } from 'vue';
import useAuth from '@/composables/useAuth';
import {camposReclamar} from '@/data/CamposReclamar';
const props = defineProps<{
    type:string
}>();
const emit = defineEmits<{
    (e:'cerrar'):void;
}>();
    const response = ref<any>(null);
const errors = reactive<Record<string,string>>({});
const formData = reactive<Record<string,any>>({});
camposReclamar.forEach(field => {
    formData[field.modelKey]="";
})
async function submit(){
  
  const result = registerValidator(formData);
  Object.keys(errors).forEach(key => delete errors[key])
  Object.assign(errors, result.errors);
 if(result.isValid){
    const payload = {...formData};
    if(props.type=="reclamar"){
         response.value = await useAuth().reclamarCuenta(payload);
    }else if(props.type=="verificar"){
         response.value = await useAuth().generatetoken(payload);
    }else if(props.type=="recuperar"){
        response.value = await useAuth().RecuperarPassword(payload);
    }

    if(response.value.statusCode.value == 200){
        $emit('cerrar');
    }else{
        errors['responseError']=response.value.data.message
    }
 }
}
</script>


<template>
<div style="position:relative;top:50%;left:50%;transform:translate(-50%,-50%); background-color:white; width:70%; height:70%;">
    <h2>Ingresa los datos de tu cuenta</h2>
    <form @submit.prevent >
        <p>{{errors['responseError']}}</p>
        <div v-for="field in camposReclamar">
            <div>
                <label :for="field.modelKey">{{field.label}}</label>
                <p>{{errors[field.modelKey]}}</p>
                <input :type="field.type" :name="field.modelKey" :placeholder="field.placeholder" v-model="formData[field.modelKey]">
            </div>
        </div>
            
    </form>
    <div>
        <button type="button" @click="submit">Enviar</button>
        <button type="button" @click="$emit('cerrar')">Cerrar</button>
    </div>
</div>
    
</template>

<style scoped>
    
</style>