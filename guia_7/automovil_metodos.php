
<?php
declare(strict_types=1);

class Automovil
{
    public string $marca;
    public string $modelo;
    public string $color;
    public float $velocidadInicial;

    public function __construct(
        string $marca,
        string $modelo,
        string $color,
        float $velocidadInicial
    ) {
        $this->marca = $marca;
        $this->modelo = $modelo;
        $this->color = $color;
        $this->velocidadInicial = $velocidadInicial;
    }

    public function acelerar(float $incremento): void
    {
        if ($incremento <= 0) {
            echo "<p>El incremento debe ser mayor que cero.</p>";
            return;
        }

        $this->velocidadInicial += $incremento;

        echo "<p>El automóvil aceleró. ";
        echo "Velocidad actual: ";
        echo $this->velocidadInicial . " km/h</p>";
    }

    public function frenar(): void
    {
        $this->velocidadInicial = 0;

        echo "<p>El vehículo se ha detenido completamente.</p>";
    }

    public function mostrar(): void
    {
        echo "<p>Marca: " . htmlspecialchars($this->marca) . "</p>";
        echo "<p>Modelo: " . htmlspecialchars($this->modelo) . "</p>";
        echo "<p>Color: " . htmlspecialchars($this->color) . "</p>";
        echo "<p>Velocidad: " . $this->velocidadInicial . " km/h</p>";
    }
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Métodos de automóvil</title>
</head>
<body>
    <h1>Métodos adicionales del automóvil</h1>

    <?php
    $automovil = new Automovil(
        "Toyota",
        "Corolla",
        "Rojo",
        40
    );

    $automovil->mostrar();

    echo "<h2>Aceleración</h2>";
    $automovil->acelerar(30);

    echo "<h2>Frenado</h2>";
    $automovil->frenar();

    echo "<h2>Estado final</h2>";
    $automovil->mostrar();
    ?>
</body>
</html>