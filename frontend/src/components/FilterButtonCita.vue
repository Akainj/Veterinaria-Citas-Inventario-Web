<script setup lang="ts">
import { ref,computed,onMounted,onUnmounted } from 'vue';
//import CitaInterface from '../interfaces/CitaInterface';
const isOpen = ref(false);
const props = defineProps<{
  user:any
}>();
const ownerRef = ref<HTMLElement|null>(null)
onMounted(() => document.addEventListener('click', handleClickOutside, true))
onUnmounted(() => document.removeEventListener('click', handleClickOutside, true))

const handleClickOutside = (event: MouseEvent) => {
  if (ownerRef.value && !ownerRef.value.contains(event.target as Node)) {
    isOpen.value = false
  }else{
    console.log('falso')
  }
}
const emit = defineEmits<{
    (e:'search',search:any):void
}>();
/*modal search inputs */
const raza = ref<string>('');
const animal = ref<string>('');
const mascota = ref<string>('');
const trabajador = ref<string>('');
const cliente = ref<string>('');
const exclude_deleted = ref<boolean>(false);
const tipo = ref<string>('');
const f_final = ref<string>('')
const f_inicial = ref<string>(''); 
const search = computed<any>(()=>({
  raza: raza.value,
  tipo: tipo.value,
  exclude_deleted: exclude_deleted.value,
  animal:animal.value,
  mascota:mascota.value,
  trabajador:trabajador.value,
  cliente:cliente.value,
  fecha_final:f_final,
  fecha:f_inicial
}));



const buscar = ()=>{
  emit('search',search.value);
}
const limpiar = ()=>{
  raza.value = '';
  tipo.value = '';
  exclude_deleted.value = false;
  animal.value = '';
  mascota.value = '';
  trabajador.value = '';
  cliente.value = '';
  f_inicial.value='';
  f_final.value='';
  emit('search',search.value);
}
const toggleDropdown = () => {
    isOpen.value = !isOpen.value;
};
console.log('ghooa');
console.log(props.user.getUser.rol);
</script>

<template>
    <div class="dropdown-wrapper" ref="ownerRef">
        <button class="btn-search" :class="{ open: isOpen }" @click="toggleDropdown">
            <svg class="icon-search" viewBox="0 0 24 24">
            <circle cx="11" cy="11" r="7"/>
            <line x1="16.5" y1="16.5" x2="22" y2="22"/>
        </svg>
        Filtrar
        <svg class="chevron" :class="{ rotated: isOpen }" viewBox="0 0 12 12">
            <polyline points="2,4 6,8 10,4"/>
        </svg>
        </button>

        <div class="dropdown" :class="{ show: isOpen }">
          <div class="wrapper-header-line">
            <div class="line"></div><span class="header-dropdown">Filtros</span> <div class="line"> </div>
          </div>
          <div class="wrapper-filters">
            <div>
              <input type="checkbox" name="" v-model="exclude_deleted"> <span class="text-color font-size-text">Excluir mascotas eliminadas</span>
            </div>
            <div class="wrapper-filter-generic">
              <label for="razas" class="text-color font-size-text">Razas</label>
              <input type="text" name="razas"  placeholder="Ingrese la raza" class="text-tarea" v-model="raza">
            </div>
            <div class="wrapper-filter-generic">
              <label for="tipo" class="text-color font-size-text">Tipo</label>
              <input type="text" name="tipo"  placeholder="Ingrese el tipo de cita" class="text-tarea " v-model="tipo">
            </div>
            <div v-if="props.user.getUser.rol !== 'cliente'" class="wrapper-filter-generic">
              <label for="cliente" class="text-color font-size-text">Cliente</label>
              <input type="text" name="cliente"  placeholder="Ingrese un cliente" class="text-tarea" v-model="cliente">
            </div>
            <div v-if="props.user.getUser.rol !== 'trabajador'" class="wrapper-filter-generic">
              <label for="trabajador" class="text-color font-size-text">Veterinario</label>
              <input type="text" name="trabajador"  placeholder="Ingrese un veterinario" class="text-tarea" v-model="trabajador">
            </div>
            <div class="wrapper-filter-generic">
              <label for="mascota" class="text-color font-size-text">Mascota</label>
              <input type="text" name="mascota"  placeholder="Ingrese una mascota" class="text-tarea" v-model="mascota"> 
            </div>
            <div class="wrapper-filter-generic">
              <label for="animal" class="text-color font-size-text">Animal</label>
              <input type="text" name="animal"  placeholder="Ingrese un animal" class="text-tarea" v-model="animal"> 
            </div>
            <div class="wrapper-header-line">
            <div class="line"></div><span class="header-dropdown">Fecha</span> <div class="line"> </div>
          </div>
          <div class="date-wrapper">
            <div class="date-subwrapper">
              <label for="Tipo" class="tittle-wrapper-date text-color font-size-text" >Inicial</label>
              <input type="date" name="Tipo"  placeholder="Tipo" v-model="f_inicial" class="text-color-calendar font-size-text">
            </div>
            <div class="date-subwrapper">
              <label for="Tipo" class="tittle-wrapper-date text-color font-size-text">Final</label>
              <input type="date" name="Tipo"  placeholder="Tipo" dissabled="false" v-model="f_final" class="text-color-calendar font-size-text">
            </div>
          </div>
          <div class="wrapper-btn">
            <button type="submit" class="btn-search-modal" @click="buscar">Buscar</button>
            <button type="button" class="btn-search-modal" @click="limpiar">Limpiar</button>
          </div>

          </div>
        <div>
            
        </div>
        </div>
    </div>
