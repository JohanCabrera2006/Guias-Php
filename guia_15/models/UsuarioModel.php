<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/Database.php';

final class UsuarioModel
{
    public function __construct(private PDO $db) {}

    // Guía 13: consulta multirregistro. Solo muestra usuarios activos.
    public function obtenerTodosUsuarios(): array
    {
        $sql = 'SELECT id, nombre, email, rol, fecha_registro
                FROM usuarios WHERE activo = 1 ORDER BY id DESC';
        $consulta = $this->db->prepare($sql);
        $consulta->execute();
        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }

    // Guía 14: obtener un registro activo para precargar el formulario.
    public function obtenerUsuarioPorId(int $id): array|false
    {
        $sql = 'SELECT id, nombre, email, rol FROM usuarios
                WHERE id = :id AND activo = 1 LIMIT 1';
        $consulta = $this->db->prepare($sql);
        $consulta->execute(['id' => $id]);
        return $consulta->fetch(PDO::FETCH_ASSOC);
    }

    public function actualizarUsuario(int $id, string $nombre, string $email, string $rol): bool
    {
        $sql = 'UPDATE usuarios SET nombre = :nombre, email = :email, rol = :rol
                WHERE id = :id AND activo = 1';
        $consulta = $this->db->prepare($sql);
        return $consulta->execute([
            'nombre' => $nombre,
            'email' => $email,
            'rol' => $rol,
            'id' => $id,
        ]);
    }

    // Guía 14: borrado lógico; el registro permanece en MySQL con activo = 0.
    public function eliminarUsuario(int $id): bool
    {
        $sql = 'UPDATE usuarios SET activo = 0 WHERE id = :id AND activo = 1';
        $consulta = $this->db->prepare($sql);
        return $consulta->execute(['id' => $id]);
    }
}
