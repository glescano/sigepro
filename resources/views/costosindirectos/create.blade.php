@extends("layout")
@section("title", "Costos Indirectos")
@section("contenido")
<h1>Alta de Costos Indirectos</h1>

<form method="post" action="<?php echo route('costos-indirectos.store'); ?>">
    @csrf
    <div class="mb-3">
        <label for="nombre">Descripci&oacute;n:</label>
        <input type="text" id="nombre" name="nombre" placeholder="Descripción" value=""/>
    </div>

    <div class="mb-3">    
        <label for="monto">Monto:</label>
        <input type="number" id="monto" name="monto" placeholder="Monto" value="" min="0" max="1000000"/>    
    </div>

    <div class="mb-3">
        <input type="submit" value="Agregar Costo Indirecto" class="btn btn-primary"/>
    </div>
</form>
@endsection

