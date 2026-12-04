<?php
declare(strict_types=1);
class SessionGuard {
 public static function verificar(): void { if(empty($_SESSION['is_logged'])) { $_SESSION['flash']='Acceso denegado. Inicia sesión.'; header('Location: index.php?action=login'); exit; } }
 public static function protegerPorRol(array $rolesPermitidos): void { self::verificar(); $rol=(string)($_SESSION['user_rol']??''); if(!in_array($rol,$rolesPermitidos,true)){http_response_code(403);echo '<h1>403 - Acceso prohibido</h1><p>No tienes permisos para este módulo.</p>';exit;} }
}
