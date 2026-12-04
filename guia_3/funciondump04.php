<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Var Dump - Ejercicio 4</title>
</head>
<body>

    <h1>Arreglo indexado</h1>

    <?php
        $colores = [
            "rojo",
            "amarillo"
        ];

        echo "<h2>Primer color</h2>";

        echo $colores[0];

        echo "<h2>Segundo color</h2>";

        echo $colores[1];

        echo "<h2>Información del arreglo</h2>";

        var_dump($colores);
    ?>

</body>
</html>