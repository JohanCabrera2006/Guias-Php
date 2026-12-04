<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Var Dump - Ejercicio 5</title>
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

        echo "<h2>Arreglo asociativo</h2>";

        var_dump($verduras);

        echo "<h2>Objeto stdClass</h2>";

        var_dump($frutas);

        echo "<h2>Acceso a las propiedades</h2>";

        echo "Primera fruta: " . $frutas->fruta1;
        echo "<br>";

        echo "Segunda fruta: " . $frutas->fruta2;
    ?>

</body>
</html>