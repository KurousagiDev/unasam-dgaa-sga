<?php

namespace App\Http\Controllers\Web\Maestros;

use App\Http\Controllers\Controller;
use App\Models\Maestros\Ambiente;
use App\Models\Maestros\Lugar;
use App\Models\Maestros\TipoAmbiente;

class AmbienteController extends Controller
{
    public function index()
    {
        $ambientes = Ambiente::with(['lugar', 'tipoAmbiente'])
            ->orderBy('Ambiente')
            ->get();

        $ambientesJson = $ambientes->map(function ($a) {
            return [
                'sede' => trim($a->Sede),
                'ambiente' => trim($a->Ambiente),
                'descripcion' => $a->Descripcion,
                'capacidad' => $a->Capacidad,
                'tipo' => $a->tipoAmbiente ? $a->tipoAmbiente->Descripcion : trim($a->TipoAmbiente),
                'lugar' => $a->lugar ? $a->lugar->Descripcion : (trim($a->Lugar) ?: '--'),
                'pabellon' => $a->Pabellon ?: '--',
                'activo' => (bool) $a->Activo,
                'editUrl' => route('ambientes.edit', [trim($a->Sede), trim($a->Ambiente)]),
            ];
        })->values();

        return view('pages.ambientes.index', compact('ambientes', 'ambientesJson'));
    }

    public function create()
    {
        $lugares = Lugar::where('Activo', 1)->orderBy('Descripcion')->get();
        $tiposAmbiente = TipoAmbiente::where('Activo', 1)->orderBy('Descripcion')->get();

        return view('pages.ambientes.create', compact('lugares', 'tiposAmbiente'));
    }

    public function edit($sede, $ambiente)
    {
        $item = Ambiente::findPorClave($sede, $ambiente);

        if (!$item) {
            abort(404);
        }

        $lugares = Lugar::where('Activo', 1)->orderBy('Descripcion')->get();
        $tiposAmbiente = TipoAmbiente::where('Activo', 1)->orderBy('Descripcion')->get();

        return view('pages.ambientes.edit', compact('item', 'lugares', 'tiposAmbiente'));
    }
}
