<script setup lang="ts">
import { ref, computed,watch } from 'vue'
import {useUserStore} from "@/stores/user";
import { Cita } from '@/Types/Cita';
const pinia = useUserStore();
const props = defineProps<{
  modelValue?: string       // fecha seleccionada en formato YYYY-MM-DD
  citas?: Cita[]
  allowFuture?: boolean     // permite fechas futuras
  allowPast?: boolean       // permite fechas pasadas
  allowFetcing?:boolean
  isForAppointment?:boolean,
  shouldBeClienteDissable?:boolean,
  shouldJustView?:boolean
}>();
  const shouldBeClienteDissableref = ref<boolean|null>(props.shouldBeClienteDissable);
if(shouldBeClienteDissableref.value && pinia.getUser.rol=="cliente"){
  shouldBeClienteDissableref.value=true
}else{
  shouldBeClienteDissableref.value=false
}
watch(() => props.modelValue, (val) => {
  if (!val) {
    month.value = now.getMonth();
    year.value = now.getFullYear();
    selectedDate.value = undefined;
    return;
  }

  const parts = val.split('-');

  year.value = Number(parts[0]);
  month.value = Number(parts[1]) - 1;
  selectedDate.value = val;
});

const emit = defineEmits<{
  (e: 'update:modelValue', value: string): void
}>()

const Meses: string[] = ['Enero','Febrero','Marzo','Abril','Mayo','Junio','Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre']
const now: Date =  new Date()
const month = ref<any>(now.getMonth())
const year = ref<any>(now.getFullYear())
const ThisYear = ref<any>(now.getFullYear());
const ThisMonth = ref<any>(now.getMonth());
const isCurrentMonth = computed(() =>
  month.value === now.getMonth() && year.value === now.getFullYear()
)
const shouldBeDissabled = ref<boolean>(false);



if(props.isForAppointment && month.value == ThisMonth.value && year.value <= ThisYear.value ){
  shouldBeDissabled.value = true;
}
// Días del mes anterior que se muestran
  const prevDays = computed(() => {
  const startDay: any = new Date(year.value, month.value, 1).getDay()
  console.log('startDay: '+startDay);
  const endPrev: any = new Date(year.value, month.value, 0).getDate()
  console.log('endeprev: '+endPrev);
  return Array.from({ length: startDay }, (_, i) => endPrev - startDay + i + 1)
})

// Días del mes actual
const currentDays = computed(() => {
  const endDate: any =  new Date(year.value, month.value + 1, 0).getDate()
  return Array.from({ length: endDate }, (_, i) => i + 1)
})

// Días del mes siguiente para completar la grilla
const nextDays = computed(() => {
  const total = prevDays.value.length + currentDays.value.length
  const remaining = total % 7 === 0 ? 0 : 7 - (total % 7)
  return Array.from({ length: remaining }, (_, i) => i + 1)
})

function pad(n: number) {
  return String(n).padStart(2, '0')
}

function dateStr(day: number) {
  return `${year.value}-${pad(month.value + 1)}-${pad(day)}`
}

function isToday(day: number) {
  return day === now.getDate() && month.value === now.getMonth() && year.value === now.getFullYear()
}
const selectedDate = ref<string | undefined>(props.modelValue)
function isSelected(day: number) {
   return selectedDate.value === dateStr(day)
}

function isDisabled(day: number) {
  const date = new Date(year.value, month.value, day)
  const today = new Date(now.getFullYear(), now.getMonth(), now.getDate())
  const tomorrow = new Date(now.getFullYear(), now.getMonth(), now.getDate() + 1)
  if(props.shouldJustView)return true;
  if(date.getDay()==0 && props.isForAppointment)return true
  if (props.allowFuture && !props.allowPast){
    if(pinia.getUser.rol=='cliente'){
       return date < tomorrow
    }else{
      return (!(today.getTime()==date.getTime()) && (date<tomorrow))
    }
  }  // solo futuras
  if (props.allowPast && !props.allowFuture) return date > today      // solo pasadas
  return false  // ambos o ninguno = todas permitidas
}

function selectDay(day: number) {
  if (isDisabled(day) || shouldBeClienteDissableref.value) return
  selectedDate.value = dateStr(day)
  emit('update:modelValue', dateStr(day))
  console.log(dateStr(day));
}

function prevMonth() {
  if (month.value === 0) {
    month.value = 11
    year.value--
  } else {
    month.value--
  }
  if(props.isForAppointment && month.value == ThisMonth.value && year.value <= ThisYear.value){
      shouldBeDissabled.value = true;
  }
}

function nextMonth() {
  if (!props.allowFuture && isCurrentMonth.value) return
  if (month.value === 11) {
    month.value = 0
    year.value++
  } else {
    month.value++
  }
  if(props.isForAppointment && month.value > ThisMonth.value && year.value >= ThisYear.value){
      console.log('aqui se habilita')
      shouldBeDissabled.value = false;
    }else{
      console.log(month.value)
      console.log(ThisMonth.value)
      console.log(year.value)
      console.log(ThisYear.value)
    console.log('fallback q no deberia de existir')
  }
}

