
<?php
declare(strict_types=1);

class ConexionBD
{
    private string $host;

    public function __construct(string $host)
    {
        $this->host = $host;

        echo "[CONEXIÓN] Conectado a " .
            htmlspecialchars($this->host) . "<br>";
    }

    public function __destruct()
    {
        echo "[DESTRUCTOR] Liberando recurso y cerrando conexión con " .
            htmlspecialchars($this->host) . "<br>";
    }
}

function procesarTransaccion(): void
{
    $db = new ConexionBD("localhost");

    echo "Realizando operaciones...<br>";
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Destructor en PHP</title>
</head>
<body>
    <h1>Recolección de basura</h1>

    <?php
    procesarTransaccion();

    echo "[SISTEMA] Fin del script.";
    ?>
</body>
</html>