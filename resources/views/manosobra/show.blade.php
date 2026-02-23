@extends("layout")
@section("title", "Mano de Obra")
@section("contenido")
<h1>Detalle Mano de Obra</h1>
<h2>{{ $manoobra->nombre}}</h2>
<p>Precio: {{$manoobra->precio_hora}}</p>
@endsection
