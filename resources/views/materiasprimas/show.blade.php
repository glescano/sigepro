@extends("layout")
@section("title", "Materias Primas")
@section("contenido")
<h1>Detalle Materia Prima</h1>
<h2>{{$materiaprima->nombre}}</h2>
<p>Precio: {{$materiaprima->precio_total}}<br/>Precio Unitario: {{$materiaprima->precio_unitario; }}</p>
@endsection
