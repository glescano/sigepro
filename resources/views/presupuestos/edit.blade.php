@extends("layout")
@section("title", "Edición de Presupuestos")
@section("contenido")
<h1>Edici&oacute;n de Presupuesto</h1>
<form method="post" action="<?php echo route('presupuestos.update', ['presupuesto' => $presupuesto->id]); ?>">
    @csrf
    @method("put")
    <div class="mb-3">
        <label class="form-label">Cliente:</label>   
        <input type="text" value="{{$cliente->apellido}}, {{$cliente->nombre}}" disabled/>
        <input type="hidden" name="cliente" value="{{$cliente->id}}"/>
    </div>
    <div class="mb-3">
        <label for="producto" class="form-label">Producto:</label>        
        <select id="producto" name="producto" class="form-select form-select-lg mb-3 js-example-basic-single">
            @foreach($productos as $producto)
            <option value="{{$producto->id}}">{{$producto->nombre}}</option>
            @endforeach            
        </select>
    </div>
    <div class="mb-3">
        <label for="cantidad" class="form-label">Cantidad:</label>
        <input type="number" min="1" max="1000" name="cantidad" id="cantidad" placeholder="Introduzca la cantidad" class="form-control" onChange="actualizarMonto()"/>        
    </div>
    <div class="mb-3">
        <label for="monto" class="form-label">Monto:</label>
        <input type="text" name="monto" id="monto" class="form-control" disabled/>        
    </div>
    <div class="mb-3">
        <input type="button" class="btn btn-primary" value="Agregar al Presupuesto" onclick="agregarProductoPresupuesto()"/>        
    </div>

    <template id="filaEjemplo">
        <tr>
            <td class="nombre-producto"></td>
            <td class="cantidad-producto"></td>
            <td class="monto-producto"></td>
            <td>
                <input type="button" name="btnEliminar" value="Eliminar""/>
            </td>
            <td>
                <input type="hidden" name="hdnId[]"/>
                <input type="hidden" name="hdnCantidad[]"/>
                <input type="hidden" name="hdnMonto[]"/>
            </td>
        </tr>
    </template>

    <template id="filaVacia">
        <tr id="leyendaPresupuestoVacio">
            <td colspan="5">A&uacute;n no se añadieron productos al presupuesto.</td>
        </tr>
    </template>

    <table class="table">
        <thead>
        <th scope="col">Producto</th>
        <th scope="col">Cantidad</th>
        <th scope="col">Monto</th>
        <th scope="col"></th>
        <th scope="col"></th>
        </thead>
        <tbody name="presupuesto">
            @if(count($productosPresupuesto)== 0)
            <tr id="leyendaPresupuestoVacio">
                <td colspan="5">A&uacute;n no se añadieron productos al presupuesto.</td>
            </tr>
            @else
            @foreach($productosPresupuesto as $prod)
            <tr id="fila-{{$prod->id}}">
                <td class="nombre-producto">{{$prod->nombre}}</td>
                <td class="cantidad-producto">{{$prod->cantidad}}</td>
                <td class="monto-producto">{{$prod->monto}}</td>
                <td>
                    <input type="button" name="btnEliminar" value="Eliminar" data-idProd="{{$prod->id}}"/>
                </td>
                <td>
                    <!--<input type="hidden" name="hdnId[]" value="{{$prod->id}}"/>
                    <input type="hidden" name="hdnCantidad[]" value="{{$prod->cantidad}}"/>
                    <input type="hidden" name="hdnMonto[]" value="{{$prod->monto}}"/>-->
                </td>
            </tr>
            @endforeach
            @endif
        </tbody>
    </table>

   <input type="hidden" id="eliminados" name="eliminados" value=""/>

    <div class="mb-3">
        <input type="submit" class="btn btn-primary" value="Guardar Presupuesto"/>
    </div>
