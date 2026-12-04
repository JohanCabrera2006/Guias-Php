<?php
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Condicionales 02</title>
</head>
<body>

    <h1>Switch y Match</h1>

    <?php
    $dia = "sábado";

    echo "<h2>Ejemplo con switch</h2>";

    switch ($dia) {
        case "sábado":
            echo "Voy a estudiar PHP";
            break;

        case "domingo":
            echo "Voy a descansar";
            break;

        default:
            echo "Voy a la universidad";
            break;
    }

    echo "<h2>Ejemplo con match</h2>";

    $mensaje = match ($dia) {
        "sábado" => "Voy a estudiar PHP",
        "domingo" => "Voy a descansar",
        default => "Voy a la universidad"
    };

    echo $mensaje;
    ?>

</body>
</html>