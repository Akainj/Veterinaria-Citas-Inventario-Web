import { ProductoService } from "@/services/ProductoService";
import { useToast } from './useToast';
import { ref } from "vue";

export function useProducto() {
    const productos = ref<any>([]);
    const loading = ref<boolean>(false);
    const { showToast, ToastStatus, showToastFromCode } = useToast();

    const obtenerProductos = async (page: number = 1) => {
        try {
            loading.value = true;
            const { data } = await ProductoService.getProductos(page);
            productos.value = data.value?.data ?? [];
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
            showToastFromCode(response.value?.status ?? 500, 'producto');
            if (response.value?.ok) {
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
            showToastFromCode(response.value?.status ?? 500, 'producto');
            if (response.value?.ok) {
                await obtenerProductos();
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
            showToastFromCode(response.value?.status ?? 500, 'producto');
            if (response.value?.ok) {
                await obtenerProductos();
            }
        } catch (e) {
            showToast({
                status: ToastStatus.ERROR,
                customMessage: 'Error eliminando producto'
            });
        }
    }

    return {
        productos,
        loading,
        obtenerProductos,
        storeProducto,
        editarProducto,
        eliminarProducto
    }
}