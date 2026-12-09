<?php
declare(strict_types=1);

// Guía 15: interpreta la acción solicitada y delega al controlador responsable.
final class RouterController
{
    public function __construct(
        private FormularioController $formulario,
        private UsuarioController $usuarios
    ) {}

    public function ejecutar(string $accion): void
    {
        switch ($accion) {
            case 'listar':
                $this->usuarios->listar();
                break;
            case 'editar':
                $this->usuarios->formularioEditar();
                break;
            case 'actualizar':
                $this->usuarios->actualizar();
                break;
            case 'eliminar':
                $this->usuarios->eliminar();
                break;
            case 'inicio':
            default:
                $this->formulario->inicio();
                break;
        }
    }
}
