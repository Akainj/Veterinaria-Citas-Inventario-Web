import {api} from './api';

export const ProductoService = {
    getProductos() {
        return api('/v1/producto/index').get().json();
    },

    getProducto(id: number) {
        return api('/v1/producto/search').get().json();
    },
    
    store(id: number,data:any) {
        return api('/v1/producto/store').post().json();
    },

    update(id: number, data: any) {
        return api(`/v1/producto/update/` + id, {
            body: JSON.stringify(data),
        }).patch().json();
    }, 



}

Route::middleware('auth:sanctum')->prefix('producto')->group(function(){
    Route::get('/index',[ProductoController::class,'index']); //
    Route::post('/store',[ProductoController::class,'store']); //00
    Route::patch('/update/{id}',[ProductoController::class,'update']);//
    Route::post('/search',[ProductoController::class,'search']); //
    Route::delete('/delete/{id}',[ProductoController::class,'delete']);
});

import {api} from './api';

export const TrabajadorService = {
    getTrabajadores() {
        return api('/v1/trabajador/trabajadores').get().json();
    },

    getTrabajador(id: number) {
        return api('/v1/trabajador/trabajadores/' + id).get().json();
    },

    update(id: number, data: any) {
        return api('/v1/trabajador/trabajadores/' + id, {
            body: JSON.stringify(data),
        }).put().json(); 
    },

    syncHorarios(id: number, horarios: number[]) {
        return api('/v1/trabajador/trabajadores/' + id + '/horarios', {
            body: JSON.stringify({ horarios: horarios }), 
        }).put().json(); 
    },

    desactivar(id: number) {
        return api('/v1/trabajador/trabajadores/' + id + '/desactivar').delete().json();
    },

    activar(id: number) {
        return api('/v1/trabajador/trabajadores/' + id + '/activar').put().json(); 
    },

    store(data: any) {
        return api('/v1/auth/createTrabajador', {
            body: JSON.stringify(data),
        }).post().json();
    },
}