import { ref, watch } from "vue";
import { useFechaStore } from "@/stores/FechaStore";
import { ReporteService } from "@/services/ReporteService";
import { useToast } from "./useToast";
import type { GeneralReporte, TrabajadorReporte } from "@/interfaces/ReporteGeneral";

export function useReportes() {
    const { inicio, fin } = useFechaStore();

    const infoGeneral = ref<GeneralReporte | null>(null);
    const trabajadores = ref<TrabajadorReporte[]>([]);
    const loading = ref<boolean>(false);
    const { showToast, ToastStatus } = useToast();

    const obtenerReporteGeneral = async () => {
        try {
            loading.value = true;

            const { data, response } = await ReporteService.getReporteGeneral({
                fecha_fin: fin.value,
                fecha_inicio: inicio.value
            });
            if (response.value && !response.value.ok) {
                const errorData = data.value; 

                const mensaje = errorData?.message || 'Error en rango de fechas';

                showToast({
                    status: ToastStatus.ERROR,
                    customMessage: mensaje
                });
                return;
            }

            // 2. Si todo salió bien (200 OK)
            if (data.value) {
                infoGeneral.value = data.value.data.general ?? null;
                trabajadores.value = data.value.data.trabajadores ?? [];
            }

        } catch (e: any) {
            showToast({
                status: ToastStatus.ERROR,
                customMessage: 'Error de conexión con el servidor'
            });
        } finally {
            loading.value = false;
        }
    }

    // si cambia las fechas se actualiza, que increible es la reactividad
    watch([inicio, fin], () => {
        obtenerReporteGeneral();
    });

    return {
        infoGeneral,
        trabajadores,
        loading,
        inicio,
        fin,
        obtenerReporteGeneral
    }
}   