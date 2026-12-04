<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Funciones con return</title>
</head>
<body>

    <h1>Funciones con return</h1>

    <?php
    declare(strict_types=1);

    function retornar(): string
    {
        return "retornar";
    }

    echo retornar();
    ?>

</body>
</html>