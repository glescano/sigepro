@extends("layout")

@section("title", "Productos")

@section("contenido")
<h1>Productos</h1>

<form method="get" action="{{route('productos.create')}}">
    @csrf
    <input type="submit" value="Agregar Producto" class="btn btn-success"/>
</form>        
<br/>
@if (count($productos) > 0)
<table class="table table-striped">
    <thead>
        <tr>
            <th>Producto</th>
            <th>Precio</th>
            <th></th>
            <th></th>
            <th></th>
            <th></th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        @for($i = 0; $i < count($productos); $i++)
        <tr>
            <td>{{$productos[$i]->nombre}}</td>
            <td>{{$productos[$i]->precio}}</td>
            <td>
                <a href="{{route('productos.show',
                        ['producto' => $productos[$i]->id]);
                   }}" class="btn btn-secondary">Ver</a>
            </td>
            <td>
                <a href="{{ route('productos.edit',
                        ['producto' => $productos[$i]->id]);
                   }}" class="btn btn-secondary">Editar</a>
            </td>
            <td>
                <a href="{{ route('productos-manoobra.show',
                        ['productos_manoobra' => $productos[$i]->id]);
                   }}" class="btn btn-primary">Manos de Obra Asociadas</a></td>
            </td>
            <td>
                <a href="{{ route('productos-materiaprima.show',
                        ['productos_materiaprima' => $productos[$i]->id]);
                   }}" class="btn btn-primary">Materias Primas Asociadas</a></td>
            </td>
            <td>
                <form method="post" action="{{ route('productos.destroy',
                        ['producto' => $productos[$i]->id]);
                      }}">                                    
                    @csrf
                    @method("delete")
                    <input type="submit" class="btn btn-danger" value="Eliminar" onclick="return confirm('Confirme que desea eliminar.')"/>
                </form>
            </td>
        </tr>
        @endfor
    </tbody>
</table>
{{$productos->links()}}
@else
<p>No hay productos disponibles.</p>
@endif
@endsection