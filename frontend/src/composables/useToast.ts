import { ref, reactive } from 'vue';

export type ToastStatus = 'created' | 'updated' | 'deleted' | 'status_changed' | 'error';

interface ToastOptions {
    status: ToastStatus;
    itemName?: string;
    customMessage?: string;
}

const defaultMessages: Record<ToastStatus, (itemName?: string) => string> = {
    created: (itemName = 'Elemento') => `${itemName} creado correctamente`,
    updated: (itemName = 'Elemento') => `${itemName} actualizado correctamente`,
    deleted: (itemName = 'Elemento') => `${itemName} eliminado correctamente`,
    status_changed: (itemName = 'Elemento') => `Estado de ${itemName} cambiado correctamente`,
    error: (itemName = 'Elemento') => `Error al procesar ${itemName}`
};

const defaultTitles: Record<ToastStatus, string> = {
    created: 'Creado',
    updated: 'Actualizado',
    deleted: 'Eliminado',
    status_changed: 'Estado actualizado',
    error: 'Error'
};

const defaultTypes: Record<ToastStatus, 'success' | 'error' | 'warning' | 'info'> = {
    created: 'success',
    updated: 'success',
    deleted: 'success',
    status_changed: 'info',
    error: 'error'
};

interface ToastState {
    show: boolean;
    title: string;
    message: string;
    type: 'success' | 'error' | 'warning' | 'info';
    duration: number;
}

const toastState = reactive<ToastState>({
    show: false,
    title: '',
    message: '',
    type: 'success',
    duration: 4000
});

let hideTimer: ReturnType<typeof setTimeout> | null = null;

export function useToast() {
    const showToast = (options: ToastOptions) => {
        // Limpiar timer anterior
        if (hideTimer) {
            clearTimeout(hideTimer);
            hideTimer = null;
        }
        
        const { status, itemName, customMessage } = options;
        
        // Configurar el toast
        toastState.title = defaultTitles[status];
        toastState.message = customMessage || defaultMessages[status](itemName);
        toastState.type = defaultTypes[status];
        toastState.show = true;
        
        // Auto ocultar
        hideTimer = setTimeout(() => {
            toastState.show = false;
        }, toastState.duration);
    };
    
    const hideToast = () => {
        toastState.show = false;
        if (hideTimer) {
            clearTimeout(hideTimer);
            hideTimer = null;
        }
    };
    
    return {
        toastState,
        showToast,
        hideToast,
        ToastStatus: {
            CREATED: 'created' as ToastStatus,
            UPDATED: 'updated' as ToastStatus,
            DELETED: 'deleted' as ToastStatus,
            STATUS_CHANGED: 'status_changed' as ToastStatus,
            ERROR: 'error' as ToastStatus
        }
    };
}

