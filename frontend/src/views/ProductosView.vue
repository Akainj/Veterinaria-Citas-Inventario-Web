<script setup lang="ts">
import modal from '../components/modals/ProductoAdd.vue';
</script>

<template>
    <div class="wip-container">
        <h1 class="wip-text">
            <span class="letter">W</span>
            <span class="letter">I</span>
            <span class="letter">P</span>
        </h1>
        <modal header="Agregar producto" />
    </div>
</template>

<style scoped>
.wip-container {
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    width: 100%;
    background: linear-gradient(135deg, #D2691E 0%, #A0522D 50%, #8B4513 100%);
}

.wip-text {
    font-size: 8rem;
    font-weight: bold;
    display: flex;
    gap: 10px;
}

.letter {
    animation: rainbow 2s linear infinite, bounce 1s ease-in-out infinite;
}

.letter:nth-child(1) {
    animation-delay: 0s;
}

.letter:nth-child(2) {
    animation-delay: 0.2s;
}

.letter:nth-child(3) {
    animation-delay: 0.4s;
}

@keyframes bounce {
    0%, 100% {
        transform: translateY(0);
    }
    50% {
        transform: translateY(-20px);
    }
}

@keyframes rainbow {
    0% {
        color: #ff0000;
    }
    14% {
        color: #ff7f00;
    }
    28% {
        color: #ffff00;
    }
    42% {
        color: #00ff00;
    }
    57% {
        color: #0000ff;
    }
    71% {
        color: #4b0082;
    }
    85% {
        color: #9400d3;
    }
    100% {
        color: #ff0000;
    }
}
</style>

