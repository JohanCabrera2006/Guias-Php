<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Utilidades financieras</title>
</head>
<body>

    <h1>Operaciones financieras</h1>

    <?php
    declare(strict_types=1);

    function calcularIVA(float $monto, float $tasa = 0.19): float
    {
        return $monto * $tasa;
    }

    function formatearMoneda(float $cantidad): string
    {
        return "$" . number_format($cantidad, 2, ",", ".");
    }

    $monto = 100000;

    $iva = calcularIVA($monto);
    $total = $monto + $iva;

    echo "<p>Monto: " . formatearMoneda($monto) . "</p>";
    echo "<p>IVA: " . formatearMoneda($iva) . "</p>";
    echo "<p>Total: " . formatearMoneda($total) . "</p>";
    ?>

</body>
</html>