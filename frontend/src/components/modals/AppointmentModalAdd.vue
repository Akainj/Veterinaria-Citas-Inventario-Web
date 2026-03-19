<script setup lang="ts">
import {useUserStore} from "@/stores/user";
import {ref} from "vue";
const pinia = useUserStore();
const showOwner = ref<boolean>(false);
console.log(pinia.getUser.rol)  ;
const props = defineProps<{
    message:string,
    state?:string
}>();

</script>

<template>
    <div class="modal">
        <div class="wrapper-modal">
            <form>
                <div v-if="pinia.getUser.rol != 'cliente'" @click="showOwner = !showOwner">
                    <p>Dueños</p>
                    <div v-if="showOwner">
                        Hola Dueños
                    </div>
                </div>
                <div>
                    Mascota
                </div>
                <div>
                    tipo
                </div>
                <div v-if="pinia.getUser.rol != 'trabajador'">
                    Veterinario
                </div>
                <div >
                    Hora
                </div>
                <div>
                    <button type="submit">Enviar</button>
                    <button type="button">Cancelar</button>
                </div>
            </form>
        </div>
    </div>
</template>

<style scoped>

    .modal{
        z-index: 90;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color:rgba(78, 78, 78, 0.05);
        blur: 3px;
        backdrop-filter: blur(1px);
    }
    .wrapper-modal{
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%,-50%);
        background-color: #F9F5F0;
        width: clamp(200px, 80%, 1200px);
        padding: 10px 20px;
        height:clamp(200px, 80%, 1200px);
    }
</style>