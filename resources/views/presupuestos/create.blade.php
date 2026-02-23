@extends("layout")
@section("title", "Alta de presupuestos")
@section("contenido")
<h1>Nuevo Presupuesto</h1>
<form method="post" action="<?php echo route('presupuestos.store'); ?>">
    @csrf
    <div class="mb-3">
        <label for="cliente" class="form-label">Cliente:</label>        
        <select id="cliente" name="cliente" class="form-select form-select-lg mb-3 js-example-basic-single">
            @foreach($clientes as $cliente)
            <option value="{{$cliente->id}}">{{$cliente->apellido}}, {{$cliente->nombre}}</option>
            @endforeach            
        </select>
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

    <table class="table">
        <thead>
        <th scope="col">Producto</th>
        <th scope="col">Cantidad</th>
        <th scope="col">Monto</th>
        <th scope="col"></th>
        <th scope="col"></th>
        </thead>
        <tbody name="presupuesto">
            <tr id="leyendaPresupuestoVacio">
                <td colspan="5">A&uacute;n no se añadieron productos al presupuesto.</td>
            </tr>
        </tbody>
    </table>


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


                // Falta actualizar con el margen de ganancia y los costos indirectos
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
                    registros[0].style.display = "none";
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
                    if (registros.length < 1) {
                        document.getElementById("leyendaPresupuestoVacio").style.display = "block";
                    }

                });

                tabla.appendChild(filaAux);

            }

</script>
@endsection

