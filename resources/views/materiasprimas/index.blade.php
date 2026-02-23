@extends("layout")
@section("title", "Materias Primas")
@section("contenido")
<h1>Materias Primas</h1>

<form method="get" action="{{route('materias-primas.create')}}">
    @csrf
    <input type="submit" value="Agregar Materia Prima" class="btn btn-primary"/>
</form>        
<br/>

@if(count($materiasPrimas) > 0)
<table class="table table-striped">
    <thead>
        <tr>
            <th>Materia Prima</th>
            <th>Precio</th>
            <th>Precio Unitario</th>
            <th></th>
            <th></th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        @foreach($materiasPrimas as $matPrim)
        <tr>
            <td>{{ $matPrim->nombre }}</td>
            <td>{{$matPrim->precio_total}}</td>
            <td>{{$matPrim->precio_unitario}}</td>
            <td>
                <a href="{{route('materias-primas.show', 
                                        ['materias_prima' => $matPrim->id])}}" class="btn btn-secondary">Ver</a>
            </td>
            <td>
                <a href="{{route('materias-primas.edit', 
            ['materias_prima' => $matPrim->id])}}" class="btn btn-secondary">Editar</a>
            </td>
            <td>
                <form method="post" action="{{route('materias-primas.destroy', 
                                        ['materias_prima' => $matPrim->id])}}">                                    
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
<p>No hay materias primas disponibles.</p>
@endif
@endsection
