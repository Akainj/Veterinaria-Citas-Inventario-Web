    <script setup lang='ts'>
    import {ref,watch,reactive,watchEffect} from 'vue';
    import ServiceModal from '@/components/modals/ServiceModal.vue';
    import type {consultafinalInterface,ProductoWrapper,serviceWrapper} from '@/interfaces/CitaForm.ts';
    import vSelect from 'vue-select';
    import 'vue-select/dist/vue-select.css';
    import { createPopper } from '@popperjs/core'
    import {useCita} from '@/composables/useCita.ts';
    const props = defineProps<{
        cita:any
    }>();

    function withPopper(dropdownList, component, { width }) {
        dropdownList.style.width = width
        const popper = createPopper(component.$refs.toggle, dropdownList, {
            placement: 'top', 
            modifiers: [
                { name: 'offset', options: { offset: [0, -1] } }
            ]
        })
        return () => popper.destroy()
    }

    let arrayservicioselected=[];
    let arrayproductosselected =[];
    const cita = useCita();
    const dueño = ref<string>(props.cita.mascota.cliente.user.nombre);
    const mascota = ref<string>(props.cita.mascota.nombre);
    const animal = ref<string>(props.cita.mascota.raza.animal.perro)
    const raza = ref<string>(props.cita.mascota.raza.nombre)
    const descripcion_consulta = ref<string>(props.cita.consulta.descripcion_consulta);
    const indicaciones = ref<string>('');
    const tipocita = ref<string>(props.cita.tipo)
    console.log(props.cita.pre_diagnostico);
    const prediagnostico = ref<string>(props.cita.consulta.pre_diagnostico);
    const productos = ref<any>(cita.consultaProductos());
    const servicios = ref<any>(cita.consultaServicios());
    console.log(productos.data?.data)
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

    // consultaobject?.servicios.
    //  console.log(consultaobject);
    })


    /*
    watch(()=>consultaobject.servicios,(servicios)=>{
        servicios.forEach(servicio => {
            servicio.precio_producto = 0;
            servicio.productos.forEach(producto => {
                calcularSubtotal(producto)
            // servicio.precio_producto+=calcularSubtotal(producto)
            });
            console.log(servicio);
        });
        
    },{deep:true})
    */

    function calcularSubtotal(producto,servicio){
        console.log(producto);
        if(!producto.tipo_venta || !producto.cantidad_usada ||isNaN(producto.cantidad_usada)){
            producto.subtotal = 0
        };
        if(producto.tipo_venta == 'Total'){
            const subtotal = producto.cantidad_usada * producto.producto.precio_venta
            producto.subtotal = subtotal
        }
        else if(producto.tipo_venta == 'Fraccionado'){
            const subtotal = (producto.cantidad_usada / producto.producto.cantidad) *  producto.producto.precio_venta
            producto.subtotal = subtotal
        }else{
            producto.subtotal=0;
        }
        servicio.precio_producto = servicio.productos.reduce((sum,p)=>sum+p.subtotal,0)
        servicio.total = Number(servicio.precio_producto ) + Number(servicio.precio_Servicio);
    }
    //myserviceobject?.productos.push(myproductobject)
    //consultaobject?.servicios.push(myserviceobject)


    function addproducto(awa){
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
        console.log(consultaobject);
    }

    function TotalProductos(servicio){
        servicio.total = (Number(servicio.precio_Servicio) + Number(servicio.precio_producto));
    }

    function añadirProducto(product,servicio){
        const myproductobject = reactive<ProductoWrapper>({
            producto:product,
            producto_id:product.id,
            cantidad_usada:0,
            tipo_venta:"",
            subtotal:0
        }); 
        const index:number = servicio.productList.findIndex((p)=>{
            return p.id == product.id
        })
        servicio.productos.push(myproductobject);
        servicio.productList.splice(index,1);
        console.log(servicio.productList)
        /*productos.value.data = {
            data: productos.value.data.data,
            message: productos.value.data.message,
            error:productos.value.data.error
        }*/
    }
    function cosaseleccionada(awa){
        const index:number =  servicios.value.data.data.findIndex((element)=>{
            return element.id == awa.id
        })
        servicios.value.data.data.splice(index,1);
        const mynewarraylist = servicios.value.data.data;
        console.log(mynewarraylist)
        const mynewdata = {
            data: mynewarraylist,
            message: servicios.value.data.message,
            error:servicios.value.data.error
        }
        servicios.value.data = mynewdata;
        arrayservicioselected.push(awa)
        console.log(arrayservicioselected);
        addproducto(awa)
    }


    function medidaRule(medida,producto){
        console.log(producto);
        switch (medida) {
            case 'Total':
                
                break;
            case 'Fraccionado':
                
                break;   
            default:
                break;
        }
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
                        <p>{{descripcion}}</p>
                    </div>
                    <div>
                        <p>indicaciones</p>
                        <textarea rows="2" cols="60" v-model="indicaciones" class="description-text-tarea" :placeholder="'ingrese el diagnostico'"></textarea>
                    </div>
                    <div>
                        <p>prediagnostico</p>
                        <textarea rows="2" cols="60" v-model="prediagnostico" class="description-text-tarea" :placeholder="'ingrese el diagnostico'"></textarea>
                    </div>
                    <div>
                        <p>descripcion de la consulta</p>
                        <textarea rows="2" cols="60" v-model ="descripcion_consulta" class="description-text-tarea" :placeholder="'ingrese una descripcion breve de la consulta'"></textarea>
                    </div>
                <!-- <div v-for="producto in productos.data?.data">
                        <p>{{producto.nombre}}</p>
                    </div>-->

                    <!--<div v-for="servicio in servicios.data?.data">
                        <p>{{servicio.nombre}}</p>
                    </div>-->
                    <div class="producto-row">
                    <!--<button type="" @click="addproducto">+</button>-->
                    <v-select
                    :options="servicios.data?.data??[]"
                    :key="servicios.data?.data.length"
                    :calculate-position=" withPopper"
                            append-to-body
                    @option:selected ='(selectedOption)=>cosaseleccionada(selectedOption)'
                    :getOptionLabel="(object)=>object.nombre"
                    placeholder="Añadir un nuevo servicio"
                    />
                    </div>
                    <div v-for="servicewrapper in consultaobject.servicios">
                    <p>{{servicewrapper.servicio.nombre}}</p>
                        <p>Detalles del servicio</p>
                        <textarea rows="2" cols="64" v-model=servicewrapper.detalles_servicio></textarea>
                        <div>
                            <div>
                            <v-select
                            :key="servicewrapper?.productList.length"
                            :options="servicewrapper?.productList??[]"
                            :getOptionLabel="(options)=>options.nombre"
                            placeholder="Añadir un nuevo producto"
                            :calculate-position=" withPopper"
                            append-to-body
                            @option:selected="(producto)=>añadirProducto(producto,servicewrapper)"
                            />
                            </div>
                            <div v-for="producto in servicewrapper.productos" class="cita-final-wrapper productos">
                            <p>Producto: {{producto.producto.nombre}}</p>
                                <p>Cantidad usada</p>
                                <input type="text" name="" value="" pattern="[0-9]*" v-model="producto.cantidad_usada" placeholder="0"   @input="calcularSubtotal(producto,servicewrapper)">
                                <p>Tipo de venta</p>
                                <v-select
                                :options="['Total','Fraccionado']"
                                :searchable="false"
                                :calculate-position=" withPopper"
                                append-to-body
                                @option:selected="(medida)=>calcularSubtotal(producto,servicewrapper)" 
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
                                <input type="" name="" value="" v-model="servicewrapper.precio_Servicio" @input="TotalProductos(servicewrapper)">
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