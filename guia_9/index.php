<?php
declare(strict_types=1);


require_once __DIR__ . "/controllers/controller.php";
require_once __DIR__ . "/models/model.php";

$mvc = new MVCController();

$mvc->plantilla();
