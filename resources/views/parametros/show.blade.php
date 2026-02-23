@extends("layout")
@section("title", "Parámetro")
@section("contenido")
<h1>Detalle Parámetro</h1>
<h2>{{ $parametroo->nombre}}</h2>
<p>Precio: {{$parametro->valor}}</p>
@endsection
