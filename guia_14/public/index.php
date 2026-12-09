<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/UsuarioModel.php';
require_once __DIR__ . '/../controllers/UsuarioController.php';
require_once __DIR__ . '/../controllers/FormularioController.php';
require_once __DIR__ . '/../views/helpers.php';
try {
    $modelo = new UsuarioModel(Database::conectar());
    $usuarios = new UsuarioController($modelo);
    $accion = (string)($_GET['action'] ?? 'inicio');
    switch ($accion) {
        case 'listar': $usuarios->listar(); break;
        case 'editar': $usuarios->formularioEditar(); break;
        case 'actualizar': $usuarios->actualizar(); break;
        case 'eliminar': $usuarios->eliminar(); break;
        default: (new FormularioController())->inicio();
    }
} catch (PDOException $error) {
    http_response_code(500);
    echo 'Error de conexión o consulta. Revisa config/Database.php.';
    error_log($error->getMessage());
}
