@extends("layout")
@section("title", "Productos")
@section("contenido")
<h1>Detalle Producto</h1>
<h2>{{$producto->nombre}}</h2>
<p>
    Porcentaje de Rentabilidad: {{$producto->porcentaje_rentabilidad}}<br/>
    Porcentaje de Costo Indirecto: {{$producto->porcentaje_costo_indirecto}}<br/>
    Sobre-escribe Precio: {{$producto->sobreescribe_precio == 1 ? "Sí" : "No"}}<br/>
    Precio: {{$producto->precio}}<br/>
</p>
@endsection
