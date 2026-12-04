<?php
declare(strict_types=1);

class Database
{
    private string $host = "localhost";
    private string $database = "sena_mvc_db";
    private string $username = "root";
    private string $password = "";

    public function conectar(): PDO
    {
        $dsn = "mysql:host={$this->host};dbname={$this->database};charset=utf8mb4";

        try {
            $conexion = new PDO(
                $dsn,
                $this->username,
                $this->password,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false
                ]
            );

            return $conexion;

        } catch (PDOException $error) {
            error_log("Error de conexión: " . $error->getMessage());

            throw new RuntimeException(
                "No fue posible conectar con la base de datos."
            );
        }
    }
}