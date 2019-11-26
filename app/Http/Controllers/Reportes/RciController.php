<?php

namespace App\Http\Controllers\Reportes;

use App\Alumno;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use DB;
use PDF;

class RciController extends Controller
{
    public function index()
    {
        return view('report.admin.rci.index');
    }

    public function printRci(Request $request)
    {
        $replace = $request->has('codigos_exactos') && $request->get('codigos_exactos') == 1;

        $alumnos = $request->get('alumnos');

        if($replace){
            $alumnos = str_replace(".", "", $alumnos);
        }

        $alumnos = str_replace("\r\n", "<br>", $alumnos);
        $alumnos = array_filter(explode('<br>', $alumnos));

        if($replace){
            $alumnos = Alumno::whereIn(DB::raw("REPLACE(Alumno,'.','')"), $alumnos)->get();
        }
        else {
            $alumnos = Alumno::with('escuela')->whereIn('Alumno', $alumnos)->get();
        }

        $alumnos->map(function($alumno){
            $alumno->cursos = DB::connection('sqlsrv')->select('spIT_CAReporteCurricularIntegral ?,?,?', [$alumno->getId(), $alumno->Escuela, $alumno->Curricula]);
            $alumno->cursos = $this->convierteConsultaAObjeto($alumno->cursos);
            return $alumno;
        });
        return PDF::loadView('report.admin.rci.print', compact('alumnos'))->stream('RCI en bloque.pdf');

    }
}
