<?php

namespace App\EntryPoints\REST\v1\Controllers;

use App\Application\Empleo\Services\EmpleoService;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Str;

class EmpleoController extends Controller
{
    public function __construct(private EmpleoService $service) {}

    public function index()
    {
        return response()->json($this->service->list());
    }

    public function show(string $id)
    {
        $empleo = $this->service->getById($id);
        if (!$empleo) return response()->json(['message' => 'No encontrado'], 404);
        
        return response()->json([
            'id' => $empleo->id()->value(),
            'nombre' => $empleo->nombre(),
            'sueldo' => $empleo->sueldo()->value()
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:255',
            'sueldo' => 'required|numeric|min:0.01',
        ]);

        $id = (string) Str::uuid();

        $this->service->create($id, $data['nombre'], (float) $data['sueldo']);
        return response()->json(['message' => 'Empleo creado', 'id' => $id], 201);
    }

    public function update(Request $request, string $id)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:255',
            'sueldo' => 'required|numeric|min:0.01',
        ]);
        $this->service->update($id, $data['nombre'], (float) $data['sueldo']);
        return response()->json(['message' => 'Empleo actualizado']);
    }

    public function destroy(string $id)
    {
        $this->service->delete($id);
        return response()->json(['message' => 'Empleo eliminado']);
    }
}