import { createFetch } from '@vueuse/core';
import {token} from '@/stores/auth';
import {useRouter} from 'vue-router';
const baseUrl = 'http://127.0.0.1:8000/api/v1';

export const fetchWithoutVerifying  = createFetch({
    baseUrl:baseUrl,
    combination: 'chain', 
    fetchOptions: {
        headers:{
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        }
    },
    options:{
        updateDataOnError:true,
    }
});

export const fetchWithVerifying  = createFetch({
    baseUrl:baseUrl,
    combination: 'overwrite', 
    fetchOptions: {
        headers:{
            'Content-Type': 'application/json',
            'Accept': 'application/json',
        }
    },options:{
        updateDataOnError:true,
        async beforeFetch({ options }) {
            const authToken = token();
            if(!authToken.getToken()){
                const router = useRouter();
                router.push({name:'login'});
                return { options };
            };
            options.headers = {
                ...options.headers,
                Authorization: `Bearer ${authToken.getToken()}`,
            };
            return { options };
        },
        async onFetchError(ctx) {
            if(ctx.response?.status==401){
                const authToken = token();
                authToken.removeToken();
                const router = useRouter();
                if(router.currentRoute.value.name !== 'login') router.push({name:'login'});
            }
            return ctx ;
        }
    }
});


