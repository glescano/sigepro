@extends("layout")
@section("title", "Alta de parametros")
@section("contenido")
<h1>Alta de Parámetros</h1>
<form method="post" action="{{route('parametros.store')}}">
    @csrf
    <label for="nombre">Nombre del parámetro:</label><br/>
    <input type="text" id="nombre" name="nombre" placeholder="Nombre del Parámetro" value=""/><br/>
    <label for="valor">Valor:</label><br/>
    <input type="number" id="valor" name="valor" placeholder="Valor" value="" min="10" max="200000"/><br/>

    <input type="submit" value="Agregar Parámetro"/>
</form>
@endsection

