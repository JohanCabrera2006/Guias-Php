<?php
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ciclos 01</title>
</head>
<body>

    <h1>Ciclo while</h1>

    <?php
    $n = 1;

    while ($n <= 5) {
        echo "Número: " . $n . "<br>";

        $n++;
    }
    ?>

</body>
</html>