<script setup lang="ts">
</script>

<template>
    <div class="modal-wrapper">
        <h2 class="header">Verificando tu cuenta</h2>
        <p class="text">¡esto puede tardar unos sengundos!</p>
        <div class="loader"></div>
    </div>
</template>

<style scoped>
    .modal-wrapper{
        position: absolute;
        top: 50%;
        left: 50%;
        width: 40vw;
        height: 50vh;
        min-width: 500px;
        transform: translate(-50%,-50%);
        background-color: #E9E5F0;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .header{
        margin-top: 10px;
        font-size: 40px;
        font-weight: bold;
    }
    .text{
        margin-top: 10px;
        font-size: 30px;
    }

    /* HTML: <div class="loader"></div> */
    /* HTML: <div class="loader"></div> */
.loader {
  width: 80px;
  margin-top: 30px;
  aspect-ratio: 1;
  --c:no-repeat radial-gradient(farthest-side,#514b82 92%,#0000);
  background: 
    var(--c) 50%  0, 
    var(--c) 50%  100%, 
    var(--c) 100% 50%, 
    var(--c) 0    50%;
  background-size: 20px 20px;
  animation: l18 1s infinite;
  position: relative;
}
.loader::before {    
  content:"";
  position: absolute;
  inset:0;
  margin: 3px;
  background: repeating-conic-gradient(#0000 0 35deg,#514b82 0 90deg);
  -webkit-mask: radial-gradient(farthest-side,#0000 calc(100% - 3px),#000 0);
  border-radius: 50%;
}
@keyframes l18 { 
  100%{transform: rotate(.5turn)}
}

</style>