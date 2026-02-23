<html lang="es">
    <head>
        <title>Productos</title>
    </head>
    <body>
        <h1>Productos</h1>
        
        <form method="get" action="<?php echo route('productos.create');?>">
            @csrf
            <input type="submit" value="Agregar Producto"/>
        </form>        
        <br/>
        <?php if (count($productos) > 0) { ?>
            <table>
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Precio</th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php for ($i = 0; $i < count($productos); $i++) { ?>
                        <tr>
                            <td><?php echo $productos[$i]->nombre; ?></td>
                            <td><?php echo $productos[$i]->precio; ?></td>
                            <td>
                                <a href="<?php echo route('productos.show', 
                                    ['producto' => $productos[$i]->id]); ?>" style="display: block;">Ver</a></td>
                            <td>
                                <a href="<?php echo route('productos.edit', 
                                    ['producto' => $productos[$i]->id]); ?>" style="display: block;">Editar</a></td>
                            <td>
                                <form method="post" action="<?php echo route('productos.destroy', 
                                    ['producto' => $productos[$i]->id]); ?>">                                    
                                    @csrf
                                    @method("delete")
                                    <input type="submit" value="Eliminar" onclick="return confirm('Confirme que desea eliminar.')"/>
                                </form>
                            </td>
                            <td>
                                <a href="<?php echo route('productos-manoobra.show', 
                                    ['productos_manoobra' => $productos[$i]->id]); ?>" style="display: block;">Manos de Obra Asociadas</a></td>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        <?php } else { ?>
            <p>No hay productos disponibles.</p>
        <?php } ?>
    </body>
</html>

