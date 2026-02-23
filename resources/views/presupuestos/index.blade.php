@extends("layout")
@section("title", "Presupuestos")
@section("contenido")
<h1>Presupuestos</h1>
<form method="get" action="{{route('presupuestos.create')}}">
    @csrf
    <input type="submit" value="Crear Presupuesto" class="btn btn-primary"/>
</form>        
<br/>

@if(count($presupuestos) > 0)
<table class="table table-striped">
    <thead>
        <tr>
            <th scope="col">Fecha</th>
            <th scope="col">Cliente</th>
            <th scope="col"></th>
            <th scope="col"></th>
            <th scope="col"></th>
        </tr>
    </thead>
    <tbody>
        @foreach($presupuestos as $presupuesto)
        <tr>
            <td>{{$presupuesto->fecha}}</td>
            <td>{{$presupuesto->apellido}}, {{$presupuesto->nombre}}</td>
            <td>
                <a href="{{route('presupuestos.show', 
                                        ['presupuesto' => $presupuesto->id])}}" class="btn btn-secondary">Ver</a>
            </td>
            <td>
                <a href="{{route('presupuestos.edit', 
            ['presupuesto' => $presupuesto->id])}}" class="btn btn-secondary">Editar</a>
            </td>
            <td>
                <form method="post" action="{{route('presupuestos.destroy', 
                                        ['presupuesto' => $presupuesto->id])}}">                                    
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
<p>No existen presupuestos.</p>
@endif
@endsection
