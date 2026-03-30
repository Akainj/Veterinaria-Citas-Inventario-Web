    <script setup lang='ts'>
    import {ref,reactive,watchEffect} from 'vue';
    import type {consultafinalInterface,ProductoWrapper,serviceWrapper} from '@/interfaces/CitaForm.ts';
    import vSelect from 'vue-select';
    import 'vue-select/dist/vue-select.css';
    import { createPopper } from '@popperjs/core'
    import {useCita} from '@/composables/useCita.ts';
    import {ConsultaValidator} from '@/validations/AuthValidation.ts';

    const props = defineProps<{
        cita:any
    }>();
    const emit = defineEmits<{
        (e: 'enviarDatos'): void,
        (e:'cerrar'):void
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
    const dueño = ref<string>(props.cita.mascota.cliente.user.nombre);
    const mascota = ref<string>(props.cita.mascota.nombre);
    //const animal = ref<string>(props.cita.mascota.raza.animal.perro)
   // const raza = ref<string>(props.cita.mascota.raza.nombre)
    const descripcion_consulta = ref<string>(props.cita.consulta.descripcion_consulta);
    const indicaciones = ref<string>('');
    const tipocita = ref<string>(props.cita.tipo)
    const errores = reactive<Record<string,string>>({});
    const fields = reactive<Record<string,string>>({});
    const prediagnostico = ref<string>(props.cita.consulta.pre_diagnostico);
    const productos = ref<any>(cita.consultaProductos());
    const servicios = ref<any>(cita.consultaServicios());
    const consultaobject = reactive<consultafinalInterface>({
        pre_diagnostico:prediagnostico.value,
        descripcion_consulta:descripcion_consulta.value,
        indicaciones: indicaciones.value,
        total_servicios: 0, //--> cambiar esto a un computable
        total_producto: 0, //--> cambiar esto a un computable
        total: 0, //->cambiar esto a un computable
        servicios: []
    });

    watchEffect(()=>{
        consultaobject.pre_diagnostico = prediagnostico.value
        consultaobject.descripcion_consulta=descripcion_consulta.value
        consultaobject.indicaciones= indicaciones.value


    })


    /*
    watch(()=>consultaobject.servicios,(servicios)=>{
        servicios.forEach(servicio => {
            servicio.precio_producto = 0;
            servicio.productos.forEach(producto => {
                calcularSubtotal(producto)
            // servicio.precio_producto+=calcularSubtotal(producto)
            });

        });
        
    },{deep:true})
    */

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
        servicio.total = Number(servicio.precio_producto ) + Number(servicio.precio_Servicio);
        calcularTotal()
    }
    //myserviceobject?.productos.push(myproductobject)
    //consultaobject?.servicios.push(myserviceobject)


    function addproducto(awa:any){
        const myserviceobject = reactive<serviceWrapper>({
            servicio:awa,
            productList:[...productos.value.data.data],
            servicio_id:awa.id,
            detalles_servicio:"",
            precio_Servicio:0,
            precio_producto:0,
            total:0,
            productos: []
        });
        consultaobject?.servicios.push(myserviceobject)
    }

    function TotalProductos(servicio:any){
        servicio.total = (Number(servicio.precio_Servicio) + Number(servicio.precio_producto));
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

        /*productos.value.data = {
            data: productos.value.data.data,
            message: productos.value.data.message,
            error:productos.value.data.error
        }*/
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



    function enviarDatos(){

        fields['servicios']=consultaobject.servicios.length.toString();
        fields['prediagnostico'] = consultaobject.pre_diagnostico;
        fields['indicaciones']=consultaobject.indicaciones
        fields['descripcion']=consultaobject.descripcion_consulta 
        consultaobject.servicios.forEach(service => {
            if(service.precio_Servicio && service.detalles_servicio){
                fields[`${service.servicio_id} precio_Servicio`] = service?.precio_Servicio.toString()
                fields[`${service.servicio_id} detalles_servicio`] = service?.detalles_servicio.toString()
            }
            
            service.productos.forEach(product => {
                if(product.tipo_venta && product.cantidad){
                    fields[`${service.servicio_id} cantidad_usada ${product.producto_id}`] = product?.cantidad.toString()
                    fields[`${service.servicio_id} tipo_venta ${product.producto_id}`] = product?.tipo_venta.toString()
                }
                
            });
        //errores.value = Object.assign(`${service.servicio_id} detalles_servicio`,service.detalles_servicio)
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
                    const {productList,servicio,...resto} = service
                    const productos = service.productos.map((product)=>{
                        const {producto,...total} = product;
                        return total;
                    })
                    return {...resto,productos};
                })
            }
        cita.consultaUpdate(props.cita.consulta.id,obj)
        //const {} = payload;
      }
    }

    function eliminarservicio(serviceWrapper: serviceWrapper){
       const index =  consultaobject.servicios.findIndex((element)=>{
            return serviceWrapper.servicio_id === element.servicio_id
        })
      const servicio =  consultaobject.servicios.splice(index,1);
      const newlist = Array.from(servicios.value.data.data);
      (servicio)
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
        consultaobject.total_servicios += Number(servicio.precio_Servicio);
        consultaobject.total_producto += Number(servicio.precio_producto);
        })
        consultaobject.total = Number(consultaobject.total_servicios) + Number(consultaobject.total_producto);
    }
    </script>

    <template>
    <!--  <ServiceModal/>-->
        <div class="modal">
            <div class="wrapper-modal">
                <form @submit.prevent>
                    <div>
                        <p>Dueño</p>
                        <p> {{dueño}}</p>
                    </div>
                    <div>
                        <p>Mascota</p>
                        <p> {{mascota}}</p>
                    </div>
                    <div>
                        <p>Tipo de cita</p>
                        <p>{{tipocita}}</p>
                            
                    </div>

                    <div>
                        <p>descripcion</p>
                        <!-- <p>{{descripcion}}</p> -->
                    </div>
                    <div>
                        <p>indicaciones</p>
                        <p>{{errores['indicaciones']}}</p>
                        <textarea rows="2" cols="60" v-model="indicaciones" class="description-text-tarea" :placeholder="'ingrese el diagnostico'"></textarea>
                    </div>
                    <div>
                        <p>prediagnostico</p>
                        <p>{{errores['prediagnostico']}}</p>
                        <textarea rows="2" cols="60" v-model="prediagnostico" class="description-text-tarea" :placeholder="'ingrese el diagnostico'"></textarea>
                    </div>
                    <div>
                        <p>descripcion de la consulta</p>
                        <p>{{errores['descripcion']}}</p>
                        <textarea rows="2" cols="60" v-model ="descripcion_consulta" class="description-text-tarea" :placeholder="'ingrese una descripcion breve de la consulta'"></textarea>
                    </div>
                    <p>{{errores['servicios']}}</p>
                    <div class="producto-row">
                    <!--<button type="" @click="addproducto">+</button>-->
                    <v-select
                    :options="servicios.data?.data??[]"
                    :key="servicios.data?.data?.length"
                    :calculate-position=" withPopper"
                            append-to-body
                    @option:selected ='(selectedOption:any)=>cosaseleccionada(selectedOption)'
                    :getOptionLabel="(object:any)=>object.nombre"
                    placeholder="Añadir un nuevo servicio"
                    />
                    </div>
                    <div v-for="servicewrapper in consultaobject.servicios">
                    <p>{{servicewrapper.servicio.nombre}}</p>
                        <p>Detalles del servicio</p> 
                        <button type="button" style="background-color:red; padding:4px;" @click="eliminarservicio(servicewrapper)">eliminar xd</button>
                        <p> {{ errores[`${servicewrapper.servicio_id} detalles_servicio`]}}</p>
                        <textarea rows="2" cols="64" v-model=servicewrapper.detalles_servicio></textarea>
                        <div>
                            <div>
                            <v-select
                            :key="servicewrapper?.productList.length"
                            :options="servicewrapper?.productList??[]"
                            :getOptionLabel="(options:any)=>options.nombre"
                            placeholder="Añadir un nuevo producto"
                            :calculate-position=" withPopper"
                            append-to-body
                            @option:selected="(producto:any)=>añadirProducto(producto,servicewrapper)"
                            />
                            </div>
                            <div v-for="producto in servicewrapper.productos" class="cita-final-wrapper productos">
                           <p style="width:300px;">{{`${servicewrapper.servicio_id} tipo_venta  ${producto.producto_id}`}}</p>
                           <button type="button" style="background-color:red; padding:4px;" @click="eliminarproducto(producto,servicewrapper)">eliminar xd</button>
                            <p>Producto: {{producto.producto.nombre}}</p>
                                <p>Cantidad usada</p>
                                <p>{{errores[`${servicewrapper.servicio_id} cantidad_usada ${producto.producto_id}`]}}</p>
                                <input type="text" name=""   v-model="producto.cantidad" placeholder="0"   @input="calcularSubtotal(producto,servicewrapper)">
                                <p>Tipo de venta</p>
                                <p>{{errores[`${servicewrapper.servicio_id} tipo_venta ${producto.producto_id}`]}}</p>
                                <v-select
                                :options="['Total','Fraccionado']"
                                :searchable="false"
                                :calculate-position=" withPopper"
                                append-to-body
                                @option:selected="calcularSubtotal(producto,servicewrapper)" 
                                v-model="producto.tipo_venta"
                                placeholder="Seleccione un tipo"
                                /> <!--cambiar coso ese de medidaRule-->
                                <p>subtotal</p>
                                <p>{{producto.subtotal}}</p>
                            </div>
                        </div>
                    <div clasS="cita-final-wrapper servicio">
                            <div>
                                <p>Precio del servicio</p>
                                <p>{{errores[`${servicewrapper.servicio_id} precio_Servicio`]}}</p>
                                <input type="" name=""  v-model="servicewrapper.precio_Servicio" @input="TotalProductos(servicewrapper)">
                            </div>
                            <div>
                                <p>Total Producto</p>
                                <p>{{servicewrapper.precio_producto}}</p>
                            </div>
                            <div>
                                <p>Total</p>
                                <p>{{servicewrapper.total}}</p>
                            </div>
                    </div>
                    </div>
                    <div>
                       <p>{{consultaobject.total_servicios}}</p>
                       <p>{{consultaobject.total_producto}}</p>
                       <p>{{consultaobject.total}}</p>
                    </div>
                    <div>
                        <button type="submit" @click="enviarDatos">Enviar</button>
                        <button type="button" @click="emit('cerrar')">Cancelar</button>
                    </div>

                </form>
            </div>
        </div>
    </template>

    <style scoped>
        :deep(.vs__dropdown-toggle) {
            width:200px;
    background-color: #F5EBE0;
    border: 0.5px solid #D4B8A0;
    border-radius: 8px;
    padding: 4px 8px;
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
    :depp(.vs_no-options){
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
        }
        .productos{
            background-color:gray;
        }
        .servicio{
            background-color:blue;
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
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%,-50%);
            background-color: #F9F5F0;
            padding: 10px 20px;
            overflow-y:auto;
            max-height:80dvh;
        }
    </style>