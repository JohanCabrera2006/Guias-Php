<?php
declare(strict_types=1);

final class Database
{
    public static function conectar(): PDO
    {
        $host = '127.0.0.1';
        $db = 'curso_php_mvc_guias_13_15';
        $usuario = 'root';
        $clave = ''; // Escribe aquí tu contraseña de MySQL si root tiene una.
        $dsn = "mysql:host={$host};dbname={$db};charset=utf8mb4";

        return new PDO($dsn, $usuario, $clave, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }
}
