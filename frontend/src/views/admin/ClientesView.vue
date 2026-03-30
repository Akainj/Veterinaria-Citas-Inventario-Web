<script setup lang="ts">
import CatalogosOptionbar from '@/components/CatalogosOptionbar.vue';
/*
import { User } from '@/data/RegistroCliente';
import CatalogosOptionbar from '@/components/CatalogosOptionbar.vue';
import { onMounted, ref } from 'vue';
import { useToast } from '@/composables/useToast';
import { useCliente } from '@/composables/useCliente';
import GenericModal from '@/components/modals/GenericModal.vue';
import CatalogosCard from '@/components/CatalogosCard.vue';
import { useItemLoading } from '@/composables/loadingItem';

const { showToast, ToastStatus } = useToast();
const showModal = ref<boolean>(false);
const clienteSeleccionado = ref<Record<string, any> | null>(null);
const {
  isLoading,
  setLoading,
  clearLoading
} = useItemLoading();
*/

</script>

<template>
    <CatalogosOptionbar titulo="Clientes" texto="Cliente"></CatalogosOptionbar>
</template>