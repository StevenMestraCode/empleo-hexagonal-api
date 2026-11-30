<?php

namespace App\Infrastructure\Persistence\Eloquent;

use App\Domain\Empleo\EmpleoModel;
use App\Domain\Empleo\Ports\EmpleoRepositoryPort;
use App\Domain\Empleo\ValueObjects\EmpleoId;
use App\Domain\Empleo\ValueObjects\EmpleoSueldo;

class EmpleoRepositoryEloquent implements EmpleoRepositoryPort
{
    public function save(EmpleoModel $empleo): void
    {
        EmpleoEloquent::create([
            'id' => $empleo->id()->value(),
            'nombre' => $empleo->nombre(),
            'sueldo' => $empleo->sueldo()->value(),
        ]);
    }

    public function findById(string $id): ?EmpleoModel
    {
        $row = EmpleoEloquent::find($id);
        if (!$row) return null;
        return $this->toDomain($row);
    }

    public function findAll(): array
    {
        return EmpleoEloquent::all()->map(fn($row) => $this->toDomain($row))->toArray();
    }

    public function update(EmpleoModel $empleo): void
    {
        EmpleoEloquent::where('id', $empleo->id()->value())->update([
            'nombre' => $empleo->nombre(),
            'sueldo' => $empleo->sueldo()->value(),
        ]);
    }

    public function delete(string $id): void
    {
        EmpleoEloquent::destroy($id);
    }

    private function toDomain(EmpleoEloquent $row): EmpleoModel
    {
        return new EmpleoModel(
            new EmpleoId($row->id),
            $row->nombre,
            new EmpleoSueldo((float) $row->sueldo)
        );
    }
}