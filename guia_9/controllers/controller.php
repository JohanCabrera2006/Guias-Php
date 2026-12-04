<?php
declare(strict_types=1);

/**
 * ARCHIVO: controllers/controller.php
 * DESCRIPCION: Controlador para gestionar la plantilla y la navegacion.
 */

class MVCController
{
    /**
     * Carga la plantilla principal de la aplicacion.
     */
    public function plantilla(): void
    {
        require __DIR__ . "/../views/template.php";
    }

    /**
     * Captura la variable GET y solicita al modelo la ruta permitida.
     */
    public function enlacesPaginasController(): void
    {
        if (isset($_GET["action"]) && is_string($_GET["action"])) {
            $enlacesController = $_GET["action"];
        } else {
            $enlacesController = "index";
        }

        // El modelo valida la accion y devuelve una ruta segura.
        $respuesta = EnlacesPaginas::enlacesPaginasModel($enlacesController);

        // Solo se incluye la ruta que devuelve la lista blanca.
        require __DIR__ . "/../" . $respuesta;
    }
}
