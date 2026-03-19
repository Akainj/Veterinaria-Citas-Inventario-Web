<script setup lang="ts">
    import {User} from '@/data/RegistroCliente';
    import {registerValidator} from '@/validations/AuthValidation'
    import { ref, watch,reactive } from 'vue';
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
    <div class="flex flex-col items-center justify-center px-10 py-8 pb-5 bg-[#eddcce] border-2 border-[#523013] rounded-[20px] max-h-[80%]">
        <h2 class="text-3xl text-[#523013] font-extrabold text-center mb-4">Crear cuenta</h2>
        <form @submit.prevent="submit">
            <div class="grid grid-cols-2 grid-rows-5">
                <div v-for="field in fields" class="px-2">
                    <div>
                        <label :for="field.modelKey" class="block text-[#523013] mb-[6px] font-bold">{{field.label}}</label>
                        <p class="text-[#b51f1f] block text-sm font-bold">{{errors[field.modelKey]}}{{response?.data?.errors?.[field.modelKey]?.[0]}}</p>
                        <input :type="field.type" :name="field.modelKey" :placeholder="field.placeholder" v-model="formData[field.modelKey]"
                        class="w-full py-2 px-3 rounded-md bg-[#fcf7f2] font-extrabold text-[#523013] border-b-2 border-b-[#812c8f] focus:outline-none">
                    </div>
                </div>
            </div>
            
            <div class="px-2">
                <button type="submit" class="w-full py-3 mb-2 mt-5 flex items-center font-extrabold justify-center text-xl rounded-md bg-[#fcf7f2] text-[#812c8f] hover:scale-105 cursor-pointer shadow-lg hover:text-[#fcf7f2] hover:bg-[#812c8f]">
                    <span class="px-1">Registrar</span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-plus-icon lucide-plus"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
                </button>  
            </div>
        </form>
    </div>    
</template>

<style scoped>
    
</style>