@extends("layout")
@section("title", "Edición de Asociación de Manos de obra")
@section("contenido")
<h1>Edici&oacute;n de Asociación de Manos de Obra</h1>
<h2>{{$producto->nombre}}</h2>
<form method="post" action="{{route('productos-manoobra.update', ['productos_manoobra' => $productoManoObra->id])}}">
    @csrf
    @method("put")
    <label for="nombre">Mano de Obra:</label><br/>
    <input type="text" id="nombre" name="nombre" value="{{ $manoObra->nombre}}" readonly="readonly"/><br/>
    <label for="minutos">Minutos:</label><br/>
    <input type="number" id="minutos" name="minutos" placeholder="Minutos" min="10" max="200000" value="{{old('minutos') !== null ? old('minutos') : $productoManoObra->minutos}}"/><br/>

    <input type="submit" value="Actualizar Asociación"/>
</form>
@endsection