</template>

<style scoped>
.wrapper-btn{
  margin-top: 15px;
  display:flex;
  justify-content: center;
  gap: 8px;
}
.btn-search-modal{
  display: flex;
  align-items: center;
  gap: 8px;
  padding: 9px 18px;
  border: none;
  border-radius: 6px;
  border: 1.5px solid rgba(109, 76, 65, 0.51);
  color: #523013;
  font-weight: 700;
  font-size: 14px;
  cursor: pointer;
}
.btn-search-modal:hover{
  background-color:#523013;
  color:#ffffff;
}
.wrapper-input{
  width: 100%;
  box-sizing: border-box;
  border: 1px solid #D7CCC8;
  border-radius: 0.2rem;
}
.wrapper-input:focus{
  outline: none;
  background-color: #F9F5F0;
}

.wrapper-filter-generic{
  display:flex;
  flex-direction:column;
}

.date-wrapper{
  display:flex;
}
.date-subwrapper{
  width: 50%;
  display:flex;
  align-items:center;
  flex-direction:column;
}
.tittle-wrapper-date{
  text-align:center;
}
.text-color{
        color: #a7825d;
    }
    .font-size-text{
        font-size:14px;
        margin-top:5px;
    }
.header-dropdown{
    font-size: 20px;
    font-weight: bold;
    color: #c45a5a;
}
.text-tarea{
    margin-top:5px;
    outline:none;
    border: 1px solid #a7825d;
    color: #3B2A1A;
    background-color: #f0e6da;
    border-radius: 4px;
    resize: none;
    padding: 2px;
    width:100%
}
.line{
    display:inline-block;
    width: 100%;
    height: 1px;
    background-color: #c45a5a;
}
.wrapper-header-line{
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 8px;
}
.dropdown-wrapper {
    position: relative;
}
.text-color-calendar{
  background-color: #F0E6DA;
border: 1px solid #A7825D;
border-radius:4px;
color: #3B2A1A;
}
.btn-search {
  display: flex;
  align-items: center;
  gap: 8px;
  padding: 9px 18px;
  background: #dc7474;
  border: none;
  border-radius: 10px;
  color: white;
  font-weight: 700;
  font-size: 14px;
  cursor: pointer;
  transition: background 0.15s, transform 0.1s;
  box-shadow: 0 2px 8px rgba(220, 116, 116, 0.35);
}
.btn-search:hover { background: #c45a5a; transform: translateY(-1px); }
.btn-search:active { transform: scale(0.97); }
.btn-search.open { background: #c45a5a; }

.icon-search {
  width: 16px;
  height: 16px;
  stroke: white;
  fill: none;
  stroke-width: 2.2;
  stroke-linecap: round;
  flex-shrink: 0;
}

.chevron {
  width: 10px;
  height: 10px;
  stroke: white;
  fill: none;
  stroke-width: 2.2;
  stroke-linecap: round;
  transition: transform 0.2s;
  flex-shrink: 0;
}
.chevron.rotated { transform: rotate(180deg); }

.dropdown {
  position: absolute;
  top: calc(100% + 10px);
  left: 0;
  width: 350px;
  max-height: 200px;
  overflow-y: auto;
  background: #eddcce;
  border: 0.5px solid #e8d5c4;
  border-radius: 5px;
  border:1px solid #d7ccc8;
  box-shadow: 0 12px 32px rgba(0, 0, 0, 0.1);
  z-index: 100;
  padding: 10px;
  display: none;
  flex-direction: column;
  gap: 14px;
}
.dropdown.show { display: flex; }
</style>