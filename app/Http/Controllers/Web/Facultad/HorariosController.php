<?php

namespace App\Http\Controllers\Web\Facultad;

use App\Escuela;
use App\Semestre;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class HorariosController extends Controller
{
    public function distribucion($facultad, $semestre)
    {
        $dist = DB::connection('sqlsrv')->select('sga.kv_distribucion_horarios ? ,?', [$semestre, $facultad]);
        $dist = $this->convierteConsultaAObjeto($dist);
        $escuelas = Escuela::where('facultad_id', $facultad)->get();
        $facultades = user()->facultades;
        $semestres = Semestre::where('Semestre', '>=', '2016-1')->orderBy('Semestre', 'Desc')->get();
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
        $semestres = Semestre::where('Semestre', '>=', '2016-1')->orderBy('Semestre', 'Desc')->get();
        $total = $modi->sum('total');
        $totalmodi = $modi->sum('cantidad');
        return view('app.facultad.horarios.modificaciones', compact('facultad', 'facultades', 'modi', 'semestres', 'total', 'totalmodi'));

    }
}
