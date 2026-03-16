import {api} from './api';

export const razaService = {
    getRazas(){
        return api('/v1/raza/raza').get().json();
    },
    store(data:any){
        return api('/v1/raza/raza',{
            body: JSON.stringify(data),
        }).post().json();
    },
    update(id:number,data:any){
        return api('/v1/raza/raza/' + id,{
            body: JSON.stringify(data),
        }).patch().json();
    },
    delete(id:number){
        return api('/v1/raza/raza/' + id).delete().json();
    },
    cambiarEstado(id:number){
        return api('/v1/raza/cambiar-estado/' + id).patch().json();
    }
}