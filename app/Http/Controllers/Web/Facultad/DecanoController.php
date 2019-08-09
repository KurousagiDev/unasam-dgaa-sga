<?php

namespace App\Http\Controllers\web\Facultad;

use App\CursoProgramado;
use App\Departamento;
use App\DepartamentoAcademico;
use App\Escuela;
use App\Formula;
use App\Semestre;
use App\Silabo;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class DecanoController extends Controller
{

    public function index($facultad)
    {
        $facultad = user()->facultades()->findOrFail($facultad);
        $Escuelas = user()->escuelas;
        return view('app.facultad.plan.index', compact('Escuelas', 'facultad'));
    }

    public function requeridos($facultad, $semestre)
    {
        $requeridos = DB::connection('sqlsrv')->select('sga.kv_materias_requeridas ? ,?', [$semestre, $facultad]);
        $requeridos = $this->convierteConsultaAObjeto($requeridos);
        $escuelas = Escuela::where('facultad_id', $facultad)->get();
        $facultades = user()->facultades;
        $semestres = Semestre::all();
        return view('app.facultad.materias.materias_escuela', compact('requeridos', 'escuelas', 'facultades', 'semestres'));

    }

    public function aperturadas($facultad, $semestre)
    {
        $requeridos = DB::connection('sqlsrv')->select('sga.kv_materias_solicitadas ? ,?', [$semestre, $facultad]);
        $requeridos = $this->convierteConsultaAObjeto($requeridos);
        $departamentos = DepartamentoAcademico::where('facultad_id', $facultad)->where('activo', 1)->get();
        $facultades = user()->facultades;
        $semestres = Semestre::all();
        return view('app.facultad.materias.materias_departamento', compact('requeridos', 'departamentos', 'facultades', 'semestres'));
    }

    public function distribucion($facultad, $semestre)
    {
        $dist = DB::connection('sqlsrv')->select('sga.kv_distribucion_horarios ? ,?', [$semestre, $facultad]);
        $dist = $this->convierteConsultaAObjeto($dist);
        $escuelas = Escuela::where('facultad_id', $facultad)->get();
        $facultades = user()->facultades;
        $semestres = Semestre::all();
        $totalM = $dist->where('turno', 'M')->sum('horas_registradas');
        $totalT = $dist->where('turno', 'T')->sum('horas_registradas');
        $dia = array(['cod' => 'LU', 'dia' => 'Lunes'], ['cod' => 'MA', 'dia' => 'Martes'],
            ['cod' => 'MI', 'dia' => 'Miércoles'], ['cod' => 'JU', 'dia' => 'Jueves'],
            ['cod' => 'VI', 'dia' => 'Viernes'], ['cod' => 'SA', 'dia' => 'Sábado']);
        $dia = $this->convierteConsultaAObjeto($dia);
        $totalLU = 0;
        $totalMA = 0;
        $totalMI = 0;
        $totalJU = 0;
        $totalVI = 0;
        $totalSA = 0;
        $num_ambientes = $dist->first()->num_ambientes;
        $total = $dist->sum('horas_registradas');
        if ($total == 0) {
            $total = 1;
        }

        foreach ($dist as $d) {
            if ($d->dia == 'LU') {
                $totalLU += $d->horas_registradas;
            }
            if ($d->dia == 'MA') {
                $totalMA += $d->horas_registradas;
            }
            if ($d->dia == 'MI') {
                $totalMI += $d->horas_registradas;
            }
            if ($d->dia == 'JU') {
                $totalJU += $d->horas_registradas;
            }
            if ($d->dia == 'VI') {
                $totalVI += $d->horas_registradas;
            }
            if ($d->dia == 'SA') {
                $totalSA += $d->horas_registradas;
            }
        }
        return view('app.facultad.horarios.distribucion', compact('facultad', 'facultades', 'dist', 'semestres', 'dist', 'escuelas', 'num_ambientes', 'total', 'totalM', 'totalT', 'totalLU', 'totalMA', 'totalMI', 'totalJU', 'totalVI', 'totalSA', 'dia'));
    }

    public function modificacion($facultad, $semestre)
    {
        $modi = DB::connection('sqlsrv')->select('inteligencia.kv_horarios_modificados ? ,?', [$facultad, $semestre]);
        $modi = $this->convierteConsultaAObjeto($modi);
        $facultades = user()->facultades;
        $semestres = Semestre::all();
        $total = $modi->sum('total');
        $totalmodi = $modi->sum('cantidad');
        return view('app.facultad.horarios.modificaciones', compact('facultad', 'facultades', 'modi', 'semestres', 'total', 'totalmodi'));

    }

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
        $semestres = Semestre::all();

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
        $semestres = Semestre::all();
        return view('app.facultad.silabos_escuela.objetivos', compact('facultad', 'facultades', 'silabosD', 'semestres', 'totalc', 'totals', 'totali'));
    }
    public function silabosDC($facultad, $semestre){
        $nums = DB::connection('sqlsrv')->select('sga.kv_silabos_competencia_departamento ? ,?', [$semestre, $facultad]);
        $nums = $this->convierteConsultaAObjeto($nums);
        $totalr = $nums->sum('total_registrado');
        $totalc = $nums->sum('total_cursos');
        $totals = $nums->sum('total_secciones');
        $facultades = user()->facultades;
        $semestres = Semestre::all();
        return view('app.facultad.silabos_departamento.competencias', compact('facultad', 'facultades', 'nums', 'semestres', 'totalc', 'totals', 'totalr'));

    }
    public function silabosDO($semestre,$facultad){


        return view('app.facultad.silabos_departamento.objetivos', compact('facultad', 'facultades', 'nums', 'semestres', 'totalc', 'totals', 'totalr'));

    }
    public function formulas($facultad, $semestre)
    {
        $facultades = user()->facultades;
        $semestres = Semestre::all();
        $cargas = array();

        $escuelas = Escuela::where('facultad_id', $facultad)->get();
        foreach ($escuelas as $esc) {
            array_push($cargas, ['escuela_id' => $esc->escuela_id, 'escuela' => $esc->nombre,
                'num_fr' => CursoProgramado::where('semestre', $semestre)
                    ->where('Escuela', $esc->escuela_id)
                    ->withCount('formulas')
                    ->distinct()
                    ->count('CursoProgramado'),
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

    public function plan_semanal()
    {
        $facultades = user()->facultades;
        $semestres = Semestre::all();
        return view('app.facultad.recursos.plan_accion', compact('facultad', 'facultades', 'semestres'));
    }
}
