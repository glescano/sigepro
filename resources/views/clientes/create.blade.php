@extends("layout")
@section("title", "Alta de clientes")
@section("contenido")
<h1>Alta de Materias Primas</h1>
<form method="post" action="<?php echo route('clientes.store'); ?>">
    @csrf
    <div class="mb-3">
        <label for="apellido" class="form-label">Apellido:</label>
        <input type="text" id="apellido" name="apellido" class="form-control" placeholder="Apellido" value=""/>
    </div>
    <div class="mb-3">
        <label for="nombre" class="form-label">Nombres:</label>
        <input type="text" id="nombre" name="nombre" class="form-control" placeholder="Nombres" value=""/>
    </div>
    <div class="mb-3">
        <label for="telefono" class="form-label">Tel&eacute;fono:</label>
        <input type="text" id="telefono" name="telefono" class="form-control" placeholder="Telefono" value=""/>
    </div>
    <div class="mb-3">
        <label for="email" class="form-label">Email:</label>
        <input type="text" id="email" name="email" class="form-control" placeholder="Email" value=""/>
    </div>
    <div class="mb-3">
        <input type="submit" class="btn btn-primary" value="Agregar Cliente"/>
    </div>
</form>
@endsection

