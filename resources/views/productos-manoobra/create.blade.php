@extends("layout")
@section("title", "Asociación de Manos de Obra a Producto")
@section("contenido")
<h1>Asociación de Manos de Obra a Producto</h1>
<h2>{{$producto->nombre}}></h2>
<form method="post" action="{{route('productos-manoobra.store')}}">
    @csrf
    <label for="manoObra">Mano de Obra:</label><br/>
    <select id="manoObra" name="manoObra">
        <option value="0">Seleccione una mano de obra</option>
        @foreach($manosObra as $mo)
        <option value="{{$mo->id}}">{{$mo->nombre}}</option>
        @endforeach
    </select>
    <label for="precio">Minutos:</label><br/>
    <input type="number" id="minutos" name="minutos" placeholder="Minutos" value="" min="10" max="200000"/><br/>

    <input type="hidden" id="idProducto" name="idProducto" value="{{$producto->id}}"/>
    <input type="submit" value="Asociar Mano de Obra"/>
</form>
@endsection

