
<?php
declare(strict_types=1);

// ========================================
// PROGRAMACIÓN IMPERATIVA
// ========================================

// Creación de vehículos mediante arreglos
// convertidos en objetos genéricos.

$automovil1 = (object) [
    "marca" => "Toyota",
    "modelo" => "Corolla"
];

$automovil2 = (object) [
    "marca" => "Hyundai",
    "modelo" => "Accent Vision"
];

// Función global para mostrar los vehículos.
function mostrar(object $automovil): void
{
    echo "<p>Hola, soy un ";
    echo htmlspecialchars($automovil->marca);
    echo " modelo ";
    echo htmlspecialchars($automovil->modelo);
    echo "</p>";
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Programación imperativa</title>
</head>
<body>
    <h1>Programación imperativa</h1>

    <?php
    mostrar($automovil1);
    mostrar($automovil2);
    ?>
</body>
</html>