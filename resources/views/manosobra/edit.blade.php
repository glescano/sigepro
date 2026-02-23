@extends("layout")
@section("title", "Edición de tipos de manos de obra")
@section("contenido")
<h1>Edici&oacute;n de Tipos de Manos de Obra</h1>
<form method="post" action="{{ route('manos-obra.update', ['manos_obra' => $manoobra->id])}}">
    @csrf
    @method("put")
    <label for="nombre">Nombre del Tipo de Mano de Obra:</label><br/>
    <input type="text" id="nombre" name="nombre" placeholder="Nombre del Producto" value="{{old('nombre') !== null ? old('nombre') : $manoobra->nombre}}"/><br/>
    <label for="precio">Precio por Hora:</label><br/>
    <input type="number" id="precio" name="precio" placeholder="Precio" min="10" max="200000" value="{{old('precio') !== null ? old('precio') : $manoobra->precio_hora}}"/><br/>

    <input type="submit" value="Actualizar Tipo de Mano de Obra"/>
</form>
@endsection

