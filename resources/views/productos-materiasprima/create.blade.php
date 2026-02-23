@extends("layout")
@section("title", "Asociación de materias primas")
@section("contenido")
<h1>Asociación de Materias Primas a Producto</h1>
<h2><?php echo $producto->nombre; ?></h2>
<form method="post" action="<?php echo route('productos-materiaprima.store'); ?>">
    @csrf
    <label for="materiaPrima">Materia Prima:</label><br/>
    <select id="materiaPrima" name="materiaPrima">
        <option value="0">Seleccione una materia prima</option>
        @foreach($materiasPrimas as $mp)
        <option value="{{ $mp->id}}">{{$mp->nombre}}</option>
        @endforeach
    </select>
    <label for="cantidad">Cantidad:</label><br/>
    <input type="number" id="cantidad" name="cantidad" placeholder="Cantidad" value="" min="1" max="200"/><br/>

    <input type="hidden" id="idProducto" name="idProducto" value="<?php echo $producto->id; ?>"/>
    <input type="submit" value="Asociar Materia Prima"/>
</form>
@endsection

