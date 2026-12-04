<?php
declare(strict_types=1);

class EmpresaController
{
    private EmpresaModel $modelo;

    public function __construct(EmpresaModel $modelo)
    {
        $this->modelo = $modelo;
    }

    public function registrar(array $datos): array
    {
        $errores = [];

        // Recibir y limpiar los datos.
        $razonSocial = trim((string) ($datos["razon_social"] ?? ""));
        $nit = trim((string) ($datos["nit"] ?? ""));
        $correo = trim((string) ($datos["correo"] ?? ""));
        $telefono = trim((string) ($datos["telefono"] ?? ""));
        $ciudad = trim((string) ($datos["ciudad"] ?? ""));

        // Validar razón social.
        $razonSocial = filter_var(
            $razonSocial,
            FILTER_SANITIZE_FULL_SPECIAL_CHARS
        );

        if ($razonSocial === "" || mb_strlen($razonSocial) < 3) {
            $errores[] = "La razón social debe tener al menos 3 caracteres.";
        }

        // Validar NIT.
        if (!preg_match('/^[0-9]{6,15}(-[0-9])?$/', $nit)) {
            $errores[] = "El NIT debe contener entre 6 y 15 números y un dígito de verificación opcional.";
        }

        // Validar correo.
        if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            $errores[] = "El correo electrónico no es válido.";
        }

        // Validar teléfono.
        if (!preg_match('/^[0-9+\-\s]{7,20}$/', $telefono)) {
            $errores[] = "El teléfono no tiene un formato válido.";
        }

        // Validar ciudad.
        $ciudad = filter_var(
            $ciudad,
            FILTER_SANITIZE_FULL_SPECIAL_CHARS
        );

        if ($ciudad === "" || mb_strlen($ciudad) < 2) {
            $errores[] = "Debes ingresar una ciudad válida.";
        }

        // Si hay errores, no se registra.
        if (!empty($errores)) {
            return [
                "exito" => false,
                "mensaje" => "Verifica los datos ingresados.",
                "errores" => $errores
            ];
        }

        // Enviar los datos al modelo.
        try {
            $this->modelo->registrar(
                $razonSocial,
                $nit,
                $correo,
                $telefono,
                $ciudad
            );

            return [
                "exito" => true,
                "mensaje" => "La empresa fue registrada correctamente.",
                "errores" => []
            ];

        } catch (RuntimeException $error) {
            return [
                "exito" => false,
                "mensaje" => $error->getMessage(),
                "errores" => []
            ];
        }
    }

    public function listar(): array
    {
        return $this->modelo->obtenerTodas();
    }
}