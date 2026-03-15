import {api} from './api';

export const animalService = {
    getAnimales(page: number = 1){
        return api('/v1/animales/index?page=' + page).get().json();
    },
    store(data:any){
        return api('/v1/animales/store',{
            body: JSON.stringify(data),
        }).post().json();
    },
    update(id:number,data:any){
        return api('/v1/animales/update/' + id,{
            body: JSON.stringify(data),
        }).patch().json();
    },
    delete(id:number){
        return api('/v1/animales/delete/' + id).delete().json();
    },
    cambiarEstado(id:number){
        return api('/v1/animales/cambiar-estado/' + id).put().json();
    }
}