<script setup lang ="ts">

import {useUserStore} from '@/stores/user.ts';
import CalendarComponent from '@/components/CalendarComponent.vue';
import {onMounted,onUnmounted,ref} from 'vue';
const useUSer = useUserStore();
const rol = useUSer.getUser.rol;
const modal = ref<HTMLElement|null>(null);
const props = defineProps<{
    cita:any,
}>()
const emit = defineEmits<{
    (e:'cerrar'):void
}>()
const handdler =(event:MouseEvent)=>{
    if(modal.value && !modal.value.contains(event.target as Node)){
        emit('cerrar');
    }
}
onMounted(()=>{
    document.addEventListener('click',handdler);
});
onUnmounted(()=>document.addEventListener('click',handdler));

if(props.cita.consulta){
    props.cita.consulta.consulta_servicios.forEach((element:any) => {
    element['visible'] = false
    });
}


</script>

<template>
    <div class="modal-fondo fixed flex justify-center items-center inset-0 bg-black/40 backdrop-blur-sm transition-all duration-300" style="z-index: 9999999">
        <div class="rounded-[20px] p-5 bg-[#e2d2c4] shadow-[0_10px_30px_rgba(0,0,0,0.15)] flex flex-col h-[90vh] w-[95vw] max-w-[1300px]">
            
            <h2 class="text-2xl font-extrabold text-[#523013] mb-1 shrink-0">Cita: {{cita?.mascota?.nombre}}</h2>
            
            <div class="flex flex-1 items-stretch mt-1 pt-2 border-t-2 border-[#a07a58] min-h-0">
                
                
                <div class="big-data-left w-1/3 py-1 pr-4 border-r-2 border-[#a07a58] overflow-y-auto overflow-x-hidden">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="left-wrap">
                            <div v-if="rol!='cliente'">
                                <label class="block text-[#523013] mb-0.5 font-bold text-sm opacity-80">Cliente</label>
                                <div class="w-full py-2 px-3 rounded-md bg-[#fcf7f2] font-extrabold text-[#523013] border-b-2 border-b-[#812c8f] cursor-not-allowed">
                                    {{cita?.mascota?.cliente?.user?.nombre}}
                                </div>
                            </div>

                            <div>
                                <label class="block text-[#523013] mb-0.5 font-bold text-sm opacity-80">Tipo de cita</label>
                                <div class="w-full py-2 px-3 rounded-md bg-[#fcf7f2] font-extrabold text-[#523013] border-b-2 border-b-[#812c8f] cursor-not-allowed">
                                    {{cita?.tipo}}
                                </div>
                            </div>

                            <div>
                                <label class="block text-[#523013] mb-0.5 font-bold text-sm opacity-80">Mascota</label>
                                <div class="w-full py-2 px-3 rounded-md bg-[#fcf7f2] font-extrabold text-[#523013] border-b-2 border-b-[#812c8f] cursor-not-allowed">
                                    {{cita?.mascota?.nombre}}
                                </div>
                            </div>

                            <div v-if="rol!='cliente'">
                                <div>
                                    <label class="block text-[#523013] mb-0.5 font-bold text-sm opacity-80">Animal</label>
                                    <div class="w-full py-2 px-3 rounded-md bg-[#fcf7f2] font-extrabold text-[#523013] border-b-2 border-b-[#812c8f] cursor-not-allowed">
                                        {{cita?.mascota?.raza?.animal?.nombre}}
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-[#523013] mb-0.5 font-bold text-sm opacity-80">Raza</label>
                                    <div class="w-full py-2 px-3 rounded-md bg-[#fcf7f2] font-extrabold text-[#523013] border-b-2 border-b-[#812c8f] cursor-not-allowed">
                                        {{cita?.mascota?.raza?.nombre}}
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-[#523013] mb-0.5 font-bold text-sm opacity-80">Sexo</label>
                                    <div class="w-full py-2 px-3 rounded-md bg-[#fcf7f2] font-extrabold text-[#523013] border-b-2 border-b-[#812c8f] cursor-not-allowed">
                                        {{cita?.mascota?.sexo}}
                                    </div>
                                </div>
                            </div>
                            <div v-if="rol=='cliente'">
                                <div>
                                    <label class="block text-[#523013] mb-0.5 font-bold text-sm opacity-80">Trabajador</label>
                                    <div class="w-full py-2 px-3 rounded-md bg-[#fcf7f2] font-extrabold text-[#523013] border-b-2 border-b-[#812c8f] cursor-not-allowed">
                                        {{cita?.horario_trabajador?.trabajador?.user?.nombre}}
                                    </div>
                                </div>
                        
                                <div>
                                    <label class="block text-[#523013] mb-0.5 font-bold text-sm opacity-80">Hora</label>
                                    <div class="w-full py-2 px-3 rounded-md bg-[#fcf7f2] font-extrabold text-[#523013] border-b-2 border-b-[#812c8f] cursor-not-allowed">
                                        {{cita?.horario_trabajador?.horario?.inicio_hora}}
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="right-wrap">
                            <div v-if="rol=='administrador'">
                                <label class="block text-[#523013] mb-0.5 font-bold text-sm opacity-80">Trabajador</label>
                                <div class="w-full py-2 px-3 rounded-md bg-[#fcf7f2] font-extrabold text-[#523013] border-b-2 border-b-[#812c8f] cursor-not-allowed">
                                    {{cita?.horario_trabajador?.trabajador?.user?.nombre}}
                                </div>
                            </div>
                        
                            <div v-if="rol!='cliente'">
                                <label class="block text-[#523013] mb-0.5 font-bold text-sm opacity-80">Hora</label>
                                <div class="w-full py-2 px-3 rounded-md bg-[#fcf7f2] font-extrabold text-[#523013] border-b-2 border-b-[#812c8f] cursor-not-allowed">
                                    {{cita?.horario_trabajador?.horario?.inicio_hora}}
                                </div>
                            </div>

                            <label class="block text-[#523013] mb-0.5 font-bold text-sm opacity-80">Calendario</label>
                            <CalendarComponent v-if="cita?.fecha" :modelValue="cita.fecha.split('T')[0]" :shouldJustView="true"/>
                        </div>
                    </div>
                    <div>
                        <label class="block text-[#523013] mb-0.5 mt-2 font-bold text-sm opacity-80">Descripción</label>
                        <div class="w-full py-2 px-3 rounded-md bg-[#fcf7f2] font-extrabold text-[#523013] border-b-2 border-b-[#812c8f] cursor-not-allowed whitespace-pre-wrap break-words">
                            {{cita?.descripcion ?? 'Sin descripción'}}
                        </div>
                    </div>
                </div>

                
                <div class="big-data-middle w-1/3 py-1 px-4 border-r-2 border-[#a07a58] overflow-y-auto overflow-x-hidden">
                    <template v-if="cita?.consulta">
                        <div v-if="cita?.consulta?.pre_diagnostico && cita?.estado != 'realizada'">
                            <label class="block text-[#523013] mb-0.5 font-bold text-sm opacity-80">Prediagnostico</label>
                            <div class="w-full py-2 px-3 rounded-md bg-[#fcf7f2] font-extrabold text-[#523013] border-b-2 border-b-[#812c8f] cursor-not-allowed whitespace-pre-wrap break-words">
                                {{cita.consulta.pre_diagnostico ?? 'Sin prediagnóstico'}}
                            </div>
                        </div>
                        <div v-if="cita?.estado == 'realizada'">
                            <label class="block text-[#523013] mb-0.5 font-bold text-sm opacity-80">Diagnostico</label>
                            <div class="w-full py-2 px-3 rounded-md bg-[#fcf7f2] font-extrabold text-[#523013] border-b-2 border-b-[#812c8f] cursor-not-allowed whitespace-pre-wrap break-words">
                                {{cita.consulta.pre_diagnostico ?? 'Sin prediagnóstico'}}
                            </div>
                        </div>
                        <div class="mt-2">
                            <label class="block text-[#523013] mb-0.5 font-bold text-sm opacity-80">Descripcion de la consulta</label>
                            <div class="w-full py-2 px-3 rounded-md bg-[#fcf7f2] font-extrabold text-[#523013] border-b-2 border-b-[#812c8f] cursor-not-allowed whitespace-pre-wrap break-words">
                                {{cita.consulta.descripcion_consulta ?? 'Sin descripción'}}
                            </div>
                        </div>
                        <div class="mt-2">
                            <label class="block text-[#523013] mb-0.5 font-bold text-sm opacity-80">Indicaciones</label>
                            <div class="w-full py-2 px-3 rounded-md bg-[#fcf7f2] font-extrabold text-[#523013] border-b-2 border-b-[#812c8f] cursor-not-allowed whitespace-pre-wrap break-words">
                                {{cita.consulta.indicaciones ?? 'Sin indicaciones'}}
                            </div>
                        </div>
                    </template>
                    <div v-else class="h-full flex items-center justify-center opacity-50 text-[#523013] font-bold">
                        No hay consulta registrada
                    </div>
                </div>

                <div class="big-data-right w-1/3 py-1 pl-4 overflow-y-auto overflow-x-hidden">
                    <template v-if="cita?.consulta?.consulta_servicios?.length">
                        <label class="block text-[#523013] mb-0.5 font-bold text-sm opacity-80">Servicios y Productos</label>
                        <div v-for="servicio in cita.consulta.consulta_servicios" :key="servicio.id" 
                        class="service-wrapper bg-[#fcf7f2] rounded-[20px] px-5 py-2 mb-2">
                            <div class="subheader-servicios-name flex items-baseline justify-between">
                                <div class="subheader-servicios-buttons">
                                    <p class="header-text-service font-extrabold text-[#b51f1f]">{{servicio?.servicio?.nombre}}</p>
                                </div>
                                <div>
                                    <p class="btn-ocultar font-bold text-sm text-[#812c8f] cursor-pointer hover:scale-95" 
                                    @click="servicio.visible = !servicio.visible">
                                        {{servicio.visible ? 'Ocultar' : 'Mostrar'}}
                                    </p>
                                </div>
                            </div>

                            <div v-if="servicio.visible">
                                <p class="text-[#523013] text-base font-bold mt-1">Detalles del servicio</p> 
                                <p class="text-sm font-medium">{{servicio?.detalles_servicio}}</p>
                                
                                <template v-if="servicio?.consulta_servicio_productos?.length">
                                    <div class="grid-productos grid grid-cols-4 gap-2 w-full px-none items-center font-medium text-xs mt-3 text-[#523013] text-center">
                                        <p>Producto</p>
                                        <p>Tipo venta</p>
                                        <p>Cant.</p>
                                        <p>Subtot.</p>
                                    </div>

                                    <div class="mt-1 border-t border-[#a07a58]">
                                        <div v-for="producto in servicio.consulta_servicio_productos" :key="producto.id" 
                                        class="grid-productos-content grid grid-cols-4 gap-2 w-full px-none items-center font-normal text-xs mt-1 text-[#523013] text-center">
                                            <p class="font-bold">{{producto?.producto?.nombre}}</p>
                                            <p>{{producto?.tipo_venta}}</p>
                                            <p>{{producto?.cantidad_usada}}</p>
                                            <p class="font-bold">${{producto?.subtotal}}</p>
                                        </div>
                                    </div>
                                </template>

                                <div class="cita-final-wrapper grid grid-cols-3 gap-2 w-full px-none items-center font-normal text-xs pt-1 mt-1 text-[#523013] text-center border-t border-[#a07a58]">
                                    <div class="flex flex-col"> 
                                        <p class="font-bold text-[#812c8f]">Servicio</p>
                                        <p class="font-bold text-[#812c8f]">${{servicio?.precio_servicio}}</p>
                                    </div>
                                    <div class="flex flex-col">
                                        <p class="font-bold text-[#812c8f]">Productos</p>
                                        <p class="font-bold text-[#812c8f]">${{servicio?.precio_producto}}</p>
                                    </div>
                                    <div class="flex flex-col">
                                        <p class="font-bold text-[#b51f1f]">Total</p>
                                        <p class="font-bold text-[#b51f1f]">${{servicio?.total}}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </template>
                    <div v-else class="h-full flex items-center justify-center opacity-50 text-[#523013] font-bold text-center px-4">
                        Aún no hay servicios ni productos facturados
                    </div>
                </div>
            </div>

            <!-- Totales (Solo visibles si hay consulta) -->
            <div v-if="cita?.consulta" class="cita-final-total flex items-center justify-between mt-2 pt-2 border-t-2 border-[#a07a58] gap-2 shrink-0">
                <div class="price-note flex-1 text-center bg-[#fcf7f2] py-2 rounded-lg">
                    <p class="text-[#812c8f] font-bold text-sm">Total Servicios:</p>
                    <p class="text-[#812c8f] font-extrabold">${{cita?.consulta?.total_servicios}}</p>
                </div>
                <div class="price-note flex-1 text-center bg-[#fcf7f2] py-2 rounded-lg">
                    <p class="text-[#812c8f] font-bold text-sm">Total Producto:</p>
                    <p class="text-[#812c8f] font-extrabold">${{cita?.consulta?.total_producto}}</p>
                </div>
                <div class="price-note flex-1 text-center bg-[#fcf7f2] py-2 rounded-lg"> 
                    <p class="text-[#b51f1f] font-bold text-sm">Total a Pagar:</p>
                    <p class="text-[#b51f1f] font-extrabold text-lg">${{cita?.consulta?.total}}</p>
                </div>
            </div>

            <div class="flex justify-center pt-2 mt-2 border-t-2 border-[#a07a58] shrink-0">
                <button type="button"
                class="w-full py-3 font-extrabold rounded-md cursor-pointer transition-all duration-200 bg-[#fcf7f2] text-[#b51f1f] hover:scale-102 hover:shadow-lg hover:text-[#fcf7f2] hover:bg-[#b51f1f]"
                @click="emit('cerrar')">
                Cerrar
                </button>
            </div>
        </div>
    </div>
    <!--
    <div class="modal-fondo fixed flex justify-center items-center inset-0 bg-black/40 backdrop-blur-sm transition-all duration-300" style="z-index: 9999999">
        <div class="overflow-y-auto rounded-[20px] p-5 bg-[#e2d2c4] shadow-[0_10px_30px_rgba(0,0,0,0.15)] flex flex-col max-h-[90vh]">
            <div class="" ref="modal">
                <h2 class="text-2xl font-extrabold text-[#523013] mb-1">Cita: {{cita.mascota.nombre}}</h2>
                <div class="flex flex-1 items-center justify-between border-t-2 border-[#a07a58]">
                <div>
                    <div class="form grid grid-cols-2 gap-4">
                        <div class="left-wrap">
                            <div v-if="rol!='cliente'">
                                <label class="block text-[#523013] mb-0.5 font-bold text-sm opacity-80">
                                    Cliente</label>
                                <div class="w-full py-2 px-3 rounded-md bg-[#fcf7f2] font-extrabold text-[#523013] border-b-2 border-b-[#812c8f] cursor-not-allowed">
                                    {{cita.mascota.cliente.user.nombre}}</div>
                            </div>

                            <div>
                                <label class="block text-[#523013] mb-0.5 font-bold text-sm opacity-80">
                                    Tipo de cita</label>
                                <div class="w-full py-2 px-3 rounded-md bg-[#fcf7f2] font-extrabold text-[#523013] border-b-2 border-b-[#812c8f] cursor-not-allowed">
                                    {{cita.tipo}}</div>
                            </div>
                            este si esuvo bien dificil de diseñar alv
                            <div>
                                <label class="block text-[#523013] mb-0.5 font-bold text-sm opacity-80">
                                    Mascota</label>
                                <div class="w-full py-2 px-3 rounded-md bg-[#fcf7f2] font-extrabold text-[#523013] border-b-2 border-b-[#812c8f] cursor-not-allowed">
                                    {{cita.mascota.nombre}}</div>
                            </div>

                            <div v-if="rol!='cliente'">
                                <div>
                                    <label class="block text-[#523013] mb-0.5 font-bold text-sm opacity-80">
                                        Animal</label>
                                    <div class="w-full py-2 px-3 rounded-md bg-[#fcf7f2] font-extrabold text-[#523013] border-b-2 border-b-[#812c8f] cursor-not-allowed">
                                        {{cita.mascota.raza.animal.nombre}}</div>
                                </div>

                                <div>
                                    <label class="block text-[#523013] mb-0.5 font-bold text-sm opacity-80">
                                        Raza</label>
                                    <div class="w-full py-2 px-3 rounded-md bg-[#fcf7f2] font-extrabold text-[#523013] border-b-2 border-b-[#812c8f] cursor-not-allowed">
                                        {{cita.mascota.raza.nombre}}</div>
                                </div>

                                <div>
                                    <label class="block text-[#523013] mb-0.5 font-bold text-sm opacity-80">
                                        Sexo
                                    </label>
                                    <div class="w-full py-2 px-3 rounded-md bg-[#fcf7f2] font-extrabold text-[#523013] border-b-2 border-b-[#812c8f] cursor-not-allowed">
                                        {{cita.mascota.sexo}}
                                    </div>
                                </div>
                            </div>
                            <div v-if="rol=='cliente'">
                                <div>
                                    <label class="block text-[#523013] mb-0.5 font-bold text-sm opacity-80">
                                        Trabajador
                                    </label>
                                    <div class="w-full py-2 px-3 rounded-md bg-[#fcf7f2] font-extrabold text-[#523013] border-b-2 border-b-[#812c8f] cursor-not-allowed">
                                        {{cita.horario_trabajador.trabajador.user.nombre}}
                                    </div>
                                </div>
                        
                                <div>
                                    <label class="block text-[#523013] mb-0.5 font-bold text-sm opacity-80">
                                        Hora
                                    </label>
                                    <div class="w-full py-2 px-3 rounded-md bg-[#fcf7f2] font-extrabold text-[#523013] border-b-2 border-b-[#812c8f] cursor-not-allowed">
                                        {{cita.horario_trabajador.horario.inicio_hora}}
                                    </div>
                                </div>
                            </div>
                        
                        </div>
                        
                        <div class="right-wrap">
                            <div v-if="rol=='administrador'">
                                <label class="block text-[#523013] mb-0.5 font-bold text-sm opacity-80">
                                    Trabajador
                                </label>
                                <div class="w-full py-2 px-3 rounded-md bg-[#fcf7f2] font-extrabold text-[#523013] border-b-2 border-b-[#812c8f] cursor-not-allowed">
                                    {{cita.horario_trabajador.trabajador.user.nombre}}
                                </div>
                            </div>
                        
                            <div v-if="rol!='cliente'">
                                <label class="block text-[#523013] mb-0.5 font-bold text-sm opacity-80">
                                    Hora
                                </label>
                                <div class="w-full py-2 px-3 rounded-md bg-[#fcf7f2] font-extrabold text-[#523013] border-b-2 border-b-[#812c8f] cursor-not-allowed">
                                    {{cita.horario_trabajador.horario.inicio_hora}}
                                </div>
                            </div>

                            <label class="block text-[#523013] mb-0.5 font-bold text-sm opacity-80">
                                        Calendario</label>
                            <CalendarComponent :modelValue="cita.fecha.split('T')[0]" :shouldJustView="true"/>
                        </div>
                    </div>

                    <div>
                        <label class="block text-[#523013] mb-0.5 font-bold text-sm opacity-80 overflow-y-auto">
                            Descripción</label>
                        <div class="w-full py-2 px-3 rounded-md bg-[#fcf7f2] font-extrabold text-[#523013] border-b-2 border-b-[#812c8f] cursor-not-allowed whitespace-pre-wrap wrap-break-word overflow-y-auto">
                            {{cita.descripcion?? 'sin descripcion'}}</div>
                    </div>
                    <div v-if="cita?.consulta?.pre_diagnostico && cita.estado!='realizada'">
                        <label class="block text-[#523013] mb-0.5 font-bold text-sm opacity-80 whitespace-pre-wrap wrap-break-word overflow-y-auto">
                            Prediagnostico</label>
                        <div class="w-full py-2 px-3 rounded-md bg-[#fcf7f2] font-extrabold text-[#523013] border-b-2 border-b-[#812c8f] cursor-not-allowed">
                            {{cita.consulta.pre_diagnostico}}</div>
                    </div>
                <div class="linea-separadora"></div>
                    <div v-if="cita.estado=='realizada'">
                        <div class="indicaciones-prediagnostico">
                            
                            <div>
                                <label class="block text-[#523013] mb-0.5 font-bold text-sm opacity-80">
                                    Diagnostico
                                </label>
                                <div class="w-full py-2 px-3 rounded-md bg-[#fcf7f2] font-extrabold text-[#523013] border-b-2 border-b-[#812c8f] cursor-not-allowed whitespace-pre-wrap wrap-break-word overflow-y-auto">
                                    {{cita.consulta.pre_diagnostico}}
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="block text-[#523013] mb-0.5 font-bold text-sm opacity-80">
                                Descripcion de la consulta</label>
                            <div class="w-full py-2 px-3 rounded-md bg-[#fcf7f2] font-extrabold text-[#523013] border-b-2 border-b-[#812c8f] cursor-not-allowed whitespace-pre-wrap wrap-break-word overflow-y-auto">
                                {{cita.consulta.descripcion_consulta}}</div>
                        </div>
                        <div>
                                <label class="block text-[#523013] mb-0.5 font-bold text-sm opacity-80">
                                    Indicaciones
                                </label>
                                <div class="w-full py-2 px-3 rounded-md bg-[#fcf7f2] font-extrabold text-[#523013] border-b-2 border-b-[#812c8f] cursor-not-allowed whitespace-pre-wrap wrap-break-word overflow-y-auto">
                                    {{cita.consulta.indicaciones}}
                                </div>
                            </div>

                        <div class="pl-2 border-l-2 border-[#a07a58] overflow-y-auto">
                        <div v-for="servicio in cita.consulta.consulta_servicios" class="service-wrapper">
                            <div class="subheader-servicios-name">
                                <div class="subheader-servicios-buttons">
                                    <p class="header-text-service">{{servicio.servicio.nombre}}</p>
                                </div>
                                <div>
                                    <p class="btn-ocultar" @click="servicio.visible = !servicio.visible">{{servicio.visible?'ocultar':'mostrar'}}</p>
                                </div>
                            </div>

                        <div v-if="servicio.visible">
                            <p class="text-color font-size-text margin-service">Detalles del servicio</p> 
                            <p class="text-tarea-consulta">{{servicio.detalles_servicio}}</p>
                            <div class="grid-productos">
                                <p>Producto</p>
                                <p>Tipo venta</p>
                                <p>Cantidad</p>
                                <p>Subtotal</p>
                            </div>

                            <div class="mt-5 pt-4 border-t-2 border-[#a07a58]">
                                <div v-for="producto in servicio.consulta_servicio_productos" class="grid-productos-content">
                                    <p class="font-size-text">{{producto.producto.nombre}}</p>
                                        
                                    <div>                                
                                        <p class="font-size-text">{{producto.tipo_venta}}</p>
                                    </div>
                
                                    <div>
                                        <p class="input-ficha" >{{producto.cantidad_usada}}</p>
                                    </div>
                                    <p class="p-subtotal font-size-text" >${{producto.subtotal}}</p>
                                </div>
                            </div>
                            
                                
                            <div class="cita-final-wrapper flex items-center justify-between mt-5 pt-4 border-t-2 border-[#a07a58]">
                                <div class="form-group-wrapper flex flex-col flex-1"> 
                                    <p class="font-size-text">Precio del servicio</p>
                                    <p>{{servicio.precio_servicio}}</p>
                                </div >
                                <div class="form-group-wrapper flex flex-col flex-1">
                                    <p class="font-size-text">Total Producto</p>
                                    <p class="font-size-text">{{servicio.precio_producto}}</p>
                                </div>
                                <div class="form-group-wrapper flex flex-col flex-1">
                                    <p class="font-size-text">Total</p>
                                    <p class="font-size-text">{{servicio.total}}</p>
                                </div>
                            </div>
                              
                        </div>
                        hasta aqui

                    </div>
                    </div>
                    </div>    
                <div class="cita-final-total flex items-center justify-between mt-2 pt-2 border-t-2 border-[#a07a58] gap-2">
                    <div class="price-note">
                        <p class="text-[#812c8f] font-medium">Total Servicios</p>
                        <p class="text-[#812c8f] font-bold">${{cita?.consulta?.total_servicios}}</p>
                    </div >
                    <div class="price-note">
                        <p class="text-[#812c8f] font-medium">Total Producto</p>
                        <p class="text-[#812c8f] font-bold">${{cita?.consulta?.total_producto}}</p>
                    </div>
                    <div class="price-note"> 
                        <p class="text-[#b51f1f] font-medium">Total</p>
                        <p class="text-[#b51f1f] font-bold">${{cita?.consulta?.total}}</p>
                    </div>
                </div>
                    </div>
                </div>

                
                <div class="flex justify-center pt-2 mt-2 border-t-2 border-[#a07a58]">
                    <button type="button"
                        class="w-full py-3 font-extrabold rounded-md cursor-pointer transition-all duration-200 bg-[#fcf7f2] text-[#b51f1f] hover:scale-102 hover:shadow-2xl hover:text-[#fcf7f2] hover:bg-[#b51f1f]"
                        @click="emit('cerrar')">Cerrar</button>
                </div>
            </div>
        </div>
    </div>
-->
</template>

<style scoped>
    @reference "tailwindcss";

.margin-service{
    margin-top:6px;
    margin-bottom:6px;
}

.price-note {
    @apply flex gap-1 justify-center items-baseline w-full bg-[#fcf7f2] px-5 py-3 rounded-[20px];
}
</style>