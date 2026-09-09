<?php

namespace App\Http\Controllers\Web\Maestros;

use App\Escuela;
use App\Http\Controllers\Controller;
use App\Models\Maestros\Ambiente;
use App\Models\Maestros\AmbienteSemestre;
use App\Models\Maestros\TipoHorario;
use App\Semestre;
use Illuminate\Http\Request;
use PDF;

class AmbienteAsignacionReporteController extends Controller
{
    const SEDE = '01';

    public function index(Request $request)
    {
        $semestre = $this->inicializarSemestre($request);
        $semestres = Semestre::orderBy('Semestre', 'Desc')->get();
        $tiposHorario = TipoHorario::where('Activo', 1)->orderBy('TipoHorario')->get();
        $tipoHorario = $request->get('tipo_horario', $tiposHorario->first() ? $tiposHorario->first()->TipoHorario : '01');
        $modo = $request->get('modo', 'escuela');

        $ambientes = Ambiente::where('Activo', 1)->orderBy('Ambiente')->get();
        $escuelas = user()->escuelas()->orderBy('nombre', 'Asc')->get();

        return view('pages.ambientes.reporte.index', compact(
            'semestre', 'semestres', 'tiposHorario', 'tipoHorario', 'modo', 'ambientes', 'escuelas'
        ));
    }

    public function pdf(Request $request)
    {
        $this->validate($request, [
            'modo' => 'required|in:escuela,ambiente',
            'semestre' => 'required',
            'tipo_horario' => 'required',
        ]);

        $modo = $request->get('modo');
        $semestre = $request->get('semestre');
        $tipoHorario = $request->get('tipo_horario');
        $semestreObj = Semestre::find($semestre);
        $tipoHorarioObj = TipoHorario::where('TipoHorario', $tipoHorario)->first();

        if ($modo === 'escuela') {
            $secciones = $this->seccionesPorEscuela($semestre, $tipoHorario, $request->get('escuela_id'));
            $tituloReporte = 'Ambientes por escuela';
        } else {
            $secciones = $this->seccionesPorAmbiente($semestre, $tipoHorario, trim($request->get('ambiente')));
            $tituloReporte = 'Escuelas por ambiente';
        }

        $nombreArchivo = $tituloReporte . ' - ' . $semestre . '.pdf';

        return PDF::loadView('pages.ambientes.reporte.pdf', [
            'secciones' => $secciones,
            'tituloReporte' => $tituloReporte,
            'semestre' => $semestreObj,
            'tipoHorario' => $tipoHorarioObj,
            'modo' => $modo,
        ])->stream($nombreArchivo);
    }

    protected function seccionesPorEscuela($semestre, $tipoHorario, $escuelaId = null)
    {
        $escuelas = user()->escuelas()->orderBy('nombre', 'Asc');

        if ($escuelaId) {
            $escuelas = $escuelas->where('id', $escuelaId);
        }

        $escuelas = $escuelas->get();
        $secciones = [];

        foreach ($escuelas as $escuela) {
            $ambientesAsignados = AmbienteSemestre::where('Sede', self::SEDE)
                ->where('Semestre', $semestre)
                ->where('TipoHorario', $tipoHorario)
                ->where('Escuela', $escuela->escuela_id)
                ->pluck('Ambiente')
                ->all();

            $ambientes = Ambiente::with(['tipoAmbiente', 'lugar'])
                ->where('Sede', self::SEDE)
                ->whereIn('Ambiente', $ambientesAsignados)
                ->orderBy('Ambiente')
                ->get();

            $secciones[] = [
                'titulo' => $escuela->nombre,
                'subtitulo' => $escuela->abreviatura,
                'filas' => $ambientes->map(function ($ambiente) {
                    return [
                        trim($ambiente->Ambiente),
                        $ambiente->Descripcion,
                        $ambiente->Capacidad,
                        $ambiente->tipoAmbiente ? $ambiente->tipoAmbiente->Descripcion : trim($ambiente->TipoAmbiente),
                        $ambiente->lugar ? $ambiente->lugar->Descripcion : (trim($ambiente->Lugar) ?: '--'),
                        $ambiente->Pabellon ?: '--',
                    ];
                })->all(),
            ];
        }

        return $secciones;
    }

    protected function seccionesPorAmbiente($semestre, $tipoHorario, $codigoAmbiente = null)
    {
        $ambientes = Ambiente::where('Activo', 1)->orderBy('Ambiente');

        if ($codigoAmbiente) {
            $ambientes = $ambientes->where('Ambiente', $codigoAmbiente);
        }

        $ambientes = $ambientes->get();
        $escuelasVisibles = user()->escuelas()->orderBy('nombre', 'Asc')->get()->keyBy('escuela_id');
        $secciones = [];

        foreach ($ambientes as $ambiente) {
            $escuelasAsignadas = AmbienteSemestre::where('Sede', self::SEDE)
                ->where('Semestre', $semestre)
                ->where('TipoHorario', $tipoHorario)
                ->where('Ambiente', trim($ambiente->Ambiente))
                ->pluck('Escuela')
                ->all();

            $filas = [];
            foreach ($escuelasAsignadas as $escuelaId) {
                if (!isset($escuelasVisibles[$escuelaId])) {
                    continue;
                }
                $escuela = $escuelasVisibles[$escuelaId];
                $filas[] = [
                    $escuela->nombre,
                    $escuela->abreviatura,
                ];
            }

            if ($codigoAmbiente || count($filas) > 0) {
                $secciones[] = [
                    'titulo' => trim($ambiente->Ambiente) . ' — ' . $ambiente->Descripcion,
                    'subtitulo' => 'Capacidad: ' . $ambiente->Capacidad,
                    'filas' => $filas,
                ];
            }
        }

        return $secciones;
    }
}
