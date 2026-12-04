<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Taller de Servicios</title>
</head>
<body>

    <h1>Empresa de Servicios Turísticos</h1>

    <?php
        $empresa = "Turismo Girardot";
        $anioFundacion = 2020;

        $servicio = [
            "nombre" => "Recorrido turístico por Girardot",
            "precio" => 85000,
            "disponible" => true,
            "categoria" => "Turismo"
        ];

        $servicioObj = (object) $servicio;

        echo "<h2>Información de la empresa</h2>";

        echo "Nombre: $empresa <br>";
        echo "Año de fundación: $anioFundacion <br>";

        echo "<h2>Ficha técnica del servicio</h2>";

        echo "Servicio: " . $servicioObj->nombre . "<br>";
        echo "Precio: $" . number_format($servicioObj->precio, 0, ',', '.') . " COP<br>";
        echo "Disponibilidad: " . ($servicioObj->disponible ? "Disponible" : "No disponible") . "<br>";
        echo "Categoría: " . $servicioObj->categoria . "<br>";

        echo "<h2>Inspección del objeto</h2>";

        var_dump($servicioObj);
    ?>

</body>
</html>