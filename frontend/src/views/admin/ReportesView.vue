<script setup lang="ts">
import apexchart from 'vue3-apexcharts';
import type { ApexOptions } from 'apexcharts';
import { useReportes } from '@/composables/useReportes';
import { onMounted, computed, watch } from 'vue';
import StatsGrid from '@/components/StatsGrid.vue';
import { useToast } from '@/composables/useToast';

const {
    inicio,
    fin,
    infoGeneral,
    trabajadores,
    ingresosPromedios,
    finanzasTipoCita,
    finanzasPorVeterinario,
    loading,
    obtenerReporteGeneral,
    obtenerReporteGeneral2
} = useReportes();

const { showToast, ToastStatus } = useToast();

const chartOptionsCitas = computed((): ApexOptions => ({
    labels: ['Agendadas', 'Realizadas', 'Canceladas', 'En Proceso'],
    colors: ['#d4a373', '#2d5a27', '#8b0000', '#4a2c10'],
    chart: {
        type: 'donut',
        fontFamily: 'inherit',
        sparkline: { enabled: false },
        offsetY: -10
    },
    plotOptions: {
        pie: {
            customScale: 1.1,
            donut: {
                size: '75%',
                labels: {
                    show: true,
                    total: {
                        show: true,
                        label: 'Total Citas',
                        formatter: () => String(infoGeneral.value?.total_citas || 0),
                        color: '#4a2c10',
                        fontSize: '12px',
                        fontWeight: '900'
                    }
                }
            }
        }
    },
    legend: {
        position: 'bottom',
        offsetY: 0,
        fontSize: '11px',
        fontWeight: 'bold',
        labels: { colors: '#4a2c10' },
        markers: {
            fillColors: ['#d4a373', '#2d5a27', '#8b0000', '#4a2c10'],
            shape: 'circle'
        }
    },
    dataLabels: { enabled: false },
    stroke: { show: false }
}));

const chartSeriesCitas = computed(() => {
    if (!infoGeneral.value) return [0, 0, 0, 0];
    return [
        Number(infoGeneral.value.citas_agendadas),
        Number(infoGeneral.value.citas_realizadas),
        Number(infoGeneral.value.citas_canceladas),
        Number(infoGeneral.value.citas_proceso)
    ];
});

onMounted(() => {
    obtenerReporteGeneral();
    obtenerReporteGeneral2();
});

const statsMapeadas = computed(() => {
    if (!infoGeneral.value) return undefined;
    return {
        usuarios: infoGeneral.value.nuevos_clientes,
        mascotas: infoGeneral.value.nuevas_mascotas
    };
});

// validacion lógica de fechas
watch([inicio, fin], ([nuevoInicio, nuevoFin]) => {
    if (nuevoInicio && nuevoFin) {
        const fechaI = new Date(nuevoInicio);
        const fechaF = new Date(nuevoFin);

        if (fechaI > fechaF) {
            fin.value = nuevoInicio;
            showToast({ 
                status: ToastStatus.WARNING, 
                customMessage: 'La fecha de inicio no puede ser mayor a la de fin' 
            });
        }
    }
});
</script>

