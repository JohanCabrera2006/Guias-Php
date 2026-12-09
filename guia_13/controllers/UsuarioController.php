<?php
declare(strict_types=1);
require_once __DIR__ . '/../models/UsuarioModel.php';
final class UsuarioController {
    public function __construct(private UsuarioModel $modelo) {}
    public function listar(): void {
        $usuarios = $this->modelo->obtenerTodosUsuarios();
        require __DIR__ . '/../views/modules/usuarios.php';
    }
}
