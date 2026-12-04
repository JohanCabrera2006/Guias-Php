<?php
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Condicionales 01</title>
</head>
<body>

    <h1>Condicional if, elseif y else</h1>

    <?php
    $a = 5;
    $b = 10;

    if ($a > $b) {
        echo "A es mayor que B";
    } elseif ($a === $b) {
        echo "A es igual que B";
    } else {
        echo "A es menor que B";
    }
    ?>

</body>
</html>