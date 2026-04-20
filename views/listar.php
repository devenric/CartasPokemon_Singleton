    <!DOCTYPE html>
    <html>
    <head>
    <title>PokeCartas</title>
    </head>
    <body>
    <div style="background-color: #f0f0f0; padding: 10px; margin-bottom: 20px;">
        <?php if (isset($_SESSION['usuarioId'])): ?>
            Bienvenido, <b><?= $_SESSION['usuarioEmail'] ?></b> |
            <a href="index.php?accion=logout">Cerrar Sesión</a>
        <?php else: ?>
            <a href="index.php?accion=login">Iniciar Sesión</a> | 
            <a href="index.php?accion=registro">Registrarse</a>
        <?php endif; ?>
    </div>
    
    <h1>Flota</h1>
    
    <?php //if (isset($_SESSION['usuarioId'])): ?>
        <!-- <a href="index.php?accion=crear">Agregar Vehículo</a><br><br> -->
        <!-- <a href="index.php?accion=borrarTodo">Borrar Todo</a> -->

    <?php //endif; ?>
    
    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>tipo</th>
            <th>PS</th>
            <th>DEF</th>
            <th>ATK</th>
            <?php //if (isset($_SESSION['usuarioId'])): ?>
                <th>Acciones</th>
            <?php //endif; ?>
        </tr>
    
        <?php foreach ($pokemons as $p): ?>
        <tr>
            <td><?= $p->getId() ?></td>
            <td><?= $p->getNombre() ?></td>
            <td><?= ($p instanceof Agua) ? 'Agua' :  (($p instanceof Fuego) ? 'Fuego': 'Planta')?></td>
            <td><?= $p->getPs() ?></td>          
            <td><?= $p->getDef() ?></td>          
            <td><?= $p->getAtk() ?></td>          
            <td>
                <a href="index.php?accion=editar&id=<?= $p->getId() ?>">Editar</a>
                |
                <a href="index.php?accion=eliminar&id=<?= $p->getId() ?>">Eliminar</a>
            </td>
            
        </tr>
        <?php endforeach; ?>
    
    </table>
    </body>
    </html>