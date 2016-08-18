<?php

namespace App\Http\Controllers;

use App\Curricula;
use App\Curso;
use App\DetalleMatricula;
use App\Escuela;
use App\Rendimiento;
use Illuminate\Http\Request;

use App\Http\Requests;
use DB;

class ResumenMatriculaController extends Controller
{
    public function proyeccion(Escuela $escuela, Request $request)
    {

        $curricula = $request->has('curricula') ? $request->get('curricula') : Curricula::vigente($escuela)->Curricula;
        $cursos = Curso::where('Escuela', $escuela->getId())->where('Curricula', $curricula)->get();

        $rendimientos = Rendimiento::select('Escuela', 'Curricula', 'Curso', DB::raw('COUNT(Curso) as Numero'))->where('Escuela', $escuela->getId())->where('Curricula', $curricula)->where('Semestre', config('settings')->semestre)
            ->groupBy('Escuela', 'Curricula', 'Curso')->get();

        $prematriculas = DetalleMatricula::select('Escuela', 'Curricula', 'Curso', DB::raw('COUNT(Curso) as Numero'))
            ->where('Escuela', $escuela->getId())->where('Curricula', $curricula)->where('Semestre', config('settings')->semestre)
            ->where('seleccionado', 1)
            ->groupBy('Escuela', 'Curricula', 'Curso')->get();

        $cursos->transform(function ($curso) use ($rendimientos, $prematriculas) {
            $curso->valor = $curso->ciclo->Valor;
            $curso->Nombre = utf8_encode($curso->Nombre);
            $curso->matriculados = $rendimientos->whereLoose('Curso', $curso->Curso)->first() ? $rendimientos->whereLoose('Curso', $curso->Curso)->first()->Numero : 0;
            $curso->prematriculados = $prematriculas->whereLoose('Curso', $curso->Curso)->first() ? $prematriculas->whereLoose('Curso', $curso->Curso)->first()->Numero : 0;
            return $curso;
        });

        $cursos->sortBy('valor');

        return view('pages.director_escuela.resumen_matricula.create',
            compact('escuela', 'cursos', 'ciclos'));
    }

    public function store(Request $request)
    {
        dd($request->all());
    }
}
