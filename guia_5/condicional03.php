<?php
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Condicionales 03</title>
</head>
<body>

    <h1>Comparaciones en PHP</h1>

    <?php
    $numero = 10;
    $valor = "10";

    if ($numero === $valor) {
        echo "Los valores y los tipos de datos son iguales";
    } else {
        echo "Los valores pueden coincidir, pero sus tipos son diferentes";
    }

    echo "<br>";

    if ($numero == $valor) {
        echo "Con == los valores se consideran iguales";
    }
    ?>

</body>
</html>