<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/UsuarioModel.php';
require_once __DIR__ . '/../controllers/UsuarioController.php';
require_once __DIR__ . '/../controllers/FormularioController.php';
require_once __DIR__ . '/../controllers/RouterController.php';
require_once __DIR__ . '/../views/helpers.php';

try {
    $conexion = Database::conectar();
    $modeloUsuario = new UsuarioModel($conexion);
    $controladorUsuario = new UsuarioController($modeloUsuario);
    $controladorFormulario = new FormularioController();
    $router = new RouterController($controladorFormulario, $controladorUsuario);

    $accion = isset($_GET['action']) ? (string)$_GET['action'] : 'inicio';
    $router->ejecutar($accion);
} catch (PDOException $error) {
    http_response_code(500);
    echo '<h1>Error de conexión o consulta</h1>';
    echo '<p>Verifica que MySQL esté iniciado, que hayas importado database/crear_base_datos.sql y que config/Database.php tenga la contraseña correcta.</p>';
    // El detalle técnico se registra en el log del servidor, no se muestra al visitante.
    error_log($error->getMessage());
}
