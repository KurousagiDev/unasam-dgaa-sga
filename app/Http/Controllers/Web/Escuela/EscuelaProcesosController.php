<?php

namespace App\Http\Controllers\Web\Escuela;

use App\Escuela;
use App\Models\Sga\EscuelaProceso;
use App\Models\Sga\Proceso;
use App\Rendimiento;
use App\Semestre;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class EscuelaProcesosController extends Controller
{
    public function index(Request $request)
    {
        $semestre = $this->inicializarSemestre($request);
        $semestres = Semestre::orderBy('Semestre', 'Desc')->get();
        $procesos = Proceso::orderBy('id')->get();

        $escuelas = $this->escuelasVisibles($semestre);

        $asignacionesRaw = EscuelaProceso::where('semestre_id', $semestre)
            ->whereIn('escuela_id', $escuelas->pluck('id'))
            ->get();

        $asignaciones = [];
        foreach ($asignacionesRaw as $item) {
            $asignaciones[$item->escuela_id][$item->proceso_id] = (bool) $item->permitido;
        }

        return view('pages.escuelas.procesos.index', compact('escuelas', 'semestres', 'semestre', 'procesos', 'asignaciones'));
    }

    protected function escuelasVisibles($semestre)
    {
        $escuelasConRendimiento = Rendimiento::where('Semestre', $semestre)
            ->distinct()
            ->pluck('Escuela');

        return Escuela::whereIn('escuela_id', $escuelasConRendimiento)
            ->whereIn('id', user()->escuelas()->pluck('id'))
            ->orderBy('nombre', 'Asc')
            ->get();
    }
}
