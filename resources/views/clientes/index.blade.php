@extends("layout")
@section("title", "Clientes")
@section("contenido")
<h1>Clientes</h1>

<form method="get" action="{{route('clientes.create')}}">
    @csrf
    <input type="submit" value="Clientes" class="btn btn-primary"/>
</form>        
<br/>

@if(count($clientes) > 0)
<table class="table table-striped">
    <thead>
        <tr>
            <th scope="col">Apellido y Nombre</th>
            <th scope="col">Tel&eacute;fono</th>
            <th scope="col">Email</th>
            <th scope="col"></th>
            <th scope="col"></th>
            <th scope="col"></th>
        </tr>
    </thead>
    <tbody>
        @foreach($clientes as $cliente)
        <tr>
            <td>{{$cliente->apellido}}, {{$cliente->nombre}}</td>
            <td>{{$cliente->telefono}}</td>
            <td>{{$cliente->email}}</td>
            <td>
                <a href="{{route('clientes.show', 
                                        ['cliente' => $cliente->id])}}" class="btn btn-secondary">Ver</a>
            </td>
            <td>
                <a href="{{route('clientes.edit', 
            ['cliente' => $cliente->id])}}" class="btn btn-secondary">Editar</a>
            </td>
            <td>
                <form method="post" action="{{route('clientes.destroy', 
                                        ['cliente' => $cliente->id])}}">                                    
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
<p>No existen clientes.</p>
@endif
@endsection
