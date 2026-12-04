<?php
declare(strict_types=1);
class FormularioController {
 public function plantilla(): void { require __DIR__.'/../views/template.php'; }
 public function traerPagina(): void {
  $action=$_GET['action']??'inicio'; if(!is_string($action)){$action='inicio';}
  require __DIR__.'/../'.Enlaces::obtenerRuta($action);
 }
}
