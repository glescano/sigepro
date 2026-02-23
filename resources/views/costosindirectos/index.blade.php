@extends("layout")
@section("title", "Costos Indirectos")
@section("contenido")
<h1>Costos Indirectos</h1>

<form method="get" action="{{route('costos-indirectos.create')}}">
    @csrf
    <input type="submit" value="Agregar Costo Indirecto" class="btn btn-primary"/>
</form>        
<br/>

@if(count($costosIndirectos) > 0)
<table class="table table-striped">
    <thead>
        <tr>
            <th>Costo Indirecto</th>
            <th>Monto</th>
            <th></th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        @foreach($costosIndirectos as $costo)
        <tr>
            <td>{{$costo->nombre}}</td>
            <td>{{$costo->monto}}</td>
            <td>
                <a href="{{route('costos-indirectos.edit', 
            ['costos_indirecto' => $costo->id])}}" class="btn btn-secondary">Editar</a>
            </td>
            <td>
                <form method="post" action="{{route('costos-indirectos.destroy', 
                                        ['costos_indirecto' => $costo->id])}}">                                    
                    @csrf
                    @method("delete")
                    <input type="submit" value="Eliminar" class="btn btn-danger" onclick="return confirm('Confirme que desea eliminar.')"/>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@else
<p>No hay costos indirectos cargados.</p>
@endif
@endsection
