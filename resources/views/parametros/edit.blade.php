@extends("layout")
@section("title", "Edición de Parámetros")
@section("contenido")
<h1>Edici&oacute;n de Parámetros</h1>
<form method="post" action="{{ route('parametros.update', ['parametro' => $parametro->id])}}">
    @csrf
    @method("put")
    <label for="nombre">Nombre del parametro:</label><br/>
    <input type="text" id="nombre" name="nombre" placeholder="Nombre del Parametro" value="{{old('nombre') !== null ? old('nombre') : $parametro->nombre}}"/><br/>
    <label for="valor">Valor:</label><br/>
    <input type="number" id="valor" name="valor" placeholder="Valor" min="10" max="200000" value="{{old('precio') !== null ? old('precio') : $parametro->valor}}"/><br/>

    <input type="submit" value="Actualizar Parametro"/>
</form>
@endsection

