<?php
declare(strict_types=1);

session_start();

// Cargar las clases desde sus carpetas correspondientes.
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/EmpresaModel.php';
require_once __DIR__ . '/../controllers/EmpresaController.php';

// Crear el token CSRF de la sesión.
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$csrfToken = $_SESSION['csrf_token'];

$resultado = [
    'exito' => false,
    'mensaje' => '',
    'errores' => []
];

$empresas = [];

try {
    $database = new Database();
    $conexion = $database->conectar();

    $modelo = new EmpresaModel($conexion);
    $controlador = new EmpresaController($modelo);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $tokenRecibido = (string) ($_POST['csrf_token'] ?? '');

        if (!hash_equals($csrfToken, $tokenRecibido)) {
            $resultado['mensaje'] = 'La solicitud no es válida. Recarga la página.';
        } else {
            $resultado = $controlador->registrar($_POST);
        }
    }

    $empresas = $controlador->listar();

} catch (Throwable $error) {
    error_log('Error en el sistema MVC: ' . $error->getMessage());
    $resultado['mensaje'] = 'Ocurrió un problema al procesar la solicitud. Revisa la conexión y los registros de errores.';
}

require __DIR__ . '/../views/empresas/formulario.php';
