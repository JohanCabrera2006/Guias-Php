<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Funciones con parámetros</title>
</head>
<body>

    <h1>Funciones con parámetros</h1>

    <?php
    declare(strict_types=1);

    function despedir(string $adios): void
    {
        echo $adios . "<br>";
    }

    despedir("Hasta luego");
    despedir("Nos vemos pronto");
    ?>

</body>
</html>