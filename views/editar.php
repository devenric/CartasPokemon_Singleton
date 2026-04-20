<!DOCTYPE html>
<html>
<head>
    <title>Editar Producto</title>
</head>
<body>
    <h1>Editar Poke</h1>

   <form method="POST">
        <br>
        <input type="text" name="id" required placeholder="marca" hidden><br><br>

        <br>
        <input type="text" name="nombre" required placeholder="Nombre"><br><br>
        <br>
        <input type="number" name="ps" required placeholder="PS"><br><br>
        <br>
        <input type="number" name="def" required placeholder="DEF"><br><br>
        <br>
        <input type="number" name="atk" required placeholder="ATK"><br><br>
       ¿Qué tipo es?:
            <select name="tipo" id="tipoVehiculo" class="option">
                <option value="Fuego">Fuego</option>
                <option value="Agua">Agua</option>
                <option value="Planta">Planta</option>
            </select>
    <br><br>

    </div>
<input type="submit">
    </form>

    <br>
    <a href="index.php">Volver</a>
</body>
</html>
