
<?php
declare(strict_types=1);

abstract class Empleado
{
    protected string $nombre;
    protected float $salarioBase;

    public function __construct(string $nombre, float $salarioBase)
    {
        $this->nombre = $nombre;
        $this->salarioBase = $salarioBase;
    }

    abstract public function calcularSalario(): float;
}

class EmpleadoPlanta extends Empleado
{
    private float $bonificacion;

    public function __construct(
        string $nombre,
        float $salarioBase,
        float $bonificacion
    ) {
        parent::__construct($nombre, $salarioBase);
        $this->bonificacion = $bonificacion;
    }

    public function calcularSalario(): float
    {
        return $this->salarioBase + $this->bonificacion;
    }
}

class EmpleadoContratista extends Empleado
{
    private int $horasTrabajadas;
    private float $valorHora;

    public function __construct(
        string $nombre,
        int $horasTrabajadas,
        float $valorHora
    ) {
        parent::__construct($nombre, 0);
        $this->horasTrabajadas = $horasTrabajadas;
        $this->valorHora = $valorHora;
    }

    public function calcularSalario(): float
    {
        return $this->horasTrabajadas * $this->valorHora;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Herencia y polimorfismo</title>
</head>
<body>
    <h1>Cálculo de salarios</h1>

    <?php
    $emp1 = new EmpleadoPlanta(
        "Ana López",
        2000000,
        300000
    );

    $emp2 = new EmpleadoContratista(
        "Pedro Pérez",
        80,
        25000
    );

    echo "<p>Empleado: Ana López</p>";
    echo "<p>Salario: $" .
        number_format($emp1->calcularSalario(), 0, ",", ".") .
        "</p>";

    echo "<hr>";

    echo "<p>Empleado: Pedro Pérez</p>";
    echo "<p>Salario: $" .
        number_format($emp2->calcularSalario(), 0, ",", ".") .
        "</p>";
    ?>
</body>
</html>