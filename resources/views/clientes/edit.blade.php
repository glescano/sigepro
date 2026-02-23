@extends("layout")
@section("title", "Edición de clientes")
@section("contenido")
<h1>Edici&oacute;n de Clientes</h1>
<form method="post" action="{{route('clientes.update', ['cliente' => $cliente->id])}}">
    @csrf
    @method("put")
    
    <div class="mb-3">
        <label for="apellido" class="form-label">Apellido:</label>
        <input type="text" id="apellido" name="apellido" class="form-control" placeholder="Apellido" value="{{old("apellido")?old("apellido"):$cliente->apellido}}"/>
    </div>
    <div class="mb-3">
        <label for="nombre" class="form-label">Nombres:</label>
        <input type="text" id="nombre" name="nombre" class="form-control" placeholder="Nombres" value="{{old("nombre") ? old("nombre") : $cliente->nombre }}"/>
    </div>
    <div class="mb-3">
        <label for="telefono" class="form-label">Tel&eacute;fono:</label>
        <input type="text" id="telefono" name="telefono" class="form-control" placeholder="Telefono" value="{{old("telefono") ? old("telefono") : $cliente->telefono}}"/>
    </div>
    <div class="mb-3">
        <label for="email" class="form-label">Email:</label>
        <input type="text" id="email" name="email" class="form-control" placeholder="Email" value="{{old("email") ? old("email") : $cliente->email}}"/>
    </div>
    <div class="mb-3">
        <input type="submit" value="Actualizar Cliente" class="btn btn-primary"/>
    </div>
</form>
@endsection

