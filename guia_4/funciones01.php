<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Funciones sin parámetros</title>
</head>
<body>

    <h1>Funciones sin parámetros</h1>

    <?php
    declare(strict_types=1);

    function saludo(): void
    {
        echo "hola";
    }

    saludo();
    ?>

</body>
</html>