<?php
declare(strict_types=1);
require_once __DIR__.'/../config/database.php';
class UsuarioModel { private PDO $conexion; public function __construct(){ $this->conexion=(new Database())->conectar(); } public function obtenerPorEmail(string $email): array|false { $stmt=$this->conexion->prepare('SELECT id,usuario,email,password,rol FROM usuarios WHERE email=:email LIMIT 1'); $stmt->bindParam(':email',$email,PDO::PARAM_STR); $stmt->execute(); return $stmt->fetch(); } }
