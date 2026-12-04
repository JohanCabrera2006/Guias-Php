
<?php
declare(strict_types=1);

abstract class CuentaBancaria
{
    private string $numeroCuenta;
    private float $saldo;
    private string $titular;

    public function __construct(
        string $numeroCuenta,
        float $saldo,
        string $titular
    ) {
        if ($numeroCuenta === "" || $titular === "") {
            throw new InvalidArgumentException(
                "Los datos de la cuenta son obligatorios."
            );
        }

        if ($saldo < 0) {
            throw new InvalidArgumentException(
                "El saldo inicial no puede ser negativo."
            );
        }

        $this->numeroCuenta = $numeroCuenta;
        $this->saldo = $saldo;
        $this->titular = $titular;
    }

    public function depositar(float $cantidad): void
    {
        if ($cantidad <= 0) {
            throw new InvalidArgumentException(
                "El depósito debe ser mayor que cero."
            );
        }

        $this->saldo += $cantidad;
    }

    public function consultarSaldo(): float
    {
        return $this->saldo;
    }

    protected function modificarSaldo(float $nuevoSaldo): void
    {
        $this->saldo = $nuevoSaldo;
    }

    public function getTitular(): string
    {
        return $this->titular;
    }

    abstract public function retirar(float $cantidad): void;
}

class CuentaAhorros extends CuentaBancaria
{
    public function aplicarInteres(): void
    {
        $nuevoSaldo = $this->consultarSaldo() * 1.005;

        $this->modificarSaldo($nuevoSaldo);
    }

    public function retirar(float $cantidad): void
    {
        if ($cantidad <= 0) {
            throw new InvalidArgumentException(
                "El retiro debe ser mayor que cero."
            );
        }

        if ($cantidad > $this->consultarSaldo()) {
            throw new Exception(
                "Fondos insuficientes en la cuenta de ahorros."
            );
        }

        $this->modificarSaldo(
            $this->consultarSaldo() - $cantidad
        );
    }
}

class CuentaCorriente extends CuentaBancaria
{
    private float $limiteSobregiro = 500000;

    public function retirar(float $cantidad): void
    {
        if ($cantidad <= 0) {
            throw new InvalidArgumentException(
                "El retiro debe ser mayor que cero."
            );
        }

        $saldoDisponible = $this->consultarSaldo()
            + $this->limiteSobregiro;

        if ($cantidad > $saldoDisponible) {
            throw new Exception(
                "Se ha superado el límite de sobregiro."
            );
        }

        $this->modificarSaldo(
            $this->consultarSaldo() - $cantidad
        );
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema bancario</title>
</head>
<body>
    <h1>Sistema de gestión bancaria</h1>

    <?php
    try {
        $ahorros = new CuentaAhorros(
            "AH-001",
            1000000,
            "Carlos Gómez"
        );

        $corriente = new CuentaCorriente(
            "CC-001",
            500000,
            "María Rodríguez"
        );

        $ahorros->depositar(200000);
        $ahorros->aplicarInteres();
        $ahorros->retirar(100000);

        $corriente->depositar(100000);
        $corriente->retirar(700000);

        echo "<h2>Cuenta de ahorros</h2>";
        echo "<p>Titular: " .
            htmlspecialchars($ahorros->getTitular()) . "</p>";
        echo "<p>Saldo: $" .
            number_format($ahorros->consultarSaldo(), 0, ",", ".") .
            "</p>";

        echo "<h2>Cuenta corriente</h2>";
        echo "<p>Titular: " .
            htmlspecialchars($corriente->getTitular()) . "</p>";
        echo "<p>Saldo: $" .
            number_format($corriente->consultarSaldo(), 0, ",", ".") .
            "</p>";

    } catch (InvalidArgumentException | Exception $error) {
        echo "<p>Error: " . htmlspecialchars($error->getMessage()) . "</p>";
    }
    ?>
</body>
</html>