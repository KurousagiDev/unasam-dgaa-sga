<?php

namespace App\Http\Controllers\Api\Maestros;

use App\Http\Controllers\Controller;
use App\Models\Maestros\Ambiente;
use Illuminate\Http\Request;

class AmbienteMaestroController extends Controller
{
    public function index()
    {
        return Ambiente::with(['lugar', 'tipoAmbiente'])
            ->orderBy('Ambiente')
            ->get();
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'Ambiente' => 'required',
            'Descripcion' => 'required',
            'Capacidad' => 'required|integer',
            'TipoAmbiente' => 'required',
        ]);

        $data = $request->only([
            'Sede', 'Ambiente', 'Capacidad', 'Descripcion', 'TipoAmbiente', 'Lugar', 'Activo', 'Pabellon'
        ]);

        $data['Sede'] = isset($data['Sede']) && $data['Sede'] !== '' ? $data['Sede'] : '01';
        $data['Activo'] = isset($data['Activo']) ? (int) $data['Activo'] : 1;

        if (Ambiente::findPorClave($data['Sede'], $data['Ambiente'])) {
            return response(['message' => 'Ya existe un ambiente con esa sede y código'], 422);
        }

        $item = Ambiente::create($data);

        return response(['message' => 'Ambiente creado', 'item' => $item], 201);
    }

    public function show($sede, $ambiente)
    {
        $item = Ambiente::with(['lugar', 'tipoAmbiente'])->findPorClave($sede, $ambiente);

        if (!$item) {
            return response(['message' => 'No encontrado'], 404);
        }

        return response(['item' => $item]);
    }

    public function update(Request $request, $sede, $ambiente)
    {
        $item = Ambiente::findPorClave($sede, $ambiente);

        if (!$item) {
            return response(['message' => 'No encontrado'], 404);
        }

        $this->validate($request, [
            'Descripcion' => 'required',
            'Capacidad' => 'required|integer',
            'TipoAmbiente' => 'required',
        ]);

        $item->update($request->only([
            'Capacidad', 'Descripcion', 'TipoAmbiente', 'Lugar', 'Activo', 'Pabellon'
        ]));

        return response(['message' => 'Ambiente actualizado', 'item' => $item]);
    }

    public function destroy($sede, $ambiente)
    {
        $item = Ambiente::findPorClave($sede, $ambiente);

        if (!$item) {
            return response(['message' => 'No encontrado'], 404);
        }

        $item->delete();

        return response(['message' => 'Ambiente eliminado']);
    }
}
