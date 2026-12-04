
<?php
declare(strict_types=1);

class Automovil
{
    private string $marca;
    private string $modelo;
    private string $color;
    private float $velocidad;

    public function __construct(
        string $marca,
        string $modelo,
        string $color,
        float $velocidad = 0
    ) {
        $this->setMarca($marca);
        $this->setModelo($modelo);
        $this->setColor($color);
        $this->setVelocidad($velocidad);
    }

    public function setMarca(string $marca): void
    {
        if (trim($marca) === "") {
            throw new InvalidArgumentException(
                "La marca es obligatoria."
            );
        }

        $this->marca = $marca;
    }

    public function setModelo(string $modelo): void
    {
        if (trim($modelo) === "") {
            throw new InvalidArgumentException(
                "El modelo es obligatorio."
            );
        }

        $this->modelo = $modelo;
    }

    public function setColor(string $color): void
    {
        if (trim($color) === "") {
            throw new InvalidArgumentException(
                "El color es obligatorio."
            );
        }

        $this->color = $color;
    }

    public function setVelocidad(float $velocidad): void
    {
        if ($velocidad < 0) {
            throw new InvalidArgumentException(
                "La velocidad no puede ser negativa."
            );
        }

        $this->velocidad = $velocidad;
    }

    public function getMarca(): string
    {
        return $this->marca;
    }

    public function getModelo(): string
    {
        return $this->modelo;
    }

    public function getColor(): string
    {
        return $this->color;
    }

    public function getVelocidad(): float
    {
        return $this->velocidad;
    }

    public function mostrar(): string
    {
        return "Automóvil: " . $this->marca .
            " " . $this->modelo .
            " | Color: " . $this->color .
            " | Velocidad: " . $this->velocidad . " km/h";
    }
}