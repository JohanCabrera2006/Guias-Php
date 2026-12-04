
<?php
declare(strict_types=1);

interface LoggerInterface
{
    public function log(string $mensaje): void;
}

class FileLogger implements LoggerInterface
{
    public function log(string $mensaje): void
    {
        $registro = date("Y-m-d H:i:s") . " - " . $mensaje . PHP_EOL;

        file_put_contents(
            __DIR__ . "/registros.log",
            $registro,
            FILE_APPEND
        );

        echo "Registro guardado en archivo.<br>";
    }
}

class ConsoleLogger implements LoggerInterface
{
    public function log(string $mensaje): void
    {
        echo "[CONSOLA] " .
            htmlspecialchars($mensaje) . "<br>";
    }
}

class DatabaseLogger implements LoggerInterface
{
    public function log(string $mensaje): void
    {
        echo "[BASE DE DATOS] Registro simulado: " .
            htmlspecialchars($mensaje) . "<br>";
    }
}

function procesarLogs(array $loggers, string $mensaje): void
{
    foreach ($loggers as $logger) {
        $logger->log($mensaje);
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de logs</title>
</head>
<body>
    <h1>Sistema de registro de logs</h1>

    <?php
    $loggers = [
        new FileLogger(),
        new ConsoleLogger(),
        new DatabaseLogger()
    ];

    procesarLogs(
        $loggers,
        "El sistema se ha iniciado correctamente."
    );
    ?>
</body>
</html>