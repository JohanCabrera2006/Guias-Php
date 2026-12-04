
<?php
declare(strict_types=1);

class Usuario
{
    private string $nombre;
    private string $email;

    public function __construct(string $nombre, string $email)
    {
        $this->nombre = $nombre;
        $this->setEmail($email);
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(string $email): void
    {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException(
                "El formato del correo electrónico no es válido."
            );
        }

        $this->email = $email;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de usuarios</title>
</head>
<body>
    <h1>Registro de usuarios</h1>

    <?php
    try {
        $usuario = new Usuario(
            "Carlos Gómez",
            "carlos.gomez@sena.edu.co"
        );

        echo "<p>Usuario registrado: ";
        echo htmlspecialchars($usuario->getNombre());
        echo " (";
        echo htmlspecialchars($usuario->getEmail());
        echo ")</p>";

    } catch (InvalidArgumentException $error) {
        echo "<p>Error: " . $error->getMessage() . "</p>";
    }
    ?>
</body>
</html>