<?php
declare(strict_types=1);

require_once __DIR__ . '/../models/UsuarioModel.php';

final class UsuarioController
{
    public function __construct(private UsuarioModel $modelo) {}

    public function listar(): void
    {
        $usuarios = $this->modelo->obtenerTodosUsuarios();
        require __DIR__ . '/../views/modules/usuarios.php';
    }

    public function formularioEditar(): void
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id || $id < 1) {
            http_response_code(400);
            exit('Identificador no válido.');
        }
        $usuario = $this->modelo->obtenerUsuarioPorId($id);
        if (!$usuario) {
            http_response_code(404);
            exit('Usuario no encontrado o inactivo.');
        }
        $error = '';
        require __DIR__ . '/../views/modules/editar.php';
    }

    public function actualizar(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Método no permitido.');
        }
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $nombre = trim((string)($_POST['nombre'] ?? ''));
        $email = trim((string)($_POST['email'] ?? ''));
        $rol = (string)($_POST['rol'] ?? 'usuario');

        if (!$id || $id < 1 || $nombre === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)
            || !in_array($rol, ['admin', 'usuario'], true)) {
            http_response_code(422);
            exit('Verifica el ID, nombre, correo y rol enviados.');
        }

        try {
            $this->modelo->actualizarUsuario($id, $nombre, $email, $rol);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                http_response_code(409);
                exit('Ese correo ya está registrado.');
            }
            throw $e;
        }
        header('Location: index.php?action=listar&actualizado=1');
        exit;
    }

    public function eliminar(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Método no permitido.');
        }
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        if (!$id || $id < 1) {
            http_response_code(400);
            exit('Identificador no válido.');
        }
        $this->modelo->eliminarUsuario($id);
        header('Location: index.php?action=listar&eliminado=1');
        exit;
    }
}
