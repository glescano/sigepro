@extends("layout")
@section("title", "Materias Primas Asociadas al Producto")
@section("contenido")
<h1>Materias Primas Asociadas al Producto</h1>
<h2><?php echo $producto->nombre; ?></h2>

<form method="get" action="<?php
echo route('productos-materiaprima.createWithProduct',
        ["productos_materiaprima" => $producto->id]);
?>">
    @csrf
    <input type="submit" value="Asociar Materia Prima"/>
</form>        

<br/>

@if(count($materiasPrima) > 0)
<table>
    <thead>
        <tr>
            <th>Materia Prima</th>
            <th>Cantidad</th>
            <th>Precio</th>
            <th></th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        @foreach($materiasPrima as $mp)
        <tr>
            <td>{{$mp->nombre}}</td>
            <td>{{$mp->cantidad}}</td>
            <td>{{$mp->precio}}</td>
            <td>
                <a href="{{ route('productos-materiaprima.edit',
                        ['productos_materiaprima' => $mp->id]);
                   }}" style="display: block;">Editar</a>
            </td>
            <td>
                <form method="post" action="{{ route('productos-materiaprima.destroy',
                        ['productos_materiaprima' => $mp->id]);}}">                                    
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
<p>No hay materias primas asociadas al producto.</p>
@endif
@endsection

