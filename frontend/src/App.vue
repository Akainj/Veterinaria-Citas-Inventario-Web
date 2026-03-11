<script setup>
import { RouterLink, RouterView } from 'vue-router'
import Toast from './components/Toast.vue'
</script>

<template>
<!-- 
  <nav>
    <RouterLink to="/">Home</RouterLink>
    <RouterLink to="/login">login</RouterLink>
    <RouterLink to="/registro">registro</RouterLink>
    <RouterLink to="/reclamo-cuenta">reclamo</RouterLink>
    <RouterLink to="/perfil">perfil</RouterLink>
    <RouterLink to="/perfil/mascotas">perfil-mascotas</RouterLink>
    <RouterLink to="/perfil/citas">citas</RouterLink>
    <RouterLink to="/productos">prodictos</RouterLink>
    <RouterLink to="/servicios">servicios</RouterLink>
    <RouterLink to="/razas">razas</RouterLink>
    <RouterLink to="/admin/reportes">reporetes</RouterLink>
    <RouterLink to="/admin/usuarios">usuarios</RouterLink>
  </nav>
  -->
  <RouterView />
  <Toast />
</template>

<style scoped>
/*
header {
  line-height: 1.5;
  max-height: 100vh;
}
.logo {
  display: block;
  margin: 0 auto 2rem;
}

nav {
  width: 100%;
  font-size: 12px;
  text-align: center;
  margin-top: 2rem;
}

nav a.router-link-exact-active {
  color: var(--color-text);
}

nav a.router-link-exact-active:hover {
  background-color: transparent;
}

nav a {
  display: inline-block;
  padding: 0 1rem;
  border-left: 1px solid var(--color-border);
}

nav a:first-of-type {
  border: 0;
}

@media (min-width: 1024px) {
  header {
    display: flex;
    place-items: center;
    padding-right: calc(var(--section-gap) / 2);
  }

  .logo {
    margin: 0 2rem 0 0;
  }

  header .wrapper {
    display: flex;
    place-items: flex-start;
    flex-wrap: wrap;
  }

  nav {
    text-align: left;
    margin-left: -1rem;
    font-size: 1rem;

    padding: 1rem 0;
    margin-top: 1rem;
  }
}
*/
</style>
