<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Taller de Servicios Turísticos</title>
</head>
<body>

    <h1>Modelamiento de Servicios Turísticos</h1>

    <?php
        $empresa = "Turismo Girardot";
        $anioInicio = 2020;

        $servicio = [
            "nombre" => "Tour turístico por Girardot",
            "precio_cop" => 85000,
            "disponible" => true,
            "categoria" => "Turismo"
        ];

        $servicioObj = (object) $servicio;

        echo "<h2>Información de la empresa</h2>";

        echo "Empresa: $empresa <br>";
        echo "Año de inicio: $anioInicio <br>";

        echo "<h2>Información del servicio</h2>";

        echo "Nombre: " . $servicioObj->nombre . "<br>";

        echo "Precio: $" .
            number_format($servicioObj->precio_cop, 0, ',', '.') .
            " COP<br>";

        echo "Disponible: " .
            ($servicioObj->disponible ? "Sí" : "No") .
            "<br>";

        echo "Categoría: " . $servicioObj->categoria . "<br>";

        echo "<h2>Inspección del objeto</h2>";

        var_dump($servicioObj);
    ?>

</body>
</html>