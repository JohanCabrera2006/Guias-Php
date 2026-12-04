<?php
declare(strict_types=1);
require_once __DIR__.'/models/Conexion.php'; require_once __DIR__.'/models/UsuarioModel.php'; require_once __DIR__.'/controllers/FormularioController.php';
(new FormularioController())->manejarSolicitud();
