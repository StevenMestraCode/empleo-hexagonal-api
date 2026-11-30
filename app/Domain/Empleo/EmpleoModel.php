<?php

namespace App\Domain\Empleo;

use App\Domain\Empleo\ValueObjects\EmpleoId;
use App\Domain\Empleo\ValueObjects\EmpleoSueldo;

final class EmpleoModel
{
    public function __construct(
        private EmpleoId $id,
        private string $nombre,
        private EmpleoSueldo $sueldo
    ) {}

    public function id(): EmpleoId { return $this->id; }
    public function nombre(): string { return $this->nombre; }
    public function sueldo(): EmpleoSueldo { return $this->sueldo; }
}