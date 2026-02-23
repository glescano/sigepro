@extends("layout")
@section("title", "Alta de tipos de manos de obra")
@section("contenido")
<h1>Alta de Tipos de Manos de Obra</h1>
<form method="post" action="{{route('manos-obra.store')}}">
    @csrf
    <label for="nombre">Nombre del Tipo de Mano de Obra:</label><br/>
    <input type="text" id="nombre" name="nombre" placeholder="Nombre del Producto" value=""/><br/>
    <label for="precio">Precio por Hora:</label><br/>
    <input type="number" id="precio" name="precio" placeholder="Precio" value="" min="10" max="200000"/><br/>

    <input type="submit" value="Agregar Tpo de Mano de Obra"/>
</form>
@endsection

