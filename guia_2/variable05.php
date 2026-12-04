<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Variables PHP - Ejercicio 5</title>
</head>
<body>

    <h1>Arreglos asociativos y objetos</h1>

    <?php
        $verduras = [
            "verdura1" => "lechuga",
            "verdura2" => "zanahoria"
        ];

        $frutas = [
            "fruta1" => "pera",
            "fruta2" => "manzana"
        ];

        $frutas = (object) $frutas;

        echo "<h2>Arreglo de verduras</h2>";

        echo $verduras["verdura1"];
        echo "<br>";

        echo $verduras["verdura2"];

        echo "<h2>Objeto de frutas</h2>";

        echo $frutas->fruta1;
        echo "<br>";

        echo $frutas->fruta2;

        echo "<h2>Inspección de datos</h2>";

        var_dump($verduras);

        echo "<br><br>";

        var_dump($frutas);
    ?>

</body>
</html>