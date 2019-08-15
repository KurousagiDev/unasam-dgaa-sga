<?php

namespace App\Http\Controllers\Web\Facultad;

use App\Curso;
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
        $cargas=$this->convierteConsultaAObjeto($cargas);
        dd($cargas);

        return view('app.facultad.recursos.formulas', compact('facultad', 'facultades', 'semestres'));
    }

    public function notas()
    {
        $facultades = user()->facultades;
        $semestres = Semestre::all();
        return view('app.facultad.recursos.notas', compact('facultad', 'facultades', 'semestres'));
    }

    public function plan_semanal($facultad,$semestre)
    {
        $departamentos=DepartamentoAcademico::select('id','nombre')
        ->where('facultad_id', $facultad)->where('activo',1)->get();
        $formulas=array();
        foreach ($departamentos as $dep) {
            $cursos = Curso::Programados($semestre)
                ->select('Curso.DepartamentoAcademico as DepartamentoAcademico','Curso.Curso','CursoProgramado.Seccion', 'CursoProgramado.CursoProgramado as CursoProgramado')
                ->where('DepartamentoAcademico', $dep->id)
                ->distinct()->get();
            foreach ($cursos as $cu){
                array_push($formulas,['departamento_id'=>$dep->id,'departamento'=>$dep->nombre,
                    'curso_programado_id'=>$cu->CursoProgramado,
                    'c_formulas'=>Formula::where('curso_programado_id',$cu->CursoProgramado)
                        ->count(),
                    'c-notas'=>Formula::where('curso_programado_id',$cu->CursoProgramado)
                        ->where('modificado', 1)
                        ->count()]);
            }
        }
        $formulas=$this->convierteConsultaAObjeto($formulas);
        $resultados=array();
        foreach ($departamentos as $dep){
            array_push($resultados,['departamento_id'=>$dep->id,'departamento'=>$dep->nombre,
               'cant_formulas'=>$formulas->where('departamento_id',$dep->id)->count() ]);
        }
        $total_secciones=$formulas->count();
        $total_formulas_ingresadas=$formulas->count()-$formulas->where('c_formulas','0')->count();
        dd($formulas);
        return view('app.facultad.recursos.notas', compact('facultad', 'facultades', 'semestres'));

    }
}