// para verificar si un dia tiene al menos una cita registrada
function tieneCita(dia: number){
  if(!props.citas) return false;

  const fechaActual = dateStr(dia); 
  return props.citas.some(cita => {
    const fechaCita = cita.fecha.split('T')[0]; 
    return fechaCita === fechaActual;
  });
}

// contar las citas en un dia
function conteoCitas(dia: number){
  if(!props.citas) return 0;
  const fechaActual = dateStr(dia); 
  
  return props.citas.filter(cita => {
    const fechaCIta = cita.fecha.split('T')[0];
    return fechaCIta === fechaActual;
  }).length;
}

// funcion para la intensidad
function getIntensidad(dia: number){
  const total = conteoCitas(dia);
  if(total === 0) return '';
  if(total === 1) return 'has-appointment-low';
  if(total >= 2 && total <= 3) return 'has-appointment-medium';
  return 'has-appointment-high';
}

</script>




<template>
  <div class="calendar">
    <div class="calendar-header">
      <button class="nav-btn" @click="prevMonth" :disabled="shouldBeDissabled || shouldJustView">&#8249;</button>
      <span class="month-label">{{ Meses[month] }} {{ year }}</span>
      <button class="nav-btn" @click="nextMonth" :disabled="shouldJustView ||(!allowFuture && isCurrentMonth)">&#8250;</button>
    </div>

    <div class="calendar-grid">
      <div class="day-name" v-for="d in ['Do','Lu','Ma','Mi','Ju','Vi','Sa']" :key="d">{{ d }}</div>

      <!-- Días mes anterior -->
      <div
        v-for="(day, i) in prevDays"
        :key="'prev-'+i"
        class="day other-month"
      >{{ day }}</div>

      <!-- Días mes actual -->
      <div
        v-for="day in currentDays"
        :key="'cur-'+day"
        class="day"
        :class="[{
          'today': isToday(day),
          'selected': isSelected(day),
          'disabled': isDisabled(day) || shouldBeClienteDissableref,
          'allowed': !isDisabled(day) && !shouldBeClienteDissableref,
        }, getIntensidad(day)
        ]"
        @click="selectDay(day)"
      >{{ day }}</div>

      <!-- Días mes siguiente -->
      <div
        v-for="(day, i) in nextDays"
        :key="'next-'+i"
        class="day other-month"
      >{{ day }}</div>
    </div>
  </div>
</template>


<style scoped>

.calendar {
  width: 280px;
  background: #F5EBE0;
  border: 0.5px solid #D4B8A0;
  border-radius: 8px;
  padding: 16px;
  font-family: 'Georgia', serif;
}

.calendar-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 12px;
}

.month-label {
  font-size: 14px;
  font-weight: 600;
  color: #5C3D2E;
  text-transform: capitalize;
}

.nav-btn {
  background: none;
  border: none;
  font-size: 20px;
  cursor: pointer;
  color: #5C3D2E;
  padding: 0 6px;
  line-height: 1;
}

.nav-btn:disabled {
  opacity: 0.3;
  cursor: not-allowed;
}

.calendar-grid {
  display: grid;
  grid-template-columns: repeat(7, 1fr);
  gap: 2px;
}

.day-name {
  text-align: center;
  font-size: 11px;
  color: #A0856E;
  padding: 4px 0;
  font-weight: 600;
}

.day {
  text-align: center;
  padding: 6px 2px;
  font-size: 13px;
  border-radius: 50%;
  cursor: default;
  color: #3a2a1e;
  transition: background 0.15s;
}

.day.allowed {
  cursor: pointer;
}

.day.allowed:hover {
  background: #D4B8A0;
}

.day.today {
  font-weight: bold;
  border: 1px solid #A0856E;
}

.day.selected {
  background: #5C3D2E;
  color: #F5EBE0;
  border-radius: 50%;
}

.day.disabled {
  color: #C9B5A8;
  cursor: not-allowed;
}

.day.other-month {
  color: #C9B5A8;
}

.day.has-appointment-low {
  border: 1.5px solid #D4B8A0; 
  color: #5C3D2E;
}


.day.has-appointment-medium {
  border: 2px solid #BE570D; 
  color: #BE570D;
  font-weight: 700;
}


.day.has-appointment-high {
  background: #BE570D; 
  color: #F5EBE0 !important; 
  border: 2px solid #4a2c10;
  font-weight: 900;
  box-shadow: 0 0 5px rgba(190, 87, 13, 0.4);
}


.day.today.has-appointment-high {
  outline: 2px solid #4a2c10;
  outline-offset: 1px;
}
</style>