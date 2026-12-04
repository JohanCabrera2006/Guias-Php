
<?php
declare(strict_types=1);

require_once __DIR__ . "/clases/Automovil.php";

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema modular de vehículos</title>
</head>
<body>
    <h1>Sistema de gestión vehicular</h1>

    <?php
    try {
        $automoviles = [
            new Automovil(
                "Toyota",
                "Corolla",
                "Rojo"
            ),

            new Automovil(
                "Hyundai",
                "Accent Vision",
                "Blanco"
            ),

            new Automovil(
                "Mazda",
                "Mazda 2",
                "Negro"
            )
        ];

        foreach ($automoviles as $automovil) {
            echo "<p>";
            echo htmlspecialchars($automovil->mostrar());
            echo "</p>";
        }

    } catch (InvalidArgumentException $error) {
        echo "<p>Error: ";
        echo htmlspecialchars($error->getMessage());
        echo "</p>";
    }
    ?>
</body>
</html>