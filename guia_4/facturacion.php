<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de facturación</title>
</head>
<body>

    <h1>Factura de compra</h1>

    <?php
    declare(strict_types=1);

    function procesarPedido(array $productos, float $descuento): float
    {
        $subtotal = 0;

        foreach ($productos as $producto) {
            $subtotal += $producto["precio"] * $producto["cantidad"];
        }

        $totalDescuento = $subtotal * ($descuento / 100);

        return $subtotal - $totalDescuento;
    }

    $productos = [
        [
            "nombre" => "Teclado",
            "precio" => 80000,
            "cantidad" => 1
        ],
        [
            "nombre" => "Mouse",
            "precio" => 45000,
            "cantidad" => 2
        ],
        [
            "nombre" => "Monitor",
            "precio" => 550000,
            "cantidad" => 1
        ]
    ];

    $descuento = 10;

    echo "<h2>Productos</h2>";

    echo "<ul>";

    foreach ($productos as $producto) {
        $subtotalProducto = $producto["precio"] * $producto["cantidad"];

        echo "<li>";
        echo $producto["nombre"];
        echo " - Cantidad: " . $producto["cantidad"];
        echo " - Precio: $" . number_format($subtotalProducto, 0, ",", ".");
        echo "</li>";
    }

    echo "</ul>";

    $total = procesarPedido($productos, $descuento);

    echo "<p>Descuento aplicado: " . $descuento . "%</p>";
    echo "<h2>Total a pagar: $" . number_format($total, 0, ",", ".") . "</h2>";
    ?>

</body>
</html>