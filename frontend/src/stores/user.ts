import { defineStore } from "pinia";
import {watch,reactive} from 'vue';
export const useUserStore = defineStore("user",()=>{
    const user = reactive<Record<string,any>>({
        name:localStorage.getItem('name'),
        rol:localStorage.getItem('rol'),
    });
    watch(user,(value)=>{
        localStorage.setItem('name',value.name);
        localStorage.setItem('rol',value.rol);
    })
    return {user};
});