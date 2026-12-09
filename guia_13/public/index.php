<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/UsuarioModel.php';
require_once __DIR__ . '/../controllers/UsuarioController.php';
require_once __DIR__ . '/../views/helpers.php';
try {
    $modelo = new UsuarioModel(Database::conectar());
    (new UsuarioController($modelo))->listar();
} catch (PDOException $error) {
    http_response_code(500);
    echo 'No fue posible conectar con MySQL. Revisa config/Database.php.';
    error_log($error->getMessage());
}
