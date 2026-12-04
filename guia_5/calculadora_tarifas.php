<?php
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora de tarifas</title>
</head>
<body>

    <h1>Sistema de tarifas de servicio web</h1>

    <?php
    function calcularTarifa(string $dia, int $peticiones): float
    {
        $tarifaBase = 0.10;

        if ($peticiones < 0) {
            throw new InvalidArgumentException(
                "La cantidad de peticiones no puede ser negativa."
            );
        }

        $dia = strtolower($dia);

        if (in_array($dia, [
            "lunes",
            "martes",
            "miércoles",
            "miercoles",
            "jueves",
            "viernes"
        ], true)) {
            $tarifa = $tarifaBase;
        } elseif ($dia === "sábado" || $dia === "sabado") {
            $tarifa = $tarifaBase * 0.80;
        } else {
            throw new InvalidArgumentException(
                "El día no tiene una tarifa definida en el ejercicio."
            );
        }

        return $tarifa * $peticiones;
    }

    $dia = "sábado";
    $peticiones = 1000;

    try {
        $total = calcularTarifa($dia, $peticiones);

        echo "<p>Día: " . htmlspecialchars($dia) . "</p>";
        echo "<p>Peticiones: " . $peticiones . "</p>";
        echo "<p>Tarifa por petición: $0.08</p>";

        echo "<h2>Total a pagar: $";
        echo number_format($total, 2, ".", ",");
        echo "</h2>";

    } catch (InvalidArgumentException $error) {
        echo "<p>Error: " . htmlspecialchars($error->getMessage()) . "</p>";
    }
    ?>

</body>
</html>