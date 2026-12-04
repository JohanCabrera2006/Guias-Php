<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Variables PHP - Ejercicio 4</title>
</head>
<body>

    <h1>Arreglo indexado</h1>

    <?php
        $colores = [
            "rojo",
            "amarillo"
        ];

        echo "Primer color: " . $colores[0];
        echo "<br>";

        echo "Segundo color: " . $colores[1];
        echo "<br>";

        echo "<h2>Todos los colores</h2>";

        var_dump($colores);
    ?>

</body>
</html>