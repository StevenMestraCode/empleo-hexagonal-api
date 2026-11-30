<?php

namespace App\Domain\Empleo\Ports;

use App\Domain\Empleo\EmpleoModel;

interface EmpleoRepositoryPort
{
    public function save(EmpleoModel $empleo): void;
    public function findById(string $id): ?EmpleoModel;
    public function findAll(): array;
    public function update(EmpleoModel $empleo): void;
    public function delete(string $id): void;
}