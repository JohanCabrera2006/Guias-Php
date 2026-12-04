<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Procesamiento de datos</title>
</head>
<body>

    <h1>Procesamiento de datos</h1>

    <?php
    declare(strict_types=1);

    function bienvenida(string $nombre): void
    {
        echo strtoupper("Bienvenido " . $nombre) . "<br>";
    }

    function calcularEdad(int $anioNacimiento): int
    {
        return (int) date("Y") - $anioNacimiento;
    }

    $nombre = "Carlos Pérez";
    $anioNacimiento = 2005;

    bienvenida($nombre);

    $edad = calcularEdad($anioNacimiento);

    echo "Edad: " . $edad . " años";
    ?>

</body>
</html>