@extends("layout")
@section("title", "Alta de Productos")
@section("contenido")
<h1>Alta de Productos</h1>
<form method="post" action="{{route('productos.store')}}">
    @csrf
    <div class="mb-3">
        <label for="nombre" class="form-label">Nombre:</label>
        <input type="text" class="form-control" id="nombre" name="nombre" placeholder="Nombre del Producto" value=""/>
    </div>
    <div class="mb-3">
        <label for="porcentaje_rentabilidad" class="form-label">Porcentaje de Rentabilidad:</label>
        <input type="number" class="form-control" id="porcentaje_rentabilidad" name="porcentaje_rentabilidad" placeholder="Porcentaje de rentabilidad" value="" min="0" max="100"/>
    </div>
    <div class="mb-3">
        <label for="porcentaje_costo_indirecto" class="form-label">Porcentaje del Costo Indirecto:</label>
        <input type="number" class="form-control" id="porcentaje_costo_indirecto" name="porcentaje_costo_indirecto" placeholder="Porcentaje del costo indirecto" value="" min="0" max="100"/>
    </div>
    <div class="mb-3">
        <label for="sobreescribe_precio" class="form-label">Sobreescribir Precio:</label>
        <input type="checkbox" class="form-check-input" id="sobreescribe_precio" name="sobreescribe_precio" onclick="desactivarEscrituraPrecio()"/>
    </div>
    <div class="mb-3">
        <label for="precio" class="form-label">Precio:</label>
        <input type="number" class="form-control" id="precio" name="precio" placeholder="Precio" value="" min="10" max="200000"/>
    </div>
    <div class="mb-3">
        <input type="submit" class="btn btn-primary" value="Agregar Producto"/>
    </div>

</form>
@endsection
@section("footer")
@parent
<script type="text/javascript">
    function desactivarEscrituraPrecio() {
        const inputPrecio = document.getElementById("precio");
        if (document.querySelector("input[name='sobreescribe_precio']:checked")===null) {    
            inputPrecio.setAttribute("disabled", true);
        } else {
            inputPrecio.removeAttribute("disabled");
        }

    }
    
    desactivarEscrituraPrecio();
</script>
@endsection

