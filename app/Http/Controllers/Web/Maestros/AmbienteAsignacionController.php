<?php

namespace App\Http\Controllers\Web\Maestros;

use App\Http\Controllers\Controller;
use App\Models\Maestros\Ambiente;
use App\Models\Maestros\TipoHorario;
use App\Semestre;
use Illuminate\Http\Request;

class AmbienteAsignacionController extends Controller
{
    public function index(Request $request)
    {
        $semestre = $this->inicializarSemestre($request);
        $semestres = Semestre::orderBy('Semestre', 'Desc')->get();
        $tiposHorario = TipoHorario::where('Activo', 1)->orderBy('TipoHorario')->get();
        $tipoHorario = $request->get('tipo_horario', $tiposHorario->first() ? $tiposHorario->first()->TipoHorario : '01');

        $ambientes = Ambiente::where('Activo', 1)->orderBy('Ambiente')->get();
        $escuelas = user()->escuelas()->orderBy('nombre', 'Asc')->get();

        $ambientesCatalogo = $ambientes->map(function ($a) {
            return [
                'ambiente' => trim($a->Ambiente),
                'etiqueta' => trim($a->Ambiente) . ' — ' . $a->Descripcion,
            ];
        })->values();

        $escuelasCatalogo = $escuelas->map(function ($e) {
            return [
                'id' => $e->id,
                'etiqueta' => $e->nombre . ' (' . $e->abreviatura . ')',
            ];
        })->values();

        return view('pages.ambientes.asignacion.index', compact(
            'semestre', 'semestres', 'tiposHorario', 'tipoHorario', 'ambientes', 'escuelas',
            'ambientesCatalogo', 'escuelasCatalogo'
        ));
    }
}
