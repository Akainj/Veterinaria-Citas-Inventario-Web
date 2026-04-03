import {api} from './api';

export const clienteService = {

    getFullClientes(){
        return api('v1/user/full').get().json();
    },

    getClientes(page: number = 1){
        return api('/v1/user/index?page=' + page).get().json();
    },
    store(data:any){
        return api('/v1/auth/createUserirl', {
            body: JSON.stringify(data),
        }).post().json();
    }
}