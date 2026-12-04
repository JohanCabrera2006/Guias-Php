<?php
declare(strict_types=1);
require_once __DIR__.'/Conexion.php';
class UsuarioModel extends Conexion {
 public function registrarUsuario(array $datos): bool {
  $pdo=$this->conectar(); $sql='INSERT INTO usuarios (usuario,password,email) VALUES (:usuario,:password,:email)'; $stmt=$pdo->prepare($sql);
  $usuario=$datos['usuario']; $password=$datos['password']; $email=$datos['email'];
  $stmt->bindParam(':usuario',$usuario,PDO::PARAM_STR); $stmt->bindParam(':password',$password,PDO::PARAM_STR); $stmt->bindParam(':email',$email,PDO::PARAM_STR); return $stmt->execute();
 }
}
