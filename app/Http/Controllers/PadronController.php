<?php

namespace App\Http\Controllers;

use App\CursoProgramado;
use App\Facultad;
use App\Rendimiento;
use App\Traits\AsignaVariables;
use Illuminate\Http\Request;
use PDF;
use DB;

use App\Http\Requests;

class PadronController extends Controller
{
    use AsignaVariables;

    public function general(Request $request)
    {
        $semestre = $this->inicializarSemestre($request);
        list($intervalo, $nombre, $facultades) = $this->prepareFacultades($request);
        return PDF::loadView('report.padron.general', compact('nombre', 'facultades', 'intervalo', 'semestre'))->stream('Padrón general - ' . $nombre);
    }

    public function especifico(Request $request)
    {
        $semestre = $this->inicializarSemestre($request);

        list($intervalo, $nombre, $facultades) = $this->prepareFacultades($request);
        return PDF::loadView('report.padron.especifico', compact('nombre', 'facultades', 'intervalo', 'semestre'))
            ->stream('Padrón electoral - ' . $nombre);
    }

    /**
     * @param Request $request
     * @return array
     */
    private function prepareFacultades(Request $request)
    {
        $this->validate($request, [
            'facultad' => 'required'
        ]);

        $intervalo = $request->has('intervalo') ? $request->get('intervalo') : 200;

        $nombre = 'Todos las facultades';

        $facultades = Facultad::all();
        if ($request->get('facultad') != 'all') {
            $facultad = Facultad::findOrFail($request->get('facultad'));
            $nombre = $facultad->nombre;
            $facultades = collect([$facultad]);
            return array($intervalo, $nombre, $facultades);
        }
        return array($intervalo, $nombre, $facultades);
    }

    public function alumnosCurso(Request $request)
    {
        $cursos = collect(DB::connection('sqlsrv')->select('EXEC kw_listas_alumnos_guia ?', ['2017-1']));

        $cursos->map(function ($curso) {
            return $curso->alumnos = Rendimiento::select('Rendimiento.Alumno', 'Alumno.NombreCompleto', 'Rendimiento.Vez')
                ->join('Alumno', 'Rendimiento.Alumno', ' = ', 'Alumno.Alumno')
                ->where('Rendimiento.Curso', $curso->Curso)
                ->where('Rendimiento.Semestre', $curso->Semestre)
                ->where('Rendimiento.Sede', $curso->Sede)
                ->where('Rendimiento.Escuela', $curso->Escuela)
                ->where('Rendimiento.Seccion', $curso->Seccion)
                ->orderBy('Alumno.NombreCompleto')->get();
        });

        return PDF::loadView('report.padron.guia_estudiante', compact('cursos'))
            ->stream('Listas de estudiantes.pdf');
    }
}
