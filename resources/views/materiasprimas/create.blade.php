<html lang="es">
    <head>
        <title>Alta de materias primas</title>
    </head>
    <body>
        <h1>Alta de Materias Primas</h1>
        <form method="post" action="<?php echo route('materias-primas.store');?>">
            @csrf
            <label for="nombre">Nombre del Producto:</label><br/>
            <input type="text" id="nombre" name="nombre" placeholder="Nombre del Producto" value=""/><br/>
            <label for="precio">Precio:</label><br/>
            <input type="number" id="precio" name="precio" placeholder="Precio" value="" min="10" max="200000"/><br/>
            <label for="precioUnitario">Precio Unitario:</label><br/>
            <input type="number" id="precioUnitario" name="precioUnitario" placeholder="Precio Unitario" value="" min="10" max="200000"/><br/>
            
            <input type="submit" value="Agregar Materia Prima"/>
        </form>
    </body>
</html>

