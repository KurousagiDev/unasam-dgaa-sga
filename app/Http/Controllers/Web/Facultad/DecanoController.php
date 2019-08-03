<?php

namespace App\Http\Controllers\web\Facultad;

use App\Departamento;
use App\DepartamentoAcademico;
use App\Escuela;
use App\Semestre;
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

    public function silabosE($facultad,$semestre)
    {
        $nums=DB::connection('sqlsrv')->select('sga.kv_silabos_escuela ? ,?', [$semestre, $facultad]);
        $nums=$this->convierteConsultaAObjeto($nums);
        $totali=$nums->sum('total_ingresado');
        $totalv=$nums->sum('total_validado');
        $totalnov=$nums->sum('total_no_validado');
        $facultades = user()->facultades;
        $semestres = Semestre::all();

        return view('app.facultad.silabos.escuela', compact('facultad', 'facultades', 'nums', 'semestres', 'totali', 'totalv','totalnov'));
    }

    public function silabosD()
    {

    }
}
