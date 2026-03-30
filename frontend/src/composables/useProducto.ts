
import { ProductoService } from "@/services/ProductoService";
import { useToast } from './useToast';
import { ref } from "vue";

export function useProducto() {
    const productos = ref<any>([]);
    const paginacion = ref<{ current_page: number; last_page: number; per_page: number; total: number; } | null>(null);
    const loading = ref<boolean>(false);
    const { showToast, ToastStatus, showToastFromCode } = useToast();

    const obtenerProductos = async (page: number = 1) => {
        try {
            loading.value = true;
            const { data } = await ProductoService.getProductos(page);

            if (data.value && data.value.data) {
                productos.value = data.value.data;
            } else {
                productos.value = [];
            }

            if (data.value) {
                paginacion.value = {
                    current_page: data.value.current_page,
                    last_page:    data.value.last_page,
                    per_page:     data.value.per_page,
                    total:        data.value.total,
                };
            } else {
                paginacion.value = null;
            }

        } catch (e) {
            showToast({
                status: ToastStatus.ERROR,
                customMessage: 'Error cargando los productos'
            });
        } finally {
            loading.value = false;
        }
    }

    const storeProducto = async (data: any) => {
        try {
            const { response } = await ProductoService.store(data);

            let status = 500;
            if (response.value && response.value.status) {
                status = response.value.status;
            }
            showToastFromCode(status, 'producto');

            if (response.value && response.value.ok) {
                await obtenerProductos();
            }
        } catch (e) {
            showToast({
                status: ToastStatus.ERROR,
                customMessage: 'Error creando producto'
            });
        }
    }

    const editarProducto = async (id: number, data: any) => {
        try {
            const { response } = await ProductoService.update(id, data);

            let status = 500;
            if (response.value && response.value.status) {
                status = response.value.status;
            }
            showToastFromCode(status, 'producto');

            if (response.value && response.value.ok) {
                const idx = productos.value.findIndex((p: any) => p.id === id);
                if (idx !== -1) {
                    productos.value[idx] = { ...productos.value[idx], ...data };
                }
            }
        } catch (e) {
            showToast({
                status: ToastStatus.ERROR,
                customMessage: 'Error actualizando producto'
            });
        }
    }

    const eliminarProducto = async (id: number) => {
        try {
            const { response } = await ProductoService.delete(id);

            let status = 500;
            if (response.value && response.value.status) {
                status = response.value.status;
            }
            showToastFromCode(status, 'producto');

            if (response.value && response.value.ok) {
                productos.value = productos.value.filter((p: any) => p.id !== id);
            }
        } catch (e) {
            showToast({
                status: ToastStatus.ERROR,
                customMessage: 'Error eliminando producto'
            });
        }
    } 
    
    const cambiarEstadoProducto = async (id: number) => {
        try {
            const productoActual = productos.value.find((p: any) => p.id === id);
            
            if (!productoActual) {
                return false;
            }
            
            let nuevaVisibilidad = 'visible';
            if (productoActual.visibilidad === 'visible') {
                nuevaVisibilidad = 'invisible';
            }
            
            const dataAActualizar = { ...productoActual, visibilidad: nuevaVisibilidad };

            await editarProducto(id, dataAActualizar);
            return true;
        } catch (e) {
            return false;
        }
    };

    return {
        productos,
        paginacion,
        loading,
        obtenerProductos,
        storeProducto,
        editarProducto,
        eliminarProducto,
        cambiarEstadoProducto,
    }
} 