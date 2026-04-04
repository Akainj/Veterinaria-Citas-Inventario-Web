    <script setup lang='ts'>
    import {ref,reactive,watch} from 'vue';
    import type {consultafinalInterface,ProductoWrapper,serviceWrapper} from '@/interfaces/CitaForm.ts';
    import vSelect from 'vue-select';
    import 'vue-select/dist/vue-select.css';
    import { createPopper } from '@popperjs/core'
    import {useCita} from '@/composables/useCita.ts';
    import {ConsultaValidator} from '@/validations/AuthValidation.ts';
    import {useToast} from '@/composables/useToast.ts';
    const props = defineProps<{
        cita:any
    }>();
    const emit = defineEmits<{
        (e: 'enviarDatos'): void,
        (e:'cerrar'):void,
        (e:'creado'):void
    }>();
    function withPopper(dropdownList:any, component:any, { width }:any) {
        dropdownList.style.width = width
        const popper = createPopper(component.$refs.toggle, dropdownList, {
            placement: 'top', 
            modifiers: [
                { name: 'offset', options: { offset: [0, -1] } }
            ]
        })
        return () => popper.destroy()
    }
    let arrayservicioselected:any=[];
    //let arrayproductosselected:any =[];
    const cita = useCita();
    const isLoading = ref<boolean>(false);
    const dueño = ref<string>(props.cita.mascota.cliente.user.nombre);
    const mascota = ref<string>(props.cita.mascota.nombre);
    //const animal = ref<string>(props.cita.mascota.raza.animal.perro)
   // const raza = ref<string>(props.cita.mascota.raza.nombre)
    const descripcion_consulta = ref<string>(props.cita.consulta.descripcion_consulta);
    const indicaciones = ref<string>('');
   // const tipocita = ref<string>(props.cita.tipo)
    const errores = reactive<Record<string,string>>({});
    const fields = reactive<Record<string,string>>({});
    const prediagnostico = ref<string>(props.cita.consulta.pre_diagnostico);
    const productos = ref<any>(cita.consultaProductos());
    const servicios = ref<any>(cita.consultaServicios());
    const consultaobject = reactive<consultafinalInterface>({
        pre_diagnostico:prediagnostico.value,
        descripcion_consulta:descripcion_consulta.value,
        indicaciones: indicaciones.value,
        total_servicios: 0,
        total_producto: 0, 
        total: 0, 
        servicios: []
    });

    function calcularSubtotal(producto:any,servicio:any){
        if(!producto.tipo_venta || !producto.cantidad ||isNaN(producto.cantidad)){
            producto.subtotal = 0
        };
        if(producto.tipo_venta == 'Total'){
            const subtotal = producto.cantidad * producto.producto.precio_venta
            producto.subtotal = subtotal
        }
        else if(producto.tipo_venta == 'Fraccionado'){
            const subtotal = (producto.cantidad / producto.producto.cantidad) *  producto.producto.precio_venta
            producto.subtotal = subtotal
        }else{
            producto.subtotal=0;
        }
        servicio.precio_producto = servicio.productos.reduce((sum:any,p:any)=>sum+p.subtotal,0)
        servicio.total = Number(servicio.precio_producto ) + Number(servicio.precio_servicio);
        calcularTotal()
    }
    watch(()=>productos.value.data,(data)=>{
        if(!data.data){
            const {showToast} = useToast()
            showToast({status:'warning',customMessage:data.message})
        }
    })

    watch(()=>servicios.value.data,(data)=>{
        if(!data.data){
            const {showToast} = useToast()
            showToast({status:'warning',customMessage:data.message})
        }
    })

    function addproducto(awa:any){
        const myserviceobject = reactive<serviceWrapper>({
            servicio:awa,
            productList:[...productos?.value?.data?.data??[]],
            servicio_id:awa.id,
            detalles_servicio:"",
            precio_servicio:0,
            precio_producto:0,
            total:0,
            productos: [],
            visibilidad:true
        });
        consultaobject?.servicios.push(myserviceobject)
    }

    function TotalProductos(servicio:any){
        servicio.total = (Number(servicio.precio_servicio) + Number(servicio.precio_producto));
        calcularTotal();
    }

    function añadirProducto(product:any,servicio:any){
        const myproductobject = reactive<ProductoWrapper>({
            producto:product,
            producto_id:product.id,
            cantidad:0,
            tipo_venta:"",
            subtotal:0
        }); 
        const index:number = servicio.productList.findIndex((p:any)=>{
            return p.id == product.id
        })
        servicio.productos.push(myproductobject);
        servicio.productList.splice(index,1);

    }
    function cosaseleccionada(awa:any){
        const index:number =  servicios.value.data.data.findIndex((element:any)=>{
            return element.id == awa.id
        })

        servicios.value.data.data.splice(index,1);
        const mynewarraylist = servicios.value.data.data;

        const mynewdata = {
            data: mynewarraylist,
            message: servicios.value.data.message,
            error:servicios.value.data.error
        }
        servicios.value.data = mynewdata;
        arrayservicioselected.push(awa)

        addproducto(awa)
    }

    async function enviarDatos(){

        consultaobject.pre_diagnostico = prediagnostico.value
        consultaobject.descripcion_consulta=descripcion_consulta.value
        consultaobject.indicaciones= indicaciones.value
        Object.keys(errores).forEach(key => {
            delete errores[key];
        });
        fields['servicios']=consultaobject.servicios.length.toString();
        fields['prediagnostico'] = consultaobject.pre_diagnostico?.trim();
        fields['indicaciones']=consultaobject.indicaciones?.trim();
        fields['descripcion']=consultaobject.descripcion_consulta?.trim();
        consultaobject.servicios.forEach(service => {
            if(service.precio_servicio!=undefined && service.detalles_servicio!=undefined){
                fields[`${service.servicio_id} precio_servicio`] = service?.precio_servicio.toString()
                fields[`${service.servicio_id} detalles_servicio`] = service?.detalles_servicio.toString()?.trim() 
            }
            
            service.productos.forEach(product => {
                
                if(product.tipo_venta!=undefined && product.cantidad!=undefined){
                    fields[`${service.servicio_id} cantidad_usada ${product.producto_id}`] = product?.cantidad.toString()
                    fields[`${service.servicio_id} tipo_venta ${product.producto_id}`] = product?.tipo_venta.toString() ?? ""
                }else{
                    fields[`${service.servicio_id} tipo_venta ${product.producto_id}`] = ""
                }
                
            });
        });
        Object.keys(errores).forEach(key => {
            delete errores[key];
        });
        const result = ConsultaValidator(fields);
        Object.assign(errores,result.errors);
        if(result.isValid){
            const newobjet = consultaobject;
            const obj={
                ...newobjet,
                cita_id:props.cita.id,
                servicios:newobjet.servicios.map((service)=>{
                    const {productList,servicio,visibilidad,...resto} = service
                    const productos = service.productos.map((product)=>{
                        const {producto,...total} = product;
                        return total;
                    })
                    return {...resto,productos};
                })
            }
       isLoading.value = true;
       const respuesta = await cita.consultaUpdate(props.cita.consulta.id,obj)
       isLoading.value=false;
       if(respuesta.statusCode.value == 200){
        emit('creado');
       }else{
        const {showToast} = useToast();
            showToast({status:'error',customMessage:respuesta?.data?.value?.message ??respuesta?.data?.value?.error })
       }
      }
    }

    function eliminarservicio(serviceWrapper: serviceWrapper){
       const index =  consultaobject.servicios.findIndex((element)=>{
            return serviceWrapper.servicio_id === element.servicio_id
        })
      const servicio =  consultaobject.servicios.splice(index,1);
      const newlist = Array.from(servicios.value.data.data);
      newlist.push(servicio[0].servicio);
      newlist.sort((a:any,b:any)=>{
        return a.nombre.localeCompare(b.nombre,"es")
      })

      servicios.value.data = {
        data: newlist,
        message: servicios.value.data.message,
        error:servicios.value.data.error
      }

    }

    function eliminarproducto(producto: ProductoWrapper,servicio: serviceWrapper){
        const index = servicio.productos.findIndex((e)=>{
            return e.producto.id === producto.producto_id
        })
        const product = servicio.productos.splice(index,1);
        servicio?.productList.push(product?.[0].producto) ?? 0;
        if(servicio.precio_producto){
            servicio.precio_producto  -= product?.[0].subtotal ?? 0;
        }
        
         TotalProductos(servicio)
        servicio.productList.sort((a,b)=>{
            return a.nombre.localeCompare(b.nombre);
        })
       /* newArrayProducts.push(product);
        newArrayProducts.sort((a,b)=>{
        return a.nombre.localeCompare(b.nombre);
        })
        const */
    }

    function calcularTotal(){
        consultaobject.total_servicios = 0;
        consultaobject. total_producto = 0;
        consultaobject.total = 0;
        consultaobject.servicios.forEach((servicio)=>{
        consultaobject.total_servicios += Number(servicio.precio_servicio);
        consultaobject.total_producto += Number(servicio.precio_producto);
        })
        consultaobject.total = Number(consultaobject.total_servicios) + Number(consultaobject.total_producto);
    }
    const deselected = (producto: ProductoWrapper, servicewrapper: serviceWrapper) => {
        producto.tipo_venta = '';
        calcularSubtotal(producto, servicewrapper);
    }
    </script>

    <template>
    <!--  <ServiceModal/>-->
        <div class="modal">
            <div class="wrapper-modal">
                <form @submit.prevent>
                <p class="header-consulta">Consulta: {{mascota}}</p>
                <div class="linea-separadora"></div>
                    <p class="text-color big-size-text" >Informacion General</p>
                    <div class="form-group">
                        <div class="form-group-left">
                            <div>
                                <p class="text-color font-size-text">Dueño</p>
                                <p class="info-p-cita"> {{dueño}}</p>
                            </div>
                            <div>
                                <p class="text-color font-size-text">indicaciones</p>
                                <p class="error">{{errores['indicaciones']}}</p>
                                <textarea v-model="indicaciones" class="text-tarea-consulta text-tarea-info" :placeholder="'ingrese el diagnostico'"></textarea>
                            </div>
                        </div>

                        <div class="form-group-rigth">
                            <div>
                            <p class="text-color font-size-text">Mascota</p>
                            <p class="info-p-cita"> {{mascota}}</p>
                            </div>
                            <div>
                                <p class="text-color font-size-text">Diagnostico</p>
                                <p class="error">{{errores['prediagnostico']}}</p>
                                <textarea   v-model="prediagnostico" class=" text-tarea-consulta text-tarea-info" :placeholder="'ingrese el diagnostico'"></textarea>
                            </div>
                        </div>
                    </div>

                    <div>
                        <p class="text-color font-size-text">descripcion de la consulta</p>
                        <p class="error">{{errores['descripcion']}}</p>
                        <textarea    v-model ="descripcion_consulta" class="description-text-tarea text-tarea-consulta " :placeholder="'ingrese una descripcion breve de la consulta'"></textarea>
                    </div>    
                    <div class="linea-separadora"></div>                           
                    
                    <div class="subheader-servicios">
                        <p class="text-color big-size-text">Servicios y Productos</p>
                        <p class="error">{{errores['servicios']}}</p>
                    </div>

                    <!--<button type="" @click="addproducto">+</button>-->
                    <v-select
                    class="select-servicio"
                    :options="servicios.data?.data??[]"
                    :key="servicios.data?.data?.length"
                    :loading="servicios.isFetching"
                    :calculate-position=" withPopper"
                    append-to-body
                    
                    @option:selected ='(selectedOption:any)=>cosaseleccionada(selectedOption)'
                    :getOptionLabel="(object:any)=>object.nombre"
                    placeholder="Añadir un nuevo servicio"
                    />
                  

                    <div v-for="servicewrapper in consultaobject.servicios" class="service-wrapper">
                    <div class="subheader-servicios-name">
                            <div class="subheader-servicios-buttons">
                                <p class="header-text-service">{{servicewrapper.servicio.nombre}}</p>
                                <button type="button" class="btn-eliminar" @click="eliminarservicio(servicewrapper)"><svg viewBox="0 0 24 24" fill="none" width="30px" class="svg" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path d="M10 12L14 16M14 12L10 16M18 6L17.1991 18.0129C17.129 19.065 17.0939 19.5911 16.8667 19.99C16.6666 20.3412 16.3648 20.6235 16.0011 20.7998C15.588 21 15.0607 21 14.0062 21H9.99377C8.93927 21 8.41202 21 7.99889 20.7998C7.63517 20.6235 7.33339 20.3412 7.13332 19.99C6.90607 19.5911 6.871 19.065 6.80086 18.0129L6 6M4 6H20M16 6L15.7294 5.18807C15.4671 4.40125 15.3359 4.00784 15.0927 3.71698C14.8779 3.46013 14.6021 3.26132 14.2905 3.13878C13.9376 3 13.523 3 12.6936 3H11.3064C10.477 3 10.0624 3 9.70951 3.13878C9.39792 3.26132 9.12208 3.46013 8.90729 3.71698C8.66405 4.00784 8.53292 4.40125 8.27064 5.18807L8 6"  stroke-width="0.8640000000000001" stroke-linecap="round" stroke-linejoin="round"></path> </g></svg></button>
                            </div>
                            <div>
                                <button  class="btn-ocultar"type="button" @click="servicewrapper.visibilidad = !servicewrapper.visibilidad">{{ servicewrapper.visibilidad ? 'Ocultar' : 'Mostrar' }}</button>
                            </div>
                    </div>
                    <div v-show="servicewrapper.visibilidad">
                        <p class="text-color font-size-text margin-service">Detalles del servicio</p> 
                        <p class="error"> {{ errores[`${servicewrapper.servicio_id} detalles_servicio`]}}</p>
                        <textarea class="text-tarea-consulta" placeholder="Detalles del servicio. . ." v-model=servicewrapper.detalles_servicio></textarea>
                        <div class="subheader-producto">
                            <p class="text-color font-size-text">Producto</p>
                            <v-select
                                class="select-product"
                                :key="servicewrapper?.productList.length"
                                :options="servicewrapper?.productList??[]"
                                :getOptionLabel="(options:any)=>options.nombre"
                                placeholder="Añadir un nuevo producto"
                                :calculate-position=" withPopper"
                                append-to-body
                                @option:selected="(producto:any)=>añadirProducto(producto,servicewrapper)"
                                />
                        </div>

                        <div class="grid-productos">
                            <p>Producto</p>
                            <p>Tipo venta</p>
                            <p>Cantidad</p>
                            <p>Subtotal</p>
                        </div>
                        <div class="linea-separadora"></div>  
                        <div v-for="producto in servicewrapper.productos" class="grid-productos-content">
                            <p class="font-size-text">{{producto.producto.nombre}}</p>
                            <div>
                                <p class="error">{{errores[`${servicewrapper.servicio_id} tipo_venta ${producto.producto_id}`]}}</p>
                                <v-select
                                    :options="['Total','Fraccionado']"
                                    :searchable="false"
                                    :calculate-position=" withPopper"
                                    append-to-body
                                    @option:selected="()=>calcularSubtotal(producto,servicewrapper)"
                                     @update:modelValue="(val:any) => {val ? calcularSubtotal(producto,servicewrapper):deselected(producto,servicewrapper)}"
                                    v-model="producto.tipo_venta"
                                    placeholder="Seleccione un tipo"
                                />
                                
                            </div>
                            
                            <div>
                                <p class="error">{{errores[`${servicewrapper.servicio_id} cantidad_usada ${producto.producto_id}`]}}</p>
                                <input type="text" name=""  class="input-ficha"  v-model="producto.cantidad" placeholder="0"   @input="calcularSubtotal(producto,servicewrapper)">
                            </div>
                            <p class="p-subtotal font-size-text" >${{producto.subtotal}}</p>
                            <button type="button" class="btn-eliminar" @click="eliminarproducto(producto,servicewrapper)"><svg viewBox="0 0 24 24" fill="none" width="30px" class="svg" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path d="M10 12L14 16M14 12L10 16M18 6L17.1991 18.0129C17.129 19.065 17.0939 19.5911 16.8667 19.99C16.6666 20.3412 16.3648 20.6235 16.0011 20.7998C15.588 21 15.0607 21 14.0062 21H9.99377C8.93927 21 8.41202 21 7.99889 20.7998C7.63517 20.6235 7.33339 20.3412 7.13332 19.99C6.90607 19.5911 6.871 19.065 6.80086 18.0129L6 6M4 6H20M16 6L15.7294 5.18807C15.4671 4.40125 15.3359 4.00784 15.0927 3.71698C14.8779 3.46013 14.6021 3.26132 14.2905 3.13878C13.9376 3 13.523 3 12.6936 3H11.3064C10.477 3 10.0624 3 9.70951 3.13878C9.39792 3.26132 9.12208 3.46013 8.90729 3.71698C8.66405 4.00784 8.53292 4.40125 8.27064 5.18807L8 6"  stroke-width="0.8640000000000001" stroke-linecap="round" stroke-linejoin="round"></path> </g></svg></button>  
                        </div>
                        <div class="linea-separadora"></div>  
                    <div clasS="cita-final-wrapper">
                            <div class="form-group-wrapper"> 
                                <p class="font-size-text">Precio del servicio</p>
                                <p class="error">{{errores[`${servicewrapper.servicio_id} precio_servicio`]}}</p>
                                <input type="" name="" class="input-ficha input-service"    v-model="servicewrapper.precio_servicio" @input="TotalProductos(servicewrapper)">
                            </div >
                            <div class="form-group-wrapper">
                                <p class="font-size-text">Total Producto</p>
                                <p class="font-size-text">{{servicewrapper.precio_producto}}</p>
                            </div>
                            <div>
                                <p class="font-size-text">Total</p>
                                <p class="font-size-text">{{servicewrapper.total}}</p>
                            </div>
                    </div>
                    </div>
                    </div>
                        
                    <div class="linea-separadora"></div>
                    <div class="cita-final-total">
                       <div>
                            <p class="font-size-text text-color">Total Servicios</p>
                            <p class="self-align-text">${{consultaobject.total_servicios}}</p>
                       </div >
                       <div>
                            <p class="font-size-text text-color">Total Producto</p>
                            <p class="self-align-text">${{consultaobject.total_producto}}</p>
                       </div>
                       <div > 
                            <p class="font-size-text text-color">Total</p>
                            <p class="self-align-text color-red">${{consultaobject.total}}</p>
                       </div>
                    </div>
                    <div class="btn-wrapper">
                    <button type="button"
                        class=" btn-hover flex-1 py-3 font-extrabold rounded-md cursor-pointer transition-all duration-200 bg-[#fcf7f2] text-[#812c8f] hover:scale-105 hover:shadow-2xl hover:text-[#fcf7f2] hover:bg-[#812c8f]"
                        @click="enviarDatos" :disabled="isLoading"><div v-if="isLoading" class="loader"></div><span v-else>Aceptar</span></button>
                    <button type="button"
                        class="flex-1 py-3 font-extrabold rounded-md cursor-pointer transition-all duration-200 bg-[#fcf7f2] text-[#b51f1f] hover:scale-105 hover:shadow-2xl hover:text-[#fcf7f2] hover:bg-[#b51f1f]"
                        @click="emit('cerrar')" :disabled="isLoading">Cancelar</button>
                        <!--<button type="submit" @click="enviarDatos">Enviar</button>
                        <button type="button" @click="emit('cerrar')">Cancelar</button>-->
                    </div>

                </form>
            </div>
        </div>
    </template>

<style scoped>
.loader {
    margin:auto;
  width: 25px;
  aspect-ratio: 1;
  border-radius: 50%;
  border: 8px solid #812c8f;
  animation:
    l20-1 0.8s infinite linear alternate,
    l20-2 1.6s infinite linear;
}
.btn-hover:hover .loader{
    border: 8px solid #ffffff;
}
@keyframes l20-1{
   0%    {clip-path: polygon(50% 50%,0       0,  50%   0%,  50%    0%, 50%    0%, 50%    0%, 50%    0% )}
   12.5% {clip-path: polygon(50% 50%,0       0,  50%   0%,  100%   0%, 100%   0%, 100%   0%, 100%   0% )}
   25%   {clip-path: polygon(50% 50%,0       0,  50%   0%,  100%   0%, 100% 100%, 100% 100%, 100% 100% )}
   50%   {clip-path: polygon(50% 50%,0       0,  50%   0%,  100%   0%, 100% 100%, 50%  100%, 0%   100% )}
   62.5% {clip-path: polygon(50% 50%,100%    0, 100%   0%,  100%   0%, 100% 100%, 50%  100%, 0%   100% )}
   75%   {clip-path: polygon(50% 50%,100% 100%, 100% 100%,  100% 100%, 100% 100%, 50%  100%, 0%   100% )}
   100%  {clip-path: polygon(50% 50%,50%  100%,  50% 100%,   50% 100%,  50% 100%, 50%  100%, 0%   100% )}
}
@keyframes l20-2{ 
  0%    {transform:scaleY(1)  rotate(0deg)}
  49.99%{transform:scaleY(1)  rotate(135deg)}
  50%   {transform:scaleY(-1) rotate(0deg)}
  100%  {transform:scaleY(-1) rotate(-135deg)}
}
.btn-wrapper{
    margin-top:20px;
        width:100%;
        display:flex;
        align-items:center;
        justify-content: center;
        gap: 10px;
}
.color-red{
    color:#AE2448;
}
.header-consulta{
    color:#4B2E2B;
    font-size:20px;
    font-weight:bold;
}
.header-text-service{
    font-size:18px;
    font-weight:semi-bold;
    color:#4B2E2B;
}
.btn-ocultar{
    color:#4B2E2B;
}
.btn-ocultar:hover{
    font-size:16px;
    cursor:pointer;
    color:#C08552;
}
.subheader-servicios-buttons{
    display:flex;
    gap:10px;
    align-items:center;
}
.self-align-text{
    text-align:right;
}
.cita-final-total
{
    display:flex;
    gap:20px;
    justify-content:end;
    align-items:center;
    margin-bottom:20px;
}
.linea-separadora{
    width:100%;
    height:1px;
    background-color:#D7CCC8;
    margin:10px 0px;
}
.grid-productos{
    display:grid;
    grid-template-columns: 25% 25% 20% 15% 15% 30px;
    gap:10px;
    font-weight:500;
    font-size:14px;
    color: #a7825d;
}
.grid-productos-content{
    margin-top:10px;
    display:grid;
    grid-template-columns: 25% 25% 20% 15% 15% 30px;
    gap:10px;
    align-items:center;
}
.subheader-producto{
    display:flex;
    align-items:center;
}
.subheader-servicios-name{
    display:flex;
    gap:10px;
    align-items:center;
    justify-content:space-between;
}
.service-wrapper{
    margin-top:20px;
    background-color:#f0e6da;
    padding:15px;
    border-radius:10px;
}
.subheader-servicios{
    display:flex;
    gap:10px;
    align-items:center;
    justify-content:space-between;
}
textarea{
    width:100%
}
.form-group{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:20px;
}
        :deep(.vs__dropdown-toggle) {
            width:100%;
    background-color: #F5EBE0;
    border: 0.5px solid #D4B8A0;
    border-radius: 8px;
    }

    :deep(.vs__search) {
    color: #3B2A1A;
    }

    :deep(.vs__dropdown-menu) {
        width:200px;
        max-height:200px;
    margin-top:4px;
    background-color: #F5EBE0;
    border: 0.5px solid #D4B8A0;
    }
    :deep(.vs_no-options){
        display: none;
    }
    :deep(.vs__dropdown-option--highlight) {
    background-color: #C0392B;
    color: white;
    }
    :deep(.vs__selected-options){
        flex-wrap:nowrap;
        overflow-y:auto;
        scrollbar-width: none;
    }
    :deep(.vs__selected) {
    color: #3B2A1A;
    background-color: #EDD9C8;
    border: 0.5px solid #D4B8A0;
    white-space: nowrap;
    }
        .cita-final-wrapper{
            display:flex;
            gap:20px;
            margin-top:10px;
            justify-content:space-around;
        }
        .productos{
            background-color:gray;
        }
        .producto-row{
            display:flex;
            flex-direction:row;
        }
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
        .wrapper-modal{
            border-radius:20px;
            width:clamp(300px,80%,900px);
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%,-50%);
            background-color: #F5EFE6;
            padding: 10px 20px;
            overflow-y:auto;
            max-height:80dvh;
        }
        .select-product{
    width:200px;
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
.input-ficha:focus{
    border: 1px solid #BE570D;
}
.btn-eliminar{
    width:max-content;
    padding:2px;
    color:white;
    border-radius:4px;
    cursor:pointer;
}
.btn-eliminar:hover > .svg{
    stroke:#FBF6F6;
    transition: all 0.2s ease-in-out;
}
.btn-eliminar:hover{
    background-color:#AE2448;
}
.svg{
    stroke:#AE2448;
}
.input-service{
    width:100%
}
.form-group-wrapper{
    width:150px;
}
.p-subtotal{
    overflow-x:auto;
    scrollbar-width: none;
}
.text-color{
    color: #a7825d;
}
.text-tarea-consulta{
    margin-top:10px;
    outline:none;
    border: 1px solid #a7825d;
    color: #3B2A1A;
    background-color: #f0e6da;
    border-radius: 8px;
    resize: none;
    padding: 8px;
}
.text-tarea-consulta:focus{
    border: 1px solid #BE570D;
    box-shadow: 0 0 5px rgba(190, 87, 13, 0.5);
}
.font-size-text{
    font-size:14px;
}
.big-size-text{
    font-size:16px;
}
.text-tarea-info{
    height:100px;
}
.info-p-cita{
    border: 1px solid #a7825d;
    background-color: #f0e6da;
    padding: 4px 8px;
    border-radius: 4px;
    margin-top:3px;
    margin-bottom:5px;
}
.error{
    color: #C0392B;
    font-size: 12px;
}
.select-servicio  {
    width:300px;
}
.margin-service{
    margin-top:6px;
    margin-bottom:6px;
}
.subheader-producto{
    gap:10px;
    margin-top:15px;
    margin-bottom:15px;

}


</style>