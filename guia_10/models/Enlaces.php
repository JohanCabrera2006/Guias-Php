<?php
declare(strict_types=1);
class Enlaces {
 public static function obtenerRuta(string $action): string {
  $rutas=['inicio'=>'views/modules/inicio.php','registro'=>'views/modules/registro.php','ingreso'=>'views/modules/ingreso.php','usuarios'=>'views/modules/usuarios.php','perfil'=>'views/modules/perfil.php'];
  return $rutas[$action] ?? 'views/modules/error404.php';
 }
}