<template>
    <div class="h-screen bg-[#faf7f2] overflow-y-auto custom-scroll">
        <div class="p-6 lg:p-10 max-w-7xl mx-auto">

            <header class="mb-10 flex flex-col md:flex-row md:items-end justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2 mb-1">
                        <span class="w-8 h-[2px] bg-[#BE570D]"></span>
                        <span class="text-[#BE570D] font-bold uppercase tracking-widest text-xs">Análisis Administrativo</span>
                    </div>
                    <h1 class="text-4xl font-black text-[#4a2c10] tracking-tight">Reporte de Actividad</h1>
                </div>

                <div class="bg-white border border-[#e5d5c5] rounded-2xl px-4 py-2 flex items-center gap-4 shadow-sm group hover:border-[#BE570D] transition-colors">
                    <div class="flex flex-col sm:flex-row items-center gap-2">
                        <div class="flex flex-col">
                            <label class="text-[9px] font-black text-[#BE570D] uppercase ml-1">Desde</label>
                            <input type="date" v-model="inicio" :max="fin"
                                class="bg-transparent text-sm font-bold text-[#4a2c10] outline-none cursor-pointer" />
                        </div>
                        <span class="text-[#e5d5c5] hidden sm:block">|</span>
                        <div class="flex flex-col">
                            <label class="text-[9px] font-black text-[#BE570D] uppercase ml-1">Hasta</label>
                            <input type="date" v-model="fin" :min="inicio"
                                class="bg-transparent text-sm font-bold text-[#4a2c10] outline-none cursor-pointer" />
                        </div>
                    </div>
                </div>
            </header>

            <main class="space-y-12 pb-10">
                <div v-if="loading" class="flex flex-col items-center justify-center py-20 text-[#4a2c10]">
                    <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-[#BE570D] mb-4"></div>
                    <p class="font-bold opacity-60 italic">Generando reporte...</p>
                </div>

                <div v-else>
                    <div v-if="infoGeneral" class="space-y-12 animate-in fade-in slide-in-from-bottom-4 duration-700">
                        
                        <StatsGrid :stats="statsMapeadas" :proxima-cita="null" :loading="loading" />

                        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                            <div class="bg-white p-8 rounded-[2.5rem] border border-[#e5d5c5] shadow-sm flex flex-col items-center justify-center min-h-[420px] transition-all hover:shadow-md">
                                <h3 class="font-black text-[#4a2c10] text-lg mb-6 self-start uppercase text-[12px] opacity-60 tracking-widest">
                                    Distribución de Citas
                                </h3>
                                <div class="w-full max-w-[280px] flex items-center justify-center">
                                    <apexchart v-if="chartSeriesCitas.some(val => val > 0)" :key="infoGeneral.total_citas"
                                        type="donut" width="100%" :options="chartOptionsCitas" :series="chartSeriesCitas" />
                                    <div v-else class="flex flex-col items-center text-[#4a2c10]/20 py-10">
                                        <span class="text-4xl mb-2">📊</span>
                                        <p class="font-bold text-xs uppercase tracking-widest">Sin datos registrados</p>
                                    </div>
                                </div>
                            </div>

                            <div class="lg:col-span-2 grid grid-cols-1 sm:grid-cols-2 gap-6">
                                <div class="bg-white p-8 rounded-[2.5rem] border border-[#e5d5c5] shadow-sm flex flex-col justify-center relative overflow-hidden group">
                                    <p class="text-[#4a2c10]/50 text-xs font-bold uppercase tracking-wider mb-2">Citas Realizadas</p>
                                    <div class="flex items-center gap-3">
                                        <span class="text-5xl font-black text-[#2d5a27]">{{ infoGeneral.citas_realizadas }}</span>
                                        <span class="bg-[#e8f5e9] text-[#2d5a27] text-[10px] px-3 py-1 rounded-full font-black uppercase shadow-sm">Éxito</span>
                                    </div>
                                    <div class="absolute -right-2 -top-2 opacity-[0.03] text-7xl font-black group-hover:scale-110 transition-transform">✓</div>
                                </div>

                                <div class="bg-white p-8 rounded-[2.5rem] border border-[#e5d5c5] shadow-sm flex flex-col justify-center">
                                    <p class="text-[#4a2c10]/50 text-xs font-bold uppercase tracking-wider mb-2">En Proceso / Pendientes</p>
                                    <span class="text-5xl font-black text-[#4a2c10]">{{ infoGeneral.citas_proceso }}</span>
                                </div>

                                <div class="bg-white p-8 rounded-[2.5rem] border border-[#e5d5c5] shadow-sm flex flex-col justify-center">
                                    <p class="text-[#4a2c10]/50 text-xs font-bold uppercase tracking-wider mb-2">Canceladas</p>
                                    <span class="text-5xl font-black text-[#8b0000]">{{ infoGeneral.citas_canceladas }}</span>
                                </div>

                                <div class="bg-[#4a2c10] p-8 rounded-[2.5rem] shadow-xl shadow-[#4a2c10]/20 flex flex-col justify-center relative overflow-hidden">
                                    <div class="relative z-10">
                                        <p class="text-white/60 text-xs font-bold uppercase tracking-wider mb-2">Total Consultas Atendidas</p>
                                        <span class="text-5xl font-black text-white">{{ infoGeneral.total_consultas }}</span>
                                    </div>
                                    <div class="absolute -right-4 -bottom-6 text-white/5 text-9xl font-black select-none rotate-12">#</div>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white rounded-[2.5rem] border border-[#e5d5c5] shadow-sm flex flex-col overflow-hidden max-h-[500px]">
                            <div class="p-8 border-b border-[#f2e9e0] flex justify-between items-center bg-white z-10">
                                <div>
                                    <h3 class="font-black text-[#4a2c10] text-xl tracking-tight leading-none">Productividad Médica</h3>
                                    <p class="text-[10px] text-[#4a2c10]/50 font-bold uppercase tracking-widest mt-2">Seguimiento por especialista asignado</p>
                                </div>
                                <div class="bg-[#f2e9e0] text-[#4a2c10] text-[11px] font-black px-4 py-2 rounded-xl uppercase border border-[#e5d5c5]">
                                    {{ infoGeneral.trabajadores_activos }} Activos
                                </div>
                            </div>
                            <div class="overflow-y-auto custom-scroll flex-1 bg-white">
                                <table class="w-full text-left border-collapse">
                                    <thead class="sticky top-0 z-20 bg-[#faf7f2]">
                                        <tr>
                                            <th class="p-5 text-[10px] font-bold text-[#4a2c10]/40 uppercase tracking-widest border-b border-[#f2e9e0]">Especialista</th>
                                            <th class="p-5 text-[10px] font-bold text-[#4a2c10]/40 uppercase tracking-widest text-center border-b border-[#f2e9e0]">Asignadas</th>
                                            <th class="p-5 text-[10px] font-bold text-[#4a2c10]/40 uppercase tracking-widest text-right border-b border-[#f2e9e0]">Completadas</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-[#f2e9e0]">
                                        <tr v-for="t in trabajadores" :key="t.nombre_trabajador" class="hover:bg-[#faf7f2]/70 transition-colors group">
                                            <td class="p-5 font-bold text-[#4a2c10] flex items-center gap-4">
                                                <div class="w-10 h-10 rounded-2xl bg-[#f2e9e0] text-[#4a2c10] flex items-center justify-center font-black text-sm group-hover:bg-[#BE570D] group-hover:text-white transition-all transform group-hover:scale-105">
                                                    {{ t.nombre_trabajador.charAt(0) }}
                                                </div>
                                                <span class="group-hover:translate-x-1 transition-transform">{{ t.nombre_trabajador }}</span>
                                            </td>
                                            <td class="p-5 text-center text-[#4a2c10]/70 font-black">{{ t.cantidad_citas }}</td>
                                            <td class="p-5 text-right">
                                                <span class="bg-[#f2e9e0] px-4 py-1.5 rounded-xl font-black text-[#4a2c10] border border-transparent group-hover:border-[#BE570D]/20 transition-colors">
                                                    {{ t.completadas }}
                                                </span>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <section class="space-y-6">
                            <div class="flex items-center justify-between px-2">
                                <div>
                                    <h3 class="font-black text-[#4a2c10] text-2xl tracking-tight">Rendimiento Financiero</h3>
                                    <p class="text-[10px] text-[#BE570D] font-black uppercase tracking-[0.2em]">Desglose de ingresos por especialista</p>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 gap-4">
                                <div v-for="vet in finanzasPorVeterinario" :key="vet.nombre" 
                                     class="bg-white p-6 rounded-[2.5rem] border border-[#e5d5c5] shadow-sm hover:shadow-md transition-all group overflow-hidden relative">
                                    
                                    <div class="absolute -right-4 -bottom-4 opacity-[0.03] group-hover:rotate-12 transition-transform duration-500 text-[#4a2c10]">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="140" height="140" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M16 8h-6a2 2 0 1 0 0 4h4a2 2 0 1 1 0 4H8"/><path d="M12 18V6"/></svg>
                                    </div>

                                    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6 relative z-10">
                                        
                                        <div class="flex items-center gap-4 lg:w-1/4">
                                            <div class="w-14 h-14 rounded-2xl bg-[#4a2c10] text-white flex items-center justify-center font-black text-xl shadow-lg shadow-[#4a2c10]/20">
                                                {{ vet.nombre.charAt(0) }}
                                            </div>
                                            <div>
                                                <h4 class="font-black text-[#4a2c10] text-lg leading-tight">{{ vet.nombre }}</h4>
                                                <div class="flex items-center gap-2 mt-1">
                                                    <span class="text-[10px] bg-[#faf7f2] text-[#4a2c10]/60 px-2 py-0.5 rounded-md font-bold border border-[#e5d5c5]">
                                                        {{ vet.total_citas }} citas
                                                    </span>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="flex-1 grid grid-cols-2 md:grid-cols-3 gap-8">
                                            <div class="flex flex-col">
                                                <span class="text-[9px] font-black text-[#4a2c10]/40 uppercase tracking-widest mb-1">Venta Productos</span>
                                                <div class="flex items-baseline gap-1">
                                                    <span class="text-sm font-bold text-[#4a2c10]">$</span>
                                                    <span class="text-2xl font-black text-[#BE570D]">{{ vet.ganancia_productos.toFixed(2) }}</span>
                                                </div>
                                            </div>
                                            
                                            <div class="flex flex-col">
                                                <span class="text-[9px] font-black text-[#4a2c10]/40 uppercase tracking-widest mb-1">Honorarios Servicios</span>
                                                <div class="flex items-baseline gap-1">
                                                    <span class="text-sm font-bold text-[#4a2c10]">$</span>
                                                    <span class="text-2xl font-black text-[#2d5a27]">{{ vet.ganancia_servicios }}</span>
                                                </div>
                                            </div>

                                            <div class="flex flex-col justify-center lg:items-end col-span-2 md:col-span-1">
                                                <span class="text-[9px] font-black text-[#BE570D] uppercase tracking-[0.2em] mb-1">Generación Total</span>
                                                <div class="flex items-baseline gap-1">
                                                    <span class="text-lg font-bold text-[#4a2c10]">$</span>
                                                    <span class="text-4xl font-black text-[#4a2c10] tracking-tighter">{{ vet.total }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div v-if="finanzasPorVeterinario.length == 0" class="flex flex-col items-center justify-center py-10 px-4 gap-3 rounded-2xl border border-dashed border-stone-300 bg-stone-50">
                                    <svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <rect x="4" y="8" width="32" height="24" rx="4" stroke="#a8a29e" stroke-width="1.5"/>
                                        <path d="M13 20h14M13 25h8" stroke="#a8a29e" stroke-width="1.5" stroke-linecap="round"/>
                                            <circle cx="30" cy="10" r="6" fill="white" stroke="#a8a29e" stroke-width="1.5"/>
                                        <path d="M30 8v4M28 10h4" stroke="#a8a29e" stroke-width="1.5" stroke-linecap="round"/>
                                    </svg>
                                    <p class="text-sm font-semibold text-stone-700 text-center m-0">Sin citas completadas aún</p>
                                    <p class="text-xs text-stone-400 text-center max-w-xs m-0">Cuando un especialista finalice una consulta, aquí aparecerá el desglose de ingresos.</p>
                                </div>
                            </div>
                        </section>

                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                            <div class="bg-white p-8 rounded-[2.5rem] border border-[#e5d5c5] shadow-sm">
                                <h4 class="font-black text-[#4a2c10] text-xs uppercase tracking-widest mb-6 opacity-40">Ticket Promedio por Tipo</h4>
                                <div class="space-y-4">
                                    <div v-for="promedio in ingresosPromedios" :key="promedio.tipo" 
                                         class="flex items-center justify-between p-4 bg-[#faf7f2] rounded-2xl border border-[#f2e9e0]">
                                        <span class="font-black text-[#4a2c10]">{{ promedio.tipo }}</span>
                                        <div class="flex gap-4 text-sm font-bold">
                                            <span>Total citas: {{promedio.total_citas}}</span>
                                            <span class="text-[#2d5a27]">S: ${{ promedio.promedio_servicios.toFixed(2) }}</span>
                                            <span class="text-[#BE570D]">P: ${{ promedio.promedio_producto.toFixed(2) }}</span>
                                        </div>
                                    </div>
                                    <div v-if="ingresosPromedios.length == 0" class="flex flex-col items-center justify-center py-10 gap-3 rounded-[2rem] border border-dashed border-[#e5d5c5] bg-[#faf7f2]">
                                        <div class="w-12 h-12 rounded-2xl bg-[#f2e9e0] flex items-center justify-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#4a2c10" stroke-width="2" stroke-opacity="0.3">
                                                <path d="M2 20h20M6 20V10M12 20V4M18 20v-6"/>
                                            </svg>
                                        </div>
                                    <p class="font-black text-[#4a2c10] text-sm text-center leading-none">Sin datos de ticket promedio</p>
                                    <p class="text-[11px] text-[#4a2c10]/40 font-bold uppercase tracking-widest text-center">No hay citas completadas aún</p>
                                    </div>
                                </div>
                            </div>

                            <div class="bg-white p-8 rounded-[2.5rem] border border-[#e5d5c5] shadow-sm">
                                <h4 class="font-black text-[#4a2c10] text-xs uppercase tracking-widest mb-6 opacity-40">Resumen de Margen por Cita</h4>
                                <div class="space-y-4">
                                    <div v-for="finanzas in finanzasTipoCita" :key="finanzas.tipo" 
                                         class="flex items-center justify-between p-4 bg-[#faf7f2] rounded-2xl border border-[#f2e9e0] font-bold"> 
                                        <span class="font-black text-[#4a2c10]">{{ finanzas.tipo }}</span>
                                       <span>Total citas: {{finanzas.total_citas}}</span>
                                        <span class="text-[#2d5a27]">S: ${{ finanzas.sutotal.toFixed(2) }}</span>
                                        <span class="text-[#BE570D]">P: ${{ finanzas.diferencia.toFixed(2) }}</span>
                                        <span class="font-black text-lg text-[#4a2c10]">${{ finanzas.total.toFixed(2) }}</span>
                                    </div>
                                    <div v-if="finanzasTipoCita.length == 0"  class="flex flex-col items-center justify-center py-10 gap-3 rounded-[2rem] border border-dashed border-[#e5d5c5] bg-[#faf7f2]">
                                        <div class="w-12 h-12 rounded-2xl bg-[#f2e9e0] flex items-center justify-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#4a2c10" stroke-width="2" stroke-opacity="0.3">
                                                <circle cx="12" cy="12" r="10"/>
                                                <path d="M16 8h-6a2 2 0 1 0 0 4h4a2 2 0 1 1 0 4H8"/><path d="M12 18V6"/>
                                            </svg>
                                        </div>
                                        <p class="font-black text-[#4a2c10] text-sm text-center leading-none">Sin márgenes registrados</p>
                                        <p class="text-[11px] text-[#4a2c10]/40 font-bold uppercase tracking-widest text-center">No hay citas completadas aún</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </main>
        </div>
    </div>
</template>

<style scoped>
/* Scrollbar personalizada */
.custom-scroll::-webkit-scrollbar {
    width: 6px;
    height: 6px;
}
.custom-scroll::-webkit-scrollbar-track {
    background: transparent;
}
.custom-scroll::-webkit-scrollbar-thumb {
    background: #e5d5c5;
    border-radius: 10px;
}
.custom-scroll::-webkit-scrollbar-thumb:hover {
    background: #BE570D;
}
.custom-scroll {
    scrollbar-width: thin;
    scrollbar-color: #e5d5c5 transparent;
}
.animate-in {
    animation: fadeIn 0.6s ease-out;
}
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>