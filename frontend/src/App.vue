<script setup>
import { RouterLink, RouterView } from 'vue-router'
import Toast from './components/Toast.vue'
</script>

<template>

  <header class="bg-sky-100">
    <img alt="Vue logo" class="logo " src="@/assets/logo.svg" width="125" height="125" />

    <div class="wrapper bg-sky-100">
      <HelloWorld msg="You did it!" />

      <nav>
        <RouterLink to="/">Home</RouterLink>
        <RouterLink to="/about">About</RouterLink>
      </nav>
    </div>
  </header>

  <RouterView />
  <Toast />
</template>
