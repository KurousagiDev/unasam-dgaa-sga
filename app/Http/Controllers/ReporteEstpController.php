<?php

namespace App\Http\Controllers;

use DB;
use App\Foto;
use App\Alumno;
use App\Silabo;
use App\Escuela;
use App\Formula;
use App\Semestre;
use Carbon\Carbon;
use App\Rendimiento;

use Illuminate\Http\Request;
use Chumper\Zipper\Facades\Zipper;
use Illuminate\Support\Facades\Storage;

class ReporteEstpController extends Controller
{
    
    public function alumnos(Request $request)
    {
        $semestre = $this->inicializarSemestre($request);
        $semestres = Semestre::orderBy('Semestre', 'Desc')->get();

     //   $alumnos = DB::connection('sqlsrv')->select('EXEC sga.kw_estp_alumnos_index ?', [$semestre]);
      //  $alumnos = $this->convierteConsultaAObjeto($alumnos);
        
        return view('app.estp.alumnos', compact( 'semestres', 'semestre'));
    }
    
    public function docentes(Request $request)
    {
        $semestre = $this->inicializarSemestre($request);
        $semestres = Semestre::orderBy('Semestre', 'Desc')->get();

        $docentes = DB::connection('sqlsrv')->select('EXEC sga.kw_estp_docentes_index ?', [$semestre]);
        $docentes = $this->convierteConsultaAObjeto($docentes);
        
        return view('app.estp.docentes', compact('docentes', 'semestres', 'semestre'));
    }

    public function egresados(Request $request)
    {
        $semestre = $this->inicializarSemestre($request);
        $semestres = Semestre::orderBy('Semestre', 'Desc')->get();

        $egresados = DB::connection('sqlsrv')->select('EXEC sga.kw_estp_egresados_index ?', [$semestre]);
        $egresados = $this->convierteConsultaAObjeto($egresados);
        
        return view('app.estp.egresados', compact('egresados', 'semestres', 'semestre'));
    }

}
