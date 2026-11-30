<?php

namespace App\Domain\Empleo\ValueObjects;

use InvalidArgumentException;

final class EmpleoId
{
    private string $value;

    public function __construct(string $value)
    {
        if (empty(trim($value))) {
            throw new InvalidArgumentException("El ID no puede estar vacío");
        }
        $this->value = $value;
    }

    public function value(): string { return $this->value; }
}