<?php

namespace App\Http\Controllers\Web\Facultad;

use App\CursoProgramado;
use App\DepartamentoAcademico;
use App\Escuela;
use App\Formula;
use App\Semestre;
use App\Silabo;
use App\Trabajador;
use Carbon\Carbon;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class RecursosController extends Controller
{
    public function formulas($facultad, $semestre)
    {
        $facultades = user()->facultades;
        $semestres =Semestre::where('Semestre', '>=', '2016-1')->orderBy('Semestre', 'Desc')->get();
        $cargas = array();

        $escuelas = Escuela::where('facultad_id', $facultad)->get();
        foreach ($escuelas as $esc) {
            array_push($cargas, ['escuela_id' => $esc->escuela_id, 'escuela' => $esc->nombre,
                'num_fr' => CursoProgramado::where('semestre', $semestre)
                    ->where('Escuela', $esc->escuela_id)
                    ->with('formulas')
                    ->distinct()
                    ->count(),
                'num_secciones' => CursoProgramado::select('Escuela', 'Curso', 'Seccion')
                    ->where('Semestre', $semestre)
                    ->where('Escuela', $esc->escuela_id)
                    ->count('Seccion'),
                'num_cursos' => CursoProgramado::select('Escuela', 'Curso', 'Seccion')
                    ->where('Semestre', $semestre)
                    ->where('Escuela', $esc->escuela_id)
                    ->distinct()
                    ->count('Curso')]);
        }
        dd($cargas);
        dd(CursoProgramado::withCount(['formulas'])
            ->where('Semestre', $semestre)
            ->where('escuela', '25')
            ->count());

        return view('app.facultad.recursos.formulas', compact('facultad', 'facultades', 'semestres'));
    }

    public function notas()
    {
        $facultades = user()->facultades;
        $semestres = Semestre::all();
        return view('app.facultad.recursos.notas', compact('facultad', 'facultades', 'semestres'));
    }

    public function plan_semanal($facultad,$semestre, Request $request)
    {
        $departamentos=DepartamentoAcademico::where('facultad_id', $facultad)->get();
        $cantidad = $this->asignarVariable('cantidad', 50, $request);
        foreach ($departamentos as $dep){}
        $trabajadores = Trabajador::conCarga($semestre)
            ->select('Trabajador.DepartamentoAcademico', 'Trabajador.Trabajador',
                'Trabajador.Trabajador as codigo', 'Trabajador.NombreCompleto')
            ->where('DepartamentoAcademico', $dep->id)
            ->distinct()->get()->take($cantidad);
        $fecha_fin = $this->asignarVariable('fecha_fin', Carbon::now(), $request);
        $trabajadores->map(function ($trabajador) use ($semestre, $fecha_fin) {
            $trabajador->departamento = $trabajador->departamento ? $trabajador->departamento->nombre : '--No encontrado--';
            $trabajador->legajo = $trabajador->docente($semestre)->select('id')->where('created_at', '<=', $fecha_fin)->count();
            $trabajador->actividad_semestral = $trabajador->actividad_semestral($semestre)->withTrashed()->select('id')->where('created_at', '<=', $fecha_fin)->count();
            $trabajador->cursos = $trabajador->cursoprogramado($semestre)
                ->select('CursoProgramado.CursoProgramado', 'CursoProgramado.Escuela', 'CursoProgramado.Curricula', 'CursoProgramado.Curso', 'CursoProgramado.Seccion', 'CursoProgramado.Semestre')
                ->get();
            $trabajador->silabo = collect([
                'total' => $trabajador->cursoprogramado($semestre)->count(),
                'formulas' => $trabajador->cursos->filter(function ($curso) {
                    return $curso->formula == true;
                })->count(),
                'notas' => $trabajador->cursos->filter(function ($curso) {
                    return $curso->notas == true;
                })->count(),
                'silabos' => $trabajador->cursos->filter(function ($curso) {
                    return $curso->silabo == true;
                })->count(),
            ]);
            return $trabajador;
        });

        dd($trabajadores->count('silabo'));
        return $trabajadores;
    }
}
