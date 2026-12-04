
<?php
declare(strict_types=1);

// ========================================
// PROGRAMACIÓN ORIENTADA A OBJETOS
// ========================================

class Automovil
{
    public string $marca;
    public string $modelo;

    public function mostrar(): void
    {
        echo "<p>Hola, soy un ";
        echo htmlspecialchars($this->marca);
        echo " modelo ";
        echo htmlspecialchars($this->modelo);
        echo "</p>";
    }
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Programación orientada a objetos</title>
</head>
<body>
    <h1>Programación orientada a objetos</h1>

    <?php
    // Primer objeto.
    $a = new Automovil();

    $a->marca = "Toyota";
    $a->modelo = "Corolla";

    $a->mostrar();

    // Segundo objeto.
    $b = new Automovil();

    $b->marca = "Hyundai";
    $b->modelo = "Accent Vision";

    $b->mostrar();

    // Tercer objeto.
    $c = new Automovil();

    $c->marca = "Mazda";
    $c->modelo = "Mazda 2";

    $c->mostrar();
    ?>
</body>
</html>