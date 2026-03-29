import {api} from './api';

export const clienteService = {
    getClientes(){
        return api('/v1/user/index').get().json();
    }

    
}