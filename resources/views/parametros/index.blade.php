@extends("layout")
@section("title", "Parámetros")

@section("contenido")
<h1>Parámetros</h1>
<form method="get" action="{{route('parametros.create')}}">
    @csrf
    <input type="submit" value="Agregar Parámetro" class="btn btn-primary"/>
</form>        
<br/>
@if(count($parametros) > 0)
<table class="table table-striped">
    <thead>
        <tr>
            <th scope="col">Parámetro</th>
            <th scope="col">Valor</th>
            <th scope="col"></th>
            <th scope="col"></th>
            <th scope="col"></th>
        </tr>
    </thead>
    <tbody>
        @foreach($parametros as $p)
        <tr scope="row">
            <td>{{$p->nombre}}</td>
            <td>{{$p->valor}}</td>
            <td>
                <a href="{{ route('parametros.show',
                        ['parametro' => $p->id]);}}" class="btn btn-secondary">Ver</a>
            </td>
            <td>
                <a href="{{ route('parametros.edit',
                        ['parametro' => $p->id])}}" class="btn btn-secondary">Editar</a>
            </td>
            <td>
                <form method="post" action="{{ route('parametros.destroy',
                        ['parametro' => $p->id])}}">                                    
                    @csrf
                    @method("delete")
                    <input type="submit" class="btn btn-danger" value="Eliminar" onclick="return confirm('Confirme que desea eliminar.')"/>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@else
<p>No hay parametros disponibles.</p>
@endif
@endsection
@section("footer")
@parent
<script type='text/javascript' src='../../js/primerjs.js'></script>
@endsection

