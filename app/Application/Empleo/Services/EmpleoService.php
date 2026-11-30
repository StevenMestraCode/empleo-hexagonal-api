<?php

namespace App\Application\Empleo\Services;

use App\Domain\Empleo\EmpleoModel;
use App\Domain\Empleo\Ports\EmpleoRepositoryPort;
use App\Domain\Empleo\ValueObjects\EmpleoId;
use App\Domain\Empleo\ValueObjects\EmpleoSueldo;

class EmpleoService
{
    
    public function __construct(private EmpleoRepositoryPort $repository) {}

    public function create(string $id, string $nombre, float $sueldo): void
    {
        $empleo = new EmpleoModel(new EmpleoId($id), $nombre, new EmpleoSueldo($sueldo));
        $this->repository->save($empleo);
    }

    public function getById(string $id): ?EmpleoModel
    {
        return $this->repository->findById($id);
    }

    public function list(): array
    {
        return $this->repository->findAll();
    }

    public function update(string $id, string $nombre, float $sueldo): void
    {
        $empleo = new EmpleoModel(new EmpleoId($id), $nombre, new EmpleoSueldo($sueldo));
        $this->repository->update($empleo);
    }

    public function delete(string $id): void
    {
        $this->repository->delete($id);
    }
}