<script setup lang="ts">
    import {User} from '@/data/RegistroCliente';
    import {registerValidator} from '@/validations/AuthValidation'
    import { ref,watch,reactive } from 'vue';
    import useAuth from '@/composables/useAuth';
    
        const props = defineProps<{
        required : boolean
    }>();

    const emit = defineEmits<{
        (e:'success'):void
    }>();

    const fields = User(props.required).filter(function(value){
        return value.required === true;
    });
    const errors = reactive<Record<string,string>>({});
    const formData = reactive<Record<string,any>>({});

    const response = ref<any>(null)
    fields.forEach(field => {
        formData[field.modelKey] = '';
    })

    async function submit(){
        const result = registerValidator(formData);
        Object.keys(errors).forEach(key => delete errors[key])
        Object.assign(errors, result.errors);
 
        if(result.isValid){
            const payload = {...formData};
            response.value = await useAuth().createUserDigital(payload);
            if(response.value.statusCode == 200){
                emit('success');
            }
        }
    }
</script>


<template>
    <form @submit.prevent >
        <div v-for="field in fields">
            <div>
                <label :for="field.modelKey">{{field.label}}</label>
                <p style="color:red;">{{errors[field.modelKey]}}{{response?.data?.errors?.[field.modelKey]?.[0]}}</p>
                <input :type="field.type" :name="field.modelKey" :placeholder="field.placeholder" v-model="formData[field.modelKey]">
            </div>
        </div>
            
        <button type="submit" @click="submit">hola</button>
    </form>
</template>

<style scoped>
    
</style>