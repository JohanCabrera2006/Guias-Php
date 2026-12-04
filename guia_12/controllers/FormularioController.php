<?php
declare(strict_types=1);
class FormularioController {
 public function __construct(private AuthController $auth) {}
 public function manejarSolicitud(): void {
  $action=$_GET['action']??'login'; if(!is_string($action)){$action='login';}
  if($action==='login'&&$_SERVER['REQUEST_METHOD']==='POST'){if($this->auth->iniciarSesion($_POST)){header('Location: index.php?action=dashboard',true,303);exit;}}
  if($action==='logout'){$this->auth->cerrarSesion();header('Location: index.php?action=login&salida=ok',true,303);exit;}
  if($action==='dashboard'){SessionGuard::verificar();$vista=__DIR__.'/../views/modules/dashboard.php';}
  elseif($action==='admin'){SessionGuard::protegerPorRol(['ADMIN']);$vista=__DIR__.'/../views/modules/admin.php';}
  elseif($action==='login'){$vista=__DIR__.'/../views/modules/login.php';}
  else{$vista=__DIR__.'/../views/modules/error404.php';}
  $mensaje=(string)($_SESSION['flash']??'');unset($_SESSION['flash']); require __DIR__.'/../views/template.php';
 }
}
