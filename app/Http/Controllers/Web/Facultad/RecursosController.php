<?php

namespace App\Http\Controllers\Web\Facultad;

use App\Curso;
use Illuminate\Support\Collection as Collection;
use App\CursoProgramado;
use App\DepartamentoAcademico;
use App\Docente;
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
    public function index($facultad,$semestre)
    {
        $departamentos=DepartamentoAcademico::select('id','nombre')
        ->where('facultad_id', $facultad)->where('activo',1)->get();
        $semestres =Semestre::where('Semestre', '>=', '2016-1')->orderBy('Semestre', 'Desc')->get();
        $facultades = user()->facultades;
        $formulas=array();
        $legajos=array();
        foreach ($departamentos as $dep) {
            $cursos = Curso::Programados($semestre)
                ->select('Curso.DepartamentoAcademico as DepartamentoAcademico','CursoProgramado.TrabajadorTeoria as trabajador',
                    'Curso.Curso','CursoProgramado.Seccion', 'CursoProgramado.CursoProgramado as CursoProgramado')
                ->where('Curso.DepartamentoAcademico', $dep->id)
                ->distinct()->get();
            foreach ($cursos as $cu){
                array_push($formulas,['departamento_id'=>$dep->id,'departamento'=>$dep->nombre,
                    'curso_programado_id'=>$cu->CursoProgramado,
                    'trabajador'=>$cu->trabajador,
                    'c_formulas'=>Formula::where('curso_programado_id',$cu->CursoProgramado)
                        ->count(),
                    'c_notas'=>Formula::where('curso_programado_id',$cu->CursoProgramado)
                        ->where('modificado', 1)
                        ->count()
                    ]);
            }
            array_push($legajos,['departamento_id'=>$dep->id,'departamento'=>$dep->nombre,
                'c_legajo'=>Docente::where('semestre',$semestre)
                    ->where('departamento_academico',$dep->id)
                    ->distinct('trabajador')
                    ->count(),
                'c_docentes'=>Curso::Programados($semestre)->where('Curso.DepartamentoAcademico', $dep->id)
                ->distinct('CursoProgramado.TrabajadorTeoria')->count('CursoProgramado.TrabajadorTeoria')
            ]);
        }
        $formulas=$this->convierteConsultaAObjeto($formulas);
        $total_secciones=$formulas->count();
        $total_formulas_ingresadas=$formulas->count()-$formulas->where('c_formulas','0')->count();
        $total_notas_ingresadas=$formulas->count()-$formulas->where('c_notas','0')->count();
        $formulas=$formulas->groupBy('departamento_id');
        $formulas=collect($formulas);
        $formulas->map(function ($formula){
            $formula->formulas_dep=$formula->count();
            $formula->formulasni_dep=$formula->where('c_formulas','0')->count();
            $formula->notasnoi=$formula->where('c_notas','0')->count();
            return $formula;
        });
        $legajos=$this->convierteConsultaAObjeto($legajos);
        $total_legajos=$legajos->sum('c_legajo');
        $total_docentes=$legajos->sum('c_docentes');
        return view('app.facultad.recursos.index', compact('facultad','total_notas_ingresadas','legajos','total_legajos','total_docentes','total_formulas_ingresadas','total_secciones','departamentos', 'facultades', 'semestres','formulas'));

    }
}
