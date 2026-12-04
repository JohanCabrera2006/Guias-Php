<?php
declare(strict_types=1);
require_once __DIR__.'/../models/UsuarioModel.php';
class FormularioController {
 public function manejarSolicitud(): void {
  $mensaje=''; $tipo='error';
  if($_SERVER['REQUEST_METHOD']==='POST') {
   $usuario=trim((string)($_POST['usuario']??'')); $email=trim((string)($_POST['email']??'')); $clave=(string)($_POST['password']??'');
   if($usuario===''||$email===''||$clave===''){$mensaje='Todos los campos son obligatorios.';}
   elseif(!filter_var($email,FILTER_VALIDATE_EMAIL)){$mensaje='Correo electrónico no válido.';}
   elseif(strlen($clave)<8){$mensaje='La contraseña debe tener al menos 8 caracteres.';}
   else { try { (new UsuarioModel())->registrarUsuario(['usuario'=>$usuario,'email'=>$email,'password'=>password_hash($clave,PASSWORD_DEFAULT)]); header('Location: index.php?estado=ok',true,303); exit; } catch(Throwable $e){error_log($e->getMessage());$mensaje='No se pudo registrar. Verifica si el usuario o correo ya existen.';} }
  }
  if(($_GET['estado']??'')==='ok'){$mensaje='Usuario registrado correctamente.';$tipo='exito';}
  require __DIR__.'/../views/registro.php';
 }
}
