<?php
declare(strict_types=1);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Inventario</title>
</head>
<body>

    <h1>Sistema de Gestión de Inventario</h1>

    <?php
        function calcularTotal(float $precio, int $cantidad): float
        {
            return $precio * $cantidad;
        }

        $inventario = [
            [
                "producto" => "Computador",
                "precio" => 2500000.0,
                "cantidad" => 1
            ],
            [
                "producto" => "Monitor",
                "precio" => 750000.0,
                "cantidad" => 1
            ],
            [
                "producto" => "Teclado",
                "precio" => 250000.0,
                "cantidad" => 2
            ],
            [
                "producto" => "Mouse",
                "precio" => 125000.0,
                "cantidad" => 2
            ]
        ];

        $totalInventario = 0;

        echo "<h2>Productos registrados</h2>";

        foreach ($inventario as $producto) {
            $subtotal = calcularTotal(
                $producto["precio"],
                $producto["cantidad"]
            );

            $totalInventario += $subtotal;

            echo "Producto: " . $producto["producto"] . "<br>";
            echo "Precio: $" . number_format($producto["precio"], 0, ',', '.') . "<br>";
            echo "Cantidad: " . $producto["cantidad"] . "<br>";
            echo "Subtotal: $" . number_format($subtotal, 0, ',', '.') . "<br><br>";
        }

        echo "<h2>Total del inventario</h2>";

        echo "$" . number_format($totalInventario, 0, ',', '.') . " COP";

        $inventarioObj = (object) [
            "productos" => $inventario,
            "total" => $totalInventario,
            "moneda" => "COP"
        ];

        echo "<h2>Inspección del inventario</h2>";

        var_dump($inventarioObj);
    ?>

</body>
</html>