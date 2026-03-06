<script setup lang="ts">
import { computed, onUnmounted } from 'vue';
import { useToast } from '../composables/useToast';

const { toastState, hideToast } = useToast();

const toastClasses = computed(() => {
    const baseClasses = 'fixed bottom-5 right-5 z-[9999] p-4 rounded-xl shadow-lg max-w-sm transform transition-all duration-300';
    
    const typeClasses = {
        success: 'bg-green-100 border-l-4 border-green-500 text-green-800',
        error: 'bg-red-100 border-l-4 border-red-500 text-red-800',
        warning: 'bg-yellow-100 border-l-4 border-yellow-500 text-yellow-800',
        info: 'bg-blue-100 border-l-4 border-blue-500 text-blue-800'
    };
    
    return `${baseClasses} ${typeClasses[toastState.type]}`;
});

const iconSvg = computed(() => {
    const icons = {
        success: `<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>`,
        error: `<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>`,
        warning: `<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>`,
        info: `<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>`
    };
    
    return icons[toastState.type];
});

onUnmounted(() => {
    hideToast();
});
</script>

<template>
    <Transition name="toast">
        <div 
            v-if="toastState.show" 
            :class="[toastClasses, 'opacity-100 translate-x-0']"
            role="alert"
        >
            <div class="flex items-start gap-3">
                <div class="flex-shrink-0" v-html="iconSvg"></div>
                <div class="flex-1">
                    <p class="font-semibold text-sm">{{ toastState.title }}</p>
                    <p class="text-sm mt-1 opacity-90">{{ toastState.message }}</p>
                </div>
                <button 
                    @click="hideToast" 
                    class="flex-shrink-0 ml-2 opacity-60 hover:opacity-100 transition-opacity"
                    aria-label="Cerrar"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        </div>
    </Transition>
</template>

<style scoped>
.toast-enter-active,
.toast-leave-active {
    transition: all 0.3s ease;
}

.toast-enter-from {
    opacity: 0;
    transform: translateX(100px);
}

.toast-leave-to {
    opacity: 0;
    transform: translateX(100px);
}
</style>
