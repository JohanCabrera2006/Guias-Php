<?php
declare(strict_types=1);

class EmpresaModel
{
    private PDO $conexion;

    public function __construct(PDO $conexion)
    {
        $this->conexion = $conexion;
    }

    public function registrar(
        string $razonSocial,
        string $nit,
        string $correo,
        string $telefono,
        string $ciudad
    ): bool {
        $sql = "INSERT INTO empresas
                (razon_social, nit, correo, telefono, ciudad)
                VALUES
                (:razon_social, :nit, :correo, :telefono, :ciudad)";

        try {
            $consulta = $this->conexion->prepare($sql);

            $consulta->bindValue(
                ":razon_social",
                $razonSocial,
                PDO::PARAM_STR
            );

            $consulta->bindValue(
                ":nit",
                $nit,
                PDO::PARAM_STR
            );

            $consulta->bindValue(
                ":correo",
                $correo,
                PDO::PARAM_STR
            );

            $consulta->bindValue(
                ":telefono",
                $telefono,
                PDO::PARAM_STR
            );

            $consulta->bindValue(
                ":ciudad",
                $ciudad,
                PDO::PARAM_STR
            );

            return $consulta->execute();

        } catch (PDOException $error) {
            error_log("Error al registrar empresa: " . $error->getMessage());

            throw new RuntimeException(
                "No fue posible registrar la empresa."
            );
        }
    }

    public function obtenerTodas(): array
    {
        $sql = "SELECT id_empresa, razon_social, nit, correo,
                       telefono, ciudad, fecha_registro
                FROM empresas
                ORDER BY id_empresa DESC";

        try {
            $consulta = $this->conexion->prepare($sql);
            $consulta->execute();

            return $consulta->fetchAll();

        } catch (PDOException $error) {
            error_log("Error al consultar empresas: " . $error->getMessage());

            throw new RuntimeException(
                "No fue posible consultar las empresas."
            );
        }
    }
}