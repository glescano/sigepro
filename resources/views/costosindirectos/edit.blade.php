@extends("layout")
@section("title", "Edición de costos indirectos")
@section("contenido")
<h1>Edici&oacute;n de Costos Indirectos</h1>
<form method="post" action="{{route('costos-indirectos.update', ['costos_indirecto' => $costoIndirecto->id])}}">
    @csrf
    @method("put")
    <div class="mb-3">
        <label for="nombre">Descripci&oacute;n:</label>
        <input type="text" id="nombre" name="nombre" placeholder="Descripción" value="{{old('nombre') !== null ? old('nombre') : $costoIndirecto->nombre}}"/>
    </div>
    <div class="mb-3">
        <label for="monto">Monto:</label>
        <input type="number" id="monto" name="monto" placeholder="Monto" min="0" max="6000000" value="{{old('monto') !== null ? old('monto') : $costoIndirecto->monto}}"/>
    </div>

    <div class="mb-3">
        <input type="submit" value="Actualizar Costo Indirecto" class="btn btn-primary"/>
    </div>
</form>
@endsection