</form>
@endsection
@section("footer")
@parent
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>
<script>
            $(document).ready(function () {
                $('.js-example-basic-single').select2();
                //const eBtnEliminar = document.querySelector("input[name='btnEliminar']");
                const botonesEliminar = document.getElementsByName("btnEliminar");
                botonesEliminar.forEach(function (btn) {
                    btn.addEventListener("click", function (e) {
                        e.preventDefault();
                        const filaEliminar = document.getElementById("fila-" + e.target.getAttribute("data-idProd"));
                        document.getElementById("eliminados").value = 
                                (document.getElementById("eliminados").value.trim().length === 0) ? e.target.getAttribute("data-idProd") :
                                document.getElementById("eliminados").value + "," + e.target.getAttribute("data-idProd");
                        filaEliminar.parentNode.removeChild(filaEliminar);
                        const tabla = document.getElementsByName("presupuesto")[0];
                        const registros = tabla.getElementsByTagName("tr");
                        if (registros.length < 1) {
                            const filaVacia = document.getElementById("filaVacia").content.cloneNode(true);
                            tabla.appendChild(filaVacia);
                        }

                    });
                });
            });

            const productos = @json($productos);
            const param = @json($param);
            const totalCI = @json($totalCI);
            
            function actualizarMonto() {
                const producto = document.getElementById("producto");
                const productoElegido = producto.options[producto.selectedIndex];
                const monto = document.getElementById("monto");
                
                $.ajax({
                    url: '{{ route("productos-manoobra.getTotalHoras") }}',
                    type: 'POST',
                    data: {
                        idProd: productoElegido.value, // Data to send to the controller
                        _token: $('meta[name="csrf-token"]').attr('content') // CSRF token
                    },
                    success: function (response) {          
                        let aux = 0;
                        prodSeleccionado = productos.find(prod => prod.id === parseInt(productoElegido.value));
                        aux = prodSeleccionado.precio * document.getElementById("cantidad").value;
                        // se le suma la rentabilidad del producto
                        aux = aux * (1 + parseFloat(prodSeleccionado.porcentaje_rentabilidad)/100);                        
                        tasacif = parseFloat(totalCI)/parseInt(param.valor);                               
                        // se le suma el costo indirecto
                        aux = aux + (tasacif * parseFloat(response.data));  
                        monto.value = aux;
                    },
                    error: function (xhr, status, error) {
                        // Handle the error response
                        console.error(xhr.responseText);
                    }
                });
                                
            }

            function agregarProductoPresupuesto() {
                const selectorProducto = document.getElementById('producto');
                const nombreProducto = selectorProducto.options[selectorProducto.selectedIndex].text;
                const idProducto = selectorProducto.options[selectorProducto.selectedIndex].value;
                const cantidad = document.getElementById("cantidad").value;
                const monto = document.getElementById("monto").value;
                const tabla = document.getElementsByName("presupuesto")[0];
                const registros = tabla.getElementsByTagName("tr");
                const estaLeyenda = registros[0].hasAttribute("id");
                if (registros.length > 0 && estaLeyenda) {
                    const contenido = registros[0].getAttribute("id");
                    if (contenido === "leyendaPresupuestoVacio")
                        //registros[0].style.display = "none";
                        registros[0].parentNode.removeChild(registros[0]);
                }

                const filaAux = document.getElementById("filaEjemplo").content.cloneNode(true);
                filaAux.querySelector("tr").setAttribute("id", "fila-" + idProducto);
                filaAux.querySelector(".nombre-producto").textContent = nombreProducto;
                filaAux.querySelector(".cantidad-producto").textContent = cantidad;
                filaAux.querySelector(".monto-producto").textContent = monto;
                const eBtnEliminar = filaAux.querySelector("input[name='btnEliminar']");
                eBtnEliminar.setAttribute("data-idProd", idProducto);
                filaAux.querySelector("input[name='hdnId[]']").value = idProducto;
                filaAux.querySelector("input[name='hdnCantidad[]']").value = cantidad;
                filaAux.querySelector("input[name='hdnMonto[]']").value = monto;
                eBtnEliminar.addEventListener("click", function (e) {
                    e.preventDefault();
                    const filaEliminar = document.getElementById("fila-" + idProducto);
                    filaEliminar.parentNode.removeChild(filaEliminar);
                    const tabla = document.getElementsByName("presupuesto")[0];
                    const registros = tabla.getElementsByTagName("tr");
                    console.log(registros);
                    if (registros.length < 1) {
                        const filaVacia = document.getElementById("filaVacia").content.cloneNode(true);
                        tabla.appendChild(filaVacia);
                    }

                });
                tabla.appendChild(filaAux);
            }

</script>
@endsection

