import {api} from './api';

export const clienteService = {
    getClientes(page: number = 1){
        return api('/v1/user/index?page=' + page).get().json();
    },
    store(data:any){
        return api('/v1/auth/createUserirl', {
            body: JSON.stringify(data),
        }).post().json();
    }
}