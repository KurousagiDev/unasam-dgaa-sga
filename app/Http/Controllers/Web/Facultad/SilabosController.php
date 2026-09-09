<?php

namespace App\Http\Controllers\Web\Facultad;

use App\Curso;
use App\CursoProgramado;
use App\DepartamentoAcademico;
use App\Escuela;
use App\Semestre;
use App\Silabo;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class SilabosController extends Controller
{
    public function silabosC($facultad, $semestre)
    {
        $nums = DB::connection('sqlsrv')->select('sga.kv_silabos_escuela ? ,?', [$semestre, $facultad]);
        $nums = $this->convierteConsultaAObjeto($nums);
        $totali = $nums->sum('total_ingresado');
        $totalv = $nums->sum('total_validado');
        $totalnov = $nums->sum('total_no_validado');
        $totalc = $nums->sum('num_cursos');
        $totals = $nums->sum('num_secciones');
        $facultades = user()->facultades;
        $semestres = Semestre::where('Semestre', '>=', '2019-1')->orderBy('Semestre', 'Desc')->get();

        return view('app.facultad.silabos_escuela.competencias', compact('facultad', 'facultades', 'nums', 'semestres', 'totalc', 'totals', 'totali', 'totalv', 'totalnov'));
    }

    public function silabosO($facultad, $semestre)
    {
        $silabosD = array();
        $escuelas = Escuela::where('facultad_id', $facultad)->get();
        foreach ($escuelas as $esc) {
            array_push($silabosD, ['escuela_id' => $esc->escuela_id, 'escuela' => $esc->nombre,
                'num_sr' => Silabo::select('escuela_id', 'curso', 'seccion')
                    ->where('semestre', $semestre)
                    ->where('escuela_id', $esc->escuela_id)
                    ->count('seccion'),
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
        $silabosD = $this->convierteConsultaAObjeto($silabosD);
        $totalc = $silabosD->sum('num_cursos');
        $totals = $silabosD->sum('num_secciones');
        $totali = $silabosD->sum('num_sr');
        $facultades = user()->facultades;
        $semestres = Semestre::where('Semestre', '>=', '2016-1')->orderBy('Semestre', 'Desc')->get();
        return view('app.facultad.silabos_escuela.objetivos', compact('facultad', 'facultades', 'silabosD', 'semestres', 'totalc', 'totals', 'totali'));
    }

    public function silabosDC($facultad, $semestre)
    {
        $nums = DB::connection('sqlsrv')->select('sga.kv_silabos_competencia_departamento ? ,?', [$semestre, $facultad]);
        $nums = $this->convierteConsultaAObjeto($nums);
        $totalr = $nums->sum('total_registrado');
        $totalc = $nums->sum('total_cursos');
        $totals = $nums->sum('total_secciones');
        $facultades = user()->facultades;
        $semestres = Semestre::where('Semestre', '>=', '2019-0')->orderBy('Semestre', 'Desc')->get();
        return view('app.facultad.silabos_departamento.competencias', compact('facultad', 'facultades', 'nums', 'semestres', 'totalc', 'totals', 'totalr'));

    }

    public function silabosDO($facultad, $semestre)
    {
        $departamentos = DepartamentoAcademico::where('facultad_id', $facultad)->get();
        $silabos = array();
        $facultades = user()->facultades;
        $semestres = Semestre::where('Semestre', '>=', '2019-0')->orderBy('Semestre', 'Desc')->get();
        foreach ($departamentos as $dep) {
            $cursos = Curso::Programados($semestre)
                ->select('Curso.DepartamentoAcademico as DepartamentoAcademico', 'Curso.Curso', 'Curso.Curricula', 'CursoProgramado.Seccion', 'CursoProgramado.CursoProgramado as CursoProgramado')
                ->where('Curso.DepartamentoAcademico', $dep->id)
                ->distinct()->get();
            foreach ($cursos as $cu) {
                array_push($silabos, ['departamento_id' => $dep->id, 'departamento' => $dep->nombre,
                    'curso_programado_id' => $cu->CursoProgramado,
                    'c_silabo' => Silabo::where('curso', $cu->Curso)
                        ->where('seccion', $cu->Seccion)
                        ->where('curricula', $cu->Curricula)
                        ->where('semestre', $semestre)
                        ->count()]);
            }
        }
        $silabos = $this->convierteConsultaAObjeto($silabos);
        $totalc =$cursos->count('curso');
        $total = $silabos->count();
        $total_silabosi = $silabos->where('c_silabo', '1')->count();
        $total_silabosni = $silabos->where('c_silabo', '0')->count();
        $silabos = $silabos->groupBy('departamento_id');
        $silabos = collect($silabos);
        $silabos->map(function ($silabo) {
            $silabo->silabos_dep = $silabo->count();
            $silabo->silabosi_dep = $silabo->where('c_silabo', '1')->count();
            $silabo->silabosni_dep = $silabo->where('c_silabo', '0')->count();
            return $silabo;
        });

        return view('app.facultad.silabos_departamento.objetivos', compact('facultad', 'total','totalc', 'total_silabosi', 'silabos', 'total_silabosni', 'facultades', 'semestres','departamentos'));
    }
}
