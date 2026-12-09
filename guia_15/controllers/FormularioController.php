<?php
declare(strict_types=1);

final class FormularioController
{
    // Guía 15: este controlador se limita a presentar la estructura y las vistas generales.
    public function inicio(): void
    {
        require __DIR__ . '/../views/modules/inicio.php';
    }
}
