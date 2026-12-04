<?php
declare(strict_types=1);
class AuthController {
 public function __construct(private UsuarioModel $modelo) {}
 public function iniciarSesion(array $datos): bool {
  $email=trim((string)($datos['email']??'')); $password=(string)($datos['password']??'');
  if(!filter_var($email,FILTER_VALIDATE_EMAIL)||$password===''){$_SESSION['flash']='Credenciales incorrectas.';return false;}
  try{$usuario=$this->modelo->obtenerPorEmail($email);}catch(Throwable $e){error_log($e->getMessage());$_SESSION['flash']='No fue posible procesar el ingreso.';return false;}
  if($usuario===false||!password_verify($password,$usuario['password'])){$_SESSION['flash']='Credenciales incorrectas.';return false;}
  session_regenerate_id(true); $_SESSION['user_id']=(int)$usuario['id']; $_SESSION['user_name']=(string)$usuario['usuario']; $_SESSION['user_rol']=(string)$usuario['rol']; $_SESSION['is_logged']=true; return true;
 }
 public function cerrarSesion(): void { $_SESSION=[]; if(ini_get('session.use_cookies')){$p=session_get_cookie_params();setcookie(session_name(),' ',time()-42000,$p['path'],$p['domain'],$p['secure'],$p['httponly']);} session_destroy(); }
}
