<template>
  <div class="calendar">
    <div class="calendar-header">
      <button class="nav-btn" @click="prevMonth">&#8249;</button>
      <span class="month-label">{{ Meses[month] }} {{ year }}</span>
      <button class="nav-btn" @click="nextMonth" :disabled="!allowFuture && isCurrentMonth">&#8250;</button>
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
        :class="{
          'today': isToday(day),
          'selected': isSelected(day),
          'disabled': isDisabled(day),
          'allowed': !isDisabled(day)
        }"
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

<script setup lang="ts">
import { ref, computed } from 'vue'

const props = defineProps<{
  modelValue?: string       // fecha seleccionada en formato YYYY-MM-DD
  allowFuture?: boolean     // permite fechas futuras
  allowPast?: boolean       // permite fechas pasadas
}>()

const emit = defineEmits<{
  (e: 'update:modelValue', value: string): void
}>()

const Meses = ['Enero','Febrero','Marzo','Abril','Mayo','Junio','Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre']

const now = new Date()
const month = ref(now.getMonth())
const year = ref(now.getFullYear())

const isCurrentMonth = computed(() =>
  month.value === now.getMonth() && year.value === now.getFullYear()
)

// Días del mes anterior que se muestran
const prevDays = computed(() => {
  const startDay = new Date(year.value, month.value, 1).getDay()
  const endPrev = new Date(year.value, month.value, 0).getDate()
  return Array.from({ length: startDay }, (_, i) => endPrev - startDay + i + 1)
})

// Días del mes actual
const currentDays = computed(() => {
  const endDate = new Date(year.value, month.value + 1, 0).getDate()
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

function isSelected(day: number) {
  return props.modelValue === dateStr(day)
}

function isDisabled(day: number) {
  const date = new Date(year.value, month.value, day)
  const today = new Date(now.getFullYear(), now.getMonth(), now.getDate())
  const tomorrow = new Date(now.getFullYear(), now.getMonth(), now.getDate() + 1)

  if (props.allowFuture && !props.allowPast) return date < tomorrow  // solo futuras
  if (props.allowPast && !props.allowFuture) return date > today      // solo pasadas
  return false  // ambos o ninguno = todas permitidas
}

function selectDay(day: number) {
  if (isDisabled(day)) return
  emit('update:modelValue', dateStr(day))
}

function prevMonth() {
  if (month.value === 0) {
    month.value = 11
    year.value--
  } else {
    month.value--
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
}
</script>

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
</style>