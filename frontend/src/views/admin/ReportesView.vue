<script setup lang="ts">
import apexchart from 'vue3-apexcharts';
import type { ApexOptions } from 'apexcharts';
import { useReportes } from '@/composables/useReportes';
import { onMounted, computed,watch,ref } from 'vue';
import StatsGrid from '@/components/StatsGrid.vue';

const {
    inicio,
    fin,
    infoGeneral,
    trabajadores,
    ingresosPromedios,
    finanzasTipoCita,
    finanzasPorVeterinario ,
    loading,
    obtenerReporteGeneral,obtenerReporteGeneral2
} = useReportes();


const chartOptionsCitas = computed((): ApexOptions => ({
    labels: ['Agendadas', 'Realizadas', 'Canceladas', 'En Proceso'],
    colors: ['#d4a373', '#2d5a27', '#8b0000', '#4a2c10'],
    chart: {
        type: 'donut',
        fontFamily: 'inherit',
        sparkline: {
            enabled: false
        },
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
</script>

<template>
    <div class="h-screen bg-[#faf7f2] overflow-y-auto custom-scroll">
        <div class="p-6 lg:p-10 max-w-7xl mx-auto">

            <header class="mb-10 flex flex-col md:flex-row md:items-end justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2 mb-1">
                        <span class="w-8 h-[2px] bg-[#BE570D]"></span>
                        <span class="text-[#BE570D] font-bold uppercase tracking-widest text-xs">Análisis
                            Administrativo</span>
                    </div>
                    <h1 class="text-4xl font-black text-[#4a2c10] tracking-tight">Reporte de Actividad</h1>
                </div>

                <div
                    class="bg-white border border-[#e5d5c5] rounded-2xl px-4 py-2 flex items-center gap-4 shadow-sm group hover:border-[#BE570D] transition-colors">
                    <div class="flex flex-col sm:flex-row items-center gap-2">
                        <div class="flex flex-col">
                            <label class="text-[9px] font-black text-[#BE570D] uppercase ml-1">Desde</label>
                            <input type="date" v-model="inicio"
                                class="bg-transparent text-sm font-bold text-[#4a2c10] outline-none cursor-pointer" />
                        </div>
                        <span class="text-[#e5d5c5] hidden sm:block">|</span>
                        <div class="flex flex-col">
                            <label class="text-[9px] font-black text-[#BE570D] uppercase ml-1">Hasta</label>
                            <input type="date" v-model="fin"
                                class="bg-transparent text-sm font-bold text-[#4a2c10] outline-none cursor-pointer" />
                        </div>
                    </div>
                    
                </div>
            </header>

            <main class="space-y-8 pb-10">
                <div v-if="loading" class="flex flex-col items-center justify-center py-20 text-[#4a2c10]">
                    <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-[#BE570D] mb-4"></div>
                    <p class="font-bold opacity-60 italic">Generando reporte...</p>
                </div>
                <div v-else>
                 <div v-if="infoGeneral" class="space-y-8 animate-in fade-in slide-in-from-bottom-4 duration-700">

                    <StatsGrid :stats="statsMapeadas" :proxima-cita="null" :loading="loading"/>

                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                        <div
                            class="bg-white p-8 rounded-[2.5rem] border border-[#e5d5c5] shadow-sm flex flex-col items-center justify-center min-h-[420px] transition-all hover:shadow-md">
                            <h3
                                class="font-black text-[#4a2c10] text-lg mb-6 self-start uppercase text-[12px] opacity-60 tracking-widest">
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

                            <div
                                class="bg-white p-8 rounded-[2.5rem] border border-[#e5d5c5] shadow-sm flex flex-col justify-center relative overflow-hidden group">
                                <p class="text-[#4a2c10]/50 text-xs font-bold uppercase tracking-wider mb-2">Citas
                                    Realizadas</p>
                                <div class="flex items-center gap-3">
                                    <span class="text-5xl font-black text-[#2d5a27]">{{ infoGeneral.citas_realizadas
                                    }}</span>
                                    <span
                                        class="bg-[#e8f5e9] text-[#2d5a27] text-[10px] px-3 py-1 rounded-full font-black uppercase shadow-sm">Éxito</span>
                                </div>
                                <div
                                    class="absolute -right-2 -top-2 opacity-[0.03] text-7xl font-black group-hover:scale-110 transition-transform">
                                    ✓</div>
                            </div>

                            <div
                                class="bg-white p-8 rounded-[2.5rem] border border-[#e5d5c5] shadow-sm flex flex-col justify-center">
                                <p class="text-[#4a2c10]/50 text-xs font-bold uppercase tracking-wider mb-2">En Proceso
                                    / Pendientes</p>
                                <span class="text-5xl font-black text-[#4a2c10]">{{ infoGeneral.citas_proceso }}</span>
                            </div>

                            <div
                                class="bg-white p-8 rounded-[2.5rem] border border-[#e5d5c5] shadow-sm flex flex-col justify-center">
                                <p class="text-[#4a2c10]/50 text-xs font-bold uppercase tracking-wider mb-2">Canceladas
                                </p>
                                <span class="text-5xl font-black text-[#8b0000]">{{ infoGeneral.citas_canceladas
                                }}</span>
                            </div>

                            <div
                                class="bg-[#4a2c10] p-8 rounded-[2.5rem] shadow-xl shadow-[#4a2c10]/20 flex flex-col justify-center relative overflow-hidden">
                                <div class="relative z-10">
                                    <p class="text-white/60 text-xs font-bold uppercase tracking-wider mb-2">Total
                                        Consultas Atendidas</p>
                                    <span class="text-5xl font-black text-white">{{ infoGeneral.total_consultas
                                    }}</span>
                                </div>
                                <div
                                    class="absolute -right-4 -bottom-6 text-white/5 text-9xl font-black select-none rotate-12">
                                    #</div>
                            </div>

                        </div>
                    </div>

                    <div
                        class="bg-white rounded-[2.5rem] border border-[#e5d5c5] shadow-sm flex flex-col overflow-hidden max-h-[500px]">
                        <div class="p-8 border-b border-[#f2e9e0] flex justify-between items-center bg-white z-10">
                            <div>
                                <h3 class="font-black text-[#4a2c10] text-xl tracking-tight leading-none">Productividad
                                    Médica</h3>
                                <p class="text-[10px] text-[#4a2c10]/50 font-bold uppercase tracking-widest mt-2">
                                    Seguimiento por especialista asignado</p>
                            </div>
                            <div
                                class="bg-[#f2e9e0] text-[#4a2c10] text-[11px] font-black px-4 py-2 rounded-xl uppercase border border-[#e5d5c5]">
                                {{ infoGeneral.trabajadores_activos }} Activos
                            </div>
                        </div>

                        <div class="overflow-y-auto custom-scroll flex-1 bg-white">
                            <table class="w-full text-left border-collapse">
                                <thead class="sticky top-0 z-20">
                                    <tr class="bg-[#faf7f2]">
                                        <th
                                            class="p-5 text-[10px] font-bold text-[#4a2c10]/40 uppercase tracking-widest bg-[#faf7f2] border-b border-[#f2e9e0]">
                                            Especialista</th>
                                        <th
                                            class="p-5 text-[10px] font-bold text-[#4a2c10]/40 uppercase tracking-widest text-center bg-[#faf7f2] border-b border-[#f2e9e0]">
                                            Asignadas</th>
                                        <th
                                            class="p-5 text-[10px] font-bold text-[#4a2c10]/40 uppercase tracking-widest text-right bg-[#faf7f2] border-b border-[#f2e9e0]">
                                            Completadas</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-[#f2e9e0]">
                                    <tr v-for="t in trabajadores" :key="t.nombre_trabajador"
                                        class="hover:bg-[#faf7f2]/70 transition-colors group">
                                        <td class="p-5 font-bold text-[#4a2c10] flex items-center gap-4">
                                            <div
                                                class="w-10 h-10 rounded-2xl bg-[#f2e9e0] text-[#4a2c10] flex items-center justify-center font-black text-sm group-hover:bg-[#BE570D] group-hover:text-white transition-all transform group-hover:scale-105">
                                                {{ t.nombre_trabajador.charAt(0) }}
                                            </div>
                                            <span class="group-hover:translate-x-1 transition-transform">{{
                                                t.nombre_trabajador }}</span>
                                        </td>
                                        <td class="p-5 text-center text-[#4a2c10]/70 font-black">{{ t.cantidad_citas }}
                                        </td>
                                        <td class="p-5 text-right">
                                            <span
                                                class="bg-[#f2e9e0] px-4 py-1.5 rounded-xl font-black text-[#4a2c10] inline-block min-w-[55px] text-center border border-transparent group-hover:border-[#BE570D]/20 transition-colors">
                                                {{ t.completadas }}
                                            </span>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
                <div class="table-2">
                    <div class="table">
                        <div class="grid-header">
                                <p>Tipo</p>
                                <p> servicios</p>
                                <p> productos</p>
                                <p>Total Citas</p>
                        </div>
                        <div v-for="promedio in ingresosPromedios" class="grid-header">
                            <p>{{promedio.tipo}}</p>
                            <p style="overflow-x:auto;">{{promedio.promedio_servicios}}</p>
                            <p>{{promedio.promedio_producto}}</p>
                            <p>{{promedio.total_citas}}</p>
                        </div>
                    </div>
                    <div class="table">
                        <div class="grid-header-table-2">
                                <p>Tipo</p>
                                <p>servicios</p>
                                <p>productos</p>
                                <p>Total</p>
                                <p>Total Citas</p>
                        </div>
                        <div v-for="finanzas in finanzasTipoCita" class="grid-header-table-2">
                            <p>{{finanzas.tipo}}</p>
                            <p>{{finanzas.sutotal}}</p>
                            <p>{{finanzas.diferencia}}</p>
                            <p>{{finanzas.total}}</p>
                            <p>{{finanzas.total_citas}}</p>
                        </div>
                    </div>
                </div>
                <!--aqui poner coso-->
                <div class="bg-white rounded-[2.5rem] border border-[#e5d5c5] shadow-sm flex flex-col overflow-hidden max-h-[400px]">
                    
                        <div class="p-8 border-b border-[#f2e9e0] flex justify-between items-center bg-white z-10">
                            <div>
                                <h3 class="font-black text-[#4a2c10] text-xl tracking-tight leading-none">Finanzas</h3>
                                <p class="text-[10px] text-[#4a2c10]/50 font-bold uppercase tracking-widest mt-2">
                                    Seguimiento de finanzas</p>
                            </div>
                            <div
                                class="bg-[#f2e9e0] text-[#4a2c10] text-[11px] font-black px-4 py-2 rounded-xl uppercase border border-[#e5d5c5]">
                                {{ infoGeneral?.trabajadores_activos }} Activos
                            </div>
                        </div>
                    
                        <div class="overflow-y-auto custom-scroll flex-1 bg-white">
                            <table class="w-full text-left border-collapse">
                                <thead class="sticky top-0 z-20">
                                    <tr class="bg-[#faf7f2]">
                                        <th
                                            class="p-5 text-[10px] font-bold text-[#4a2c10]/40 uppercase tracking-widest bg-[#faf7f2] border-b border-[#f2e9e0]">
                                            Trabajador</th>
                                        <th
                                            class="p-5 text-[10px] font-bold text-[#4a2c10]/40 uppercase tracking-widest text-center bg-[#faf7f2] border-b border-[#f2e9e0]">
                                            Total de citas</th>
                                        <th
                                            class="p-5 text-[10px] font-bold text-[#4a2c10]/40 uppercase tracking-widest text-right bg-[#faf7f2] border-b border-[#f2e9e0]">
                                            Ganancias en productos</th>
                                        <th
                                            class="p-5 text-[10px] font-bold text-[#4a2c10]/40 uppercase tracking-widest text-right bg-[#faf7f2] border-b border-[#f2e9e0]">
                                            Ganancias en servicios</th>
                                        <th
                                            class="p-5 text-[10px] font-bold text-[#4a2c10]/40 uppercase tracking-widest text-right bg-[#faf7f2] border-b border-[#f2e9e0]">
                                            Total</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-[#f2e9e0]">
                                    <tr v-for="vet in finanzasPorVeterinario"
                                        class="hover:bg-[#faf7f2]/70 transition-colors group">
                                        <td class="p-5 font-bold text-[#4a2c10] flex items-center gap-4">
                                            <div
                                                class=" h-10 text-[#4a2c10] flex items-center justify-center font-black text-sm  transition-all transform group-hover:scale-105">
                                                {{ vet.nombre }}
                                            </div>
                                        </td>
                                        <td class="p-5 text-center text-[#4a2c10]/70 font-black">{{ vet.total_citas }}
                                        </td>
                                        <td class="p-5 text-right">
                                            <span
                                                class="bg-[#f2e9e0] px-4 py-1.5 rounded-xl font-black text-[#4a2c10] inline-block min-w-[55px] text-center border border-transparent group-hover:border-[#BE570D]/20 transition-colors">
                                                {{ vet.ganancia_productos }}
                                            </span>
                                        </td>
                                        <td class="p-5 text-right">
                                            <span
                                                class="bg-[#f2e9e0] px-4 py-1.5 rounded-xl font-black text-[#4a2c10] inline-block min-w-[55px] text-center border border-transparent group-hover:border-[#BE570D]/20 transition-colors">
                                                {{ vet.ganancia_servicios }}
                                            </span>
                                        </td>
                                        <td class="p-5 text-right">
                                            <span
                                                class="bg-[#f2e9e0] px-4 py-1.5 rounded-xl font-black text-[#4a2c10] inline-block min-w-[55px] text-center border border-transparent group-hover:border-[#BE570D]/20 transition-colors">
                                                {{ vet.total }}
                                            </span>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>-
                        </div>
                </div>
                </div>
                
            </main>
        </div>
    </div>
</template>

<style scoped>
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

.grid-header{
    display:grid;
    gap:5px;
    grid-template-columns:25% 25% 25% 25%;
}
.grid-header-table-2{
    display:grid;
    gap:5px;
    grid-template-columns:20% 20% 20% 20% 20%;

}
.table{
    width:100%;
}
.table-2{
    display:grid;
    grid-template-columns: 50% 50%;
    gap: 10px;
}
</style>