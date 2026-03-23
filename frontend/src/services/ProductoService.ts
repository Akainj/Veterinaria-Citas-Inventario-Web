import { api } from './api';

export const ProductoService = {
    
    getProductos(page: number = 1) {
        return api(`/producto/index?page=${page}`).get().json();
    },

    getProducto(data: any) {
        return api('/producto/search', {
            body: JSON.stringify(data)
        }).post().json();
    },
    
    store(data: any) {
        return api('/producto/store', {
            body: JSON.stringify(data)
        }).post().json();
    },

    update(id: number, data: any) {
        return api(`/producto/update/${id}`, {
            body: JSON.stringify(data),
        }).patch().json();
    }, 

    delete(id: number) {
        return api(`/producto/delete/${id}`).delete().json();
    },
}