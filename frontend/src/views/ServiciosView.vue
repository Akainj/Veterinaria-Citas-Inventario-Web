<script setup lang="ts">
import { ref } from 'vue';
import axios from 'axios';



const nombre = ref('');
const tipo = ref('medico'); 
const visibilidad = ref('visible'); 

const guardarServicio = async () => {
    try {
        const _response = await axios.put('http://127.0.0.1:8000/api/CrearServicio', {
            nombre: nombre.value,
            tipo: tipo.value,
            visibilidad: visibilidad.value
        });
        console.log(_response.data);
        alert('Servicio guardado correctamente');
        nombre.value = '';
    } catch (error) {
        console.error("Error al guardar:", error);
        alert('Error al conectar con Laravel'+error);
    }
};
</script>

<template>
  <div class="form-container">
    <h2>Registro de Servicios</h2>

    <div class="field">
      <label>Nombre del Servicio:</label>
      <input v-model="nombre" type="text" placeholder="Ej. Consulta General">
    </div>

    <div class="field">
      <label>Tipo de Servicio:</label>
      <select v-model="tipo">
        <option value="medico">Médico</option>
        <option value="estetico">Estético</option>
      </select>
    </div>

    <div class="field">
      <label>Visibilidad inicial:</label>
      <select v-model="visibilidad">
        <option value="visible">Visible</option>
        <option value="invisible">Invisible</option>
      </select>
    </div>

    <button @click="guardarServicio">Guardar Registro</button>
  </div>
</template>

<style scoped>
.form-container { max-width: 450px; margin: 2rem auto; padding: 20px; border: 1px solid #ddd; border-radius: 10px; font-family: sans-serif; }
.field { margin-bottom: 15px; display: flex; flex-direction: column; }
input, select { padding: 10px; margin-top: 5px; border-radius: 5px; border: 1px solid #ccc; }
button { background: #2c3e50; color: white; padding: 12px; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; }
button:hover { background: #34495e; }
</style>