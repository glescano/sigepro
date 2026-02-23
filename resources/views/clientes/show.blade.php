@extends("layout")
@section("title", "Clientes")
@section("contenido")
<h1>Detalle de Cliente</h1>
<h2>{{$cliente->apellido}}, {{$cliente->nombre}}</h2>
<p>Tel&eacute;fono: {{$cliente->telefono}}<br/>Email: {{$cliente->email}}</p>
@endsection
