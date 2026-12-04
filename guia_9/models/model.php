<?php
declare(strict_types=1);



class EnlacesPaginas
{
    
    public static function enlacesPaginasModel(string $enlacesModel): string
    {
        return match ($enlacesModel) {
            "nosotros" => "views/modules/nosotros.php",
            "servicios" => "views/modules/servicios.php",
            "contactenos" => "views/modules/contactenos.php",
            "index" => "views/modules/inicio.php",
            default => "views/modules/inicio.php"
        };
    }
}
