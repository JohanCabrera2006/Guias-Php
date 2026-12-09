<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/Database.php';
final class UsuarioModel {
    public function __construct(private PDO $db) {}
    public function obtenerTodosUsuarios(): array {
        $sql = 'SELECT id, nombre, email, rol, fecha_registro FROM usuarios WHERE activo = 1 ORDER BY id DESC';
        $consulta = $this->db->prepare($sql);
        $consulta->execute();
        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }
}
