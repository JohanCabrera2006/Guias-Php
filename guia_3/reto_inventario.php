<?php
declare(strict_types=1);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventario PHP 8</title>
</head>
<body>

    <h1>Sistema Backend de Inventario</h1>

    <?php
        function calcularSubtotal(float $precio, int $cantidad): float
        {
            return $precio * $cantidad;
        }

        $inventario = [
            [
                "nombre" => "Computador",
                "precio" => 2500000.0,
                "cantidad" => 1
            ],
            [
                "nombre" => "Monitor",
                "precio" => 750000.0,
                "cantidad" => 1
            ],
            [
                "nombre" => "Teclado",
                "precio" => 250000.0,
                "cantidad" => 2
            ],
            [
                "nombre" => "Mouse",
                "precio" => 125000.0,
                "cantidad" => 2
            ]
        ];

        $totalStock = 0.0;

        echo "<h2>Inventario de productos</h2>";

        foreach ($inventario as $producto) {
            $subtotal = calcularSubtotal(
                $producto["precio"],
                $producto["cantidad"]
            );

            $totalStock += $subtotal;

            echo "<strong>" . $producto["nombre"] . "</strong><br>";

            echo "Precio unitario: $" .
                number_format($producto["precio"], 0, ',', '.') .
                "<br>";

            echo "Cantidad: " . $producto["cantidad"] . "<br>";

            echo "Subtotal: $" .
                number_format($subtotal, 0, ',', '.') .
                "<br><br>";
        }

        echo "<h2>Valor total del inventario</h2>";

        echo "$" . number_format($totalStock, 0, ',', '.') . " COP";

        $fichaInventario = (object) [
            "nombre" => "Inventario del almacén",
            "productos" => $inventario,
            "total_stock" => $totalStock,
            "moneda" => "COP"
        ];

        echo "<h2>Auditoría del inventario</h2>";

        var_dump($fichaInventario);
    ?>

</body>
</html>