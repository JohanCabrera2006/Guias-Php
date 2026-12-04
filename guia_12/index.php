<?php
declare(strict_types=1);
session_start();
require_once __DIR__.'/config/database.php'; require_once __DIR__.'/models/UsuarioModel.php'; require_once __DIR__.'/middleware/SessionGuard.php'; require_once __DIR__.'/controllers/AuthController.php'; require_once __DIR__.'/controllers/FormularioController.php';
$auth=new AuthController(new UsuarioModel()); (new FormularioController($auth))->manejarSolicitud();
