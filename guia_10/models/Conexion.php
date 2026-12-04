<?php
declare(strict_types=1);
class Conexion {
 private string $host='localhost'; private string $db='cursophp_adso'; private string $usuario='root'; private string $clave='';
 public function conectar(): PDO {
  return new PDO("mysql:host={$this->host};dbname={$this->db};charset=utf8mb4",$this->usuario,$this->clave,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]);
 }
}
