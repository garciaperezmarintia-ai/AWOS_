<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formulario1</title>
</head>
<body>
    <h1>Formulario</h1>
    
    <form action="imprimir.php" method="post">
        <label for="caja1">Escribe tu nombre:</label>
        <input type="text" id="caja1" name="caja1" required>
        <br><br>
        <label for="caja2">Escribe tu direccion:</label>
        <input type="text" id="caja2" name="caja2" required>
        <br><br>
        <label for="caja3">Escribe tu telefono:</label>
        <input type="text" id="caja3" name="caja3" required>
        <br><br>
        <input type="submit" value="Enviar">
        </form>

</body>
</html>
