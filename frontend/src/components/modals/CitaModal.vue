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
    <div class="modal">
        <div class="wrapper-modal" ref="modal">
            <h3 class="header-consulta">Cita: {{cita.mascota.nombre}}</h3>
            <div class="linea-separadora"></div>
            <div>
                <div class="form">
                    <div>
                        <div v-if="rol!='cliente'">
                            <p class="text-color font-size-text">Cliente</p>
                            <p class="info-p-cita">{{cita.mascota.cliente.user.nombre}}</p>
                        </div>

                         <div>
                            <p class="text-color font-size-text">Tipo de cita</p>
                            <p class="info-p-cita">{{cita.tipo}}</p>
                        </div>

                        <div>
                            <p class="text-color font-size-text">Mascota</p>
                            <p class="info-p-cita">{{cita.mascota.nombre}}</p>
                        </div>

                        <div v-if="rol!='cliente'">
                            <div>
                                <p class="text-color font-size-text">Animal</p>
                                <p class="info-p-cita">{{cita.mascota.raza.animal.nombre}}</p>
                            </div>

                            <div>
                                <p class="text-color font-size-text">Raza</p>
                                <p class="info-p-cita">{{cita.mascota.raza.nombre}}</p>
                            </div>

                            <div>
                                <p class="text-color font-size-text">Sexo</p>
                                <p class="info-p-cita">{{cita.mascota.sexo}}</p>
                            </div>
                        </div>
                        <div v-if="rol=='cliente'">
                            <div>
                                <p class="text-color font-size-text">Trabajador</p>
                                <p class="info-p-cita">{{cita.horario_trabajador.trabajador.user.nombre}}</p>
                            </div>
                    
                            <div>
                                <p class="text-color font-size-text ">Hora</p>
                                <p class="info-p-cita extra-margin">{{cita.horario_trabajador.horario.inicio_hora}}</p>
                            </div>
                        </div>
                    
                    </div>
                    
                    <div>
                        <div v-if="rol=='administrador'">
                            <p class="text-color font-size-text">Trabajador</p>
                            <p class="info-p-cita">{{cita.horario_trabajador.trabajador.user.nombre}}</p>
                        </div>
                    
                        <div v-if="rol!='cliente'">
                            <p class="text-color font-size-text ">Hora</p>
                            <p class="info-p-cita extra-margin">{{cita.horario_trabajador.horario.inicio_hora}}</p>
                        </div>

                        <CalendarComponent :modelValue="cita.fecha.split('T')[0]" :shouldJustView="true"/>
                    </div>
                </div>

                <div>
                    <p class="text-color font-size-text">Descripción</p>
                    <p class="info-p-cita extra-margin">{{cita.descripcion?? 'sin descripcion'}}</p>
                </div>
                <div v-if="cita?.consulta?.pre_diagnostico && cita.estado!='realizada'">
                    <p class="text-color font-size-text">prediagnostico</p>
                    <p class="info-p-cita extra-margin">{{cita.consulta.pre_diagnostico}}</p>
                </div>
            <div class="linea-separadora"></div>
                <div v-if="cita.estado=='realizada'">
                    <div class="indicaciones-prediagnostico">
                        <div>
                            <p class="text-color font-size-text">indicaciones</p>
                            <p class="text-tarea-consulta text-tarea-info">{{cita.consulta.indicaciones}}</p>
                        </div>
                        <div>
                            <p class="text-color font-size-text">Diagnostico</p>
                            <p class="text-tarea-consulta text-tarea-info">{{cita.consulta.pre_diagnostico}}</p>
                        </div>
                    </div>

                    <div>
                        <p class="text-color font-size-text description">Descripcion de la consulta</p>
                        <p class="text-tarea-consulta text-tarea-info">{{cita.consulta.descripcion_consulta}}</p>
                    </div>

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
                            <div class="linea-separadora"></div>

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
                            <div class="linea-separadora"></div>  
                            <div class="cita-final-wrapper">
                                <div class="form-group-wrapper"> 
                                    <p class="font-size-text">Precio del servicio</p>
                                    <p>{{servicio.precio_servicio}}</p>
                                </div >
                                <div class="form-group-wrapper">
                                    <p class="font-size-text">Total Producto</p>
                                    <p class="font-size-text">{{servicio.precio_producto}}</p>
                                </div>
                                <div class="form-group-wrapper">
                                    <p class="font-size-text">Total</p>
                                    <p class="font-size-text">{{servicio.total}}</p>
                                </div>
                            </div>  
                        </div>
                    </div>
                    <div class="linea-separadora"></div>
            <div class="cita-final-total">
                <div>
                    <p class="font-size-text text-color">Total Servicios</p>
                    <p class="self-align-text">${{cita?.consulta?.total_servicios}}</p>
                </div >
                <div>
                    <p class="font-size-text text-color">Total Producto</p>
                    <p class="self-align-text">${{cita?.consulta?.total_producto}}</p>
                </div>
                <div > 
                    <p class="font-size-text text-color">Total</p>
                    <p class="self-align-text color-red">${{cita?.consulta?.total}}</p>
                </div>
            </div>
                </div>
            </div>

            
              <div class="btn-wrapper">
                 <button type="button"
                    class="flex-none py-3 font-extrabold w-64 rounded-md cursor-pointer transition-all duration-200 bg-[#fcf7f2] text-[#b51f1f] hover:scale-105 hover:shadow-2xl hover:text-[#fcf7f2] hover:bg-[#b51f1f]"
                @click="emit('cerrar')">Cerrar</button>
              </div>
        </div>
    </div>
</template>

<style scoped>
     .modal{
        z-index: 90;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color:rgba(78, 78, 78, 0.05);
        blur: 3px;
        backdrop-filter: blur(1px);
    }

    .subheader-servicios-name{
    display:flex;
    gap:10px;
    align-items:center;
    justify-content:space-between;
}
    .wrapper-modal{
         width:clamp(300px,80%,900px);
        border-radius: 20px;
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%,-50%);
        background-color: #F5EFE6;
        padding: 10px 20px;
        overflow-y:auto;
            max-height:80dvh;
    }
    .form{
        gap:1rem;
        width:100%;
        height:100%;
        display:grid;
        grid-template-columns:1fr 1fr;
    }
     .info-p-cita{
        border: 1px solid #a7825d;
        background-color: #f0e6da;
        padding: 4px 8px;
        border-radius: 4px;
        margin-top:3px;
        margin-bottom:5px;
        max-height:200px;
        overflow-y:auto;
    }
    .text-color{
        color: #a7825d;
    }
    .font-size-text{
        font-size:14px;
    }
    .extra-margin{
        margin-bottom:15px;
    }
    .linea-separadora{
        width:100%;
        height:1px;
        background-color:#D7CCC8;
        margin:10px 0px;
    }
    .header-consulta{
        color:#4B2E2B;
        font-size:20px;
        font-weight:bold;
    }
    .btn-wrapper{
        margin-top:20px;
        width:100%;
        display:flex;
        align-items:center;
        justify-content: center;
        gap: 10px;
    }
    .text-tarea-consulta{
        margin-top:10px;
        border: 1px solid #a7825d;
        color: #3B2A1A;
        background-color: #f0e6da;
        border-radius: 8px;
        padding: 8px;
        word-break: break-all;
        max-height:200px;
        overflow-y:auto;
    }
    .indicaciones-prediagnostico{
        gap: 1rem;
        width: 100%;
        display: grid;
        grid-template-columns: 1fr 1fr;
    }
    .input-ficha{
    box-sizing: border-box;
    width:100%;
    background-color: #30302e;
    color: white;
    padding: 4px 8px;
    border-radius: 4px;
    outline: none;
}
.grid-productos{
    margin-top:10px;
    display:grid;
    grid-template-columns: 25% 25% 20% 15% 15% 30px;
    gap:10px;
    font-weight:500;
    font-size:14px;
    color: #a7825d;
}
.service-wrapper{
    margin-top:20px;
    background-color:#f0e6da;
    padding:15px;
    border-radius:10px;
}
.btn-ocultar{
    color:#4B2E2B;
}
.btn-ocultar:hover{
    font-size:16px;
    cursor:pointer;
    color:#C08552;
}
.grid-productos-content{
    margin-top:10px;
    display:grid;
    grid-template-columns: 25% 25% 20% 15% 15% ;
    gap:10px;
    align-items:center;
}
.cita-final-total
{
    display:flex;
    gap:20px;
    justify-content:end;
    align-items:center;
    margin-bottom:20px;
}
.margin-service{
    margin-top:6px;
    margin-bottom:6px;
}
.self-align-text{
    text-align:right;
}
.color-red{
    color:#AE2448;
}
.cita-final-wrapper{
            display:flex;
            gap:20px;
            margin-top:10px;
            justify-content:space-around;
}
.form-group-wrapper{
    width:150px;
}
.description{
    margin-top:10px;
}
</style>