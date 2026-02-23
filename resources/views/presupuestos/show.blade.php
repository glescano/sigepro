@extends("layout")
@section("title", "Presupuesto")
@section("contenido")
<h1>Presupuesto #{{$presupuesto->id}} - {{$presupuesto->fecha}}</h1>
<h2>Cliente: {{$cliente->apellido}}, {{$cliente->nombre}}</h2>

@if(count($productos) > 0)
<table class="table">
    <thead>
    <th scope="col">Producto</th>
    <th scope="col">Cantidad</th>
    <th scope="col">Monto</th>
</thead>
<tbody>
    <?php $montoTotal = 0; ?>
    @foreach($productos as $prod)
    <tr>
        <td>{{$prod->nombre}}</td>
        <td>{{$prod->cantidad}}</td>
        <td>{{$prod->monto}}</td>
        <?php $montoTotal += $prod->monto; ?>
    </tr>
    @endforeach
</tbody>
<tfoot>
    <td colspan="2">Total</td>
    <td>{{$montoTotal}}</td>
</tfoot>
</table>
@else
<p>No hay productos asociados al presupuesto.</p>
@endif


@endsection
