@extends("layout")

@section("title", "Edición de Productos")

@section("contenido")
<h1>Edici&oacute;n de Productos</h1>
<form method="post" action="<?php echo route('productos.update', ['producto' => $producto->id]); ?>">
    @csrf
    @method("put")
    <div class="mb-3">
        <label for="nombre" class="form-label">Producto:</label><br/>
        <input type="text" class="form-control" id="nombre" name="nombre" placeholder="Nombre del Producto" value="<?php echo old('nombre') !== null ? old('nombre') : $producto->nombre; ?>"/><br/>
    </div>
    <div class="mb-3">
        <label for="porcentaje_rentabilidad" class="form-label">Porcentaje de Rentabilidad:</label>
        <input type="number" class="form-control" id="porcentaje_rentabilidad" name="porcentaje_rentabilidad" placeholder="Porcentaje de rentabilidad" value="{{old('porcentaje_rentabilidad') ? old('porcentaje_rentabilidad') : $producto->porcentaje_rentabilidad}}" min="0" max="100"/>
    </div>
    <div class="mb-3">
        <label for="porcentaje_costo_indirecto" class="form-label">Porcentaje del Costo Indirecto:</label>
        <input type="number" class="form-control" id="porcentaje_costo_indirecto" name="porcentaje_costo_indirecto" placeholder="Porcentaje del costo indirecto" value="{{old('porcentaje_costo_indirecto') ? old('porcentaje_costo_indirecto') : $producto->porcentaje_costo_indirecto}}" min="0" max="100"/>
    </div>
    <div class="mb-3">
        <label for="sobreescribe_precio" class="form-label">Sobreescribir Precio:</label>
        <input type="checkbox" class="form-check-input" id="sobreescribe_precio" name="sobreescribe_precio" {{old("sobreescribe_precio") ? "checked" : ($producto->sobreescribe_precio == 1 ? "checked" : "")}} 
            onclick="desactivarEscrituraPrecio()"/>
    </div>
    <div class="mb-3">
        <label for="precio" class="form-label">Precio:</label><br/>
        <input type="number" class="form-control" id="precio" name="precio" placeholder="Precio" min="10" max="200000" value="<?php echo old('precio') !== null ? old('precio') : $producto->precio; ?>"/><br/>
    </div>

    <div class="mb-3">
        <input type="submit" class="btn btn-primary" value="Actualizar Producto"/>
    </div>


</form>
@endsection
@section("footer")
@parent
<script type="text/javascript">
    function desactivarEscrituraPrecio() {
        const inputPrecio = document.getElementById("precio");
        if (document.querySelector("input[name='sobreescribe_precio']:checked") === null) {    
            inputPrecio.setAttribute("disabled", true);
        } else {
            inputPrecio.removeAttribute("disabled");
        }

    }
    desactivarEscrituraPrecio();
</script>
@endsection