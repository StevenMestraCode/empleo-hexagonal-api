<?php

namespace App\Domain\Empleo\ValueObjects;

use InvalidArgumentException;

final class EmpleoSueldo
{
    private float $value;

    public function __construct(float $value)
    {
        if ($value <= 0) {
            throw new InvalidArgumentException("El sueldo debe ser mayor a cero");
        }
        $this->value = $value;
    }

    public function value(): float { return $this->value; }
}