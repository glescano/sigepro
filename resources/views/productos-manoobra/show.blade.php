@extends("layout")
@section("title", "Manos de Obra Asociadas al Producto")
@section("contenido")
<h1>Manos de Obra Asociadas al Producto</h1>
<h2><?php echo $producto->nombre; ?></h2>

<form method="get" action="<?php
echo route('productos-manoobra.createWithProduct',
        ["productos_manoobra" => $producto->id]);
?>">
    @csrf
    <input type="submit" value="Asociar Mano de Obra"/>
</form>        
<br/>
@if(count($manosObra) > 0)
<table>
    <thead>
        <tr>
            <th>Mano de Obra</th>
            <th>Minutos</th>
            <th>Precio</th>
            <th></th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        @foreach($manosObra as $mo)
        <tr>
            <td>{{$mo->nombre}}</td>
            <td>{{$mo->minutos}}</td>
            <td>{{$mo->precio}}</td>
            <td>
                <a href="{{ route('productos-manoobra.edit',
                        ['productos_manoobra' => $mo->id]);}}" style="display: block;">Editar</a>
            </td>
            <td>
                <form method="post" action="{{ route('productos-manoobra.destroy',
                        ['productos_manoobra' => $mo->id])}}">                                    
                    @csrf
                    @method("delete")
                    <input type="submit" value="Eliminar" onclick="return confirm('Confirme que desea eliminar.')"/>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@else
<p>No hay manos de obra asociadas al producto.</p>
@endif
@endsection

