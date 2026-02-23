@extends("layout")
@section("title", "Manos de Obra")

@section("contenido")
<h1>Manos de Obra 1</h1>
<form method="get" action="{{route('manos-obra.create')}}">
    @csrf
    <input type="submit" value="Agregar Mano de Obra" class="btn btn-primary"/>
</form>        
<br/>
@if(count($manosobra) > 0)
<table class="table table-striped">
    <thead>
        <tr>
            <th scope="col">Mano de Obra</th>
            <th scope="col">Precio por Hora</th>
            <th scope="col"></th>
            <th scope="col"></th>
            <th scope="col"></th>
        </tr>
    </thead>
    <tbody>
        @foreach($manosobra as $mo)
        <tr scope="row">
            <td>{{$mo->nombre}}</td>
            <td>{{$mo->precio_hora}}</td>
            <td>
                <a href="{{ route('manos-obra.show',
                        ['manos_obra' => $mo->id]);}}" class="btn btn-secondary">Ver</a>
            </td>
            <td>
                <a href="{{ route('manos-obra.edit',
                        ['manos_obra' => $mo->id])}}" class="btn btn-secondary">Editar</a>
            </td>
            <td>
                <form method="post" action="{{ route('manos-obra.destroy',
                        ['manos_obra' => $mo->id])}}">                                    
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
<p>No hay manos de obra disponibles.</p>
@endif
@endsection
@section("footer")
@parent
<script type='text/javascript' src='../../js/primerjs.js'></script>
@endsection

