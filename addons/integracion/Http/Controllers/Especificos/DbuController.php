<?php

namespace Integracion\Http\Controllers\Especificos;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;

class DbuController extends Controller
{
    public function matriculados($semestre, Request $request)
    {
        $estudiantes = DB::connection('sqlsrv')->select('EXEC indicadores.usako_integracion_api_dbu_estudiantes ?', [$semestre]);
        $estudiantes = $this->convierteConsultaAObjeto($estudiantes);
        return $estudiantes;
    }

    public function matriculadosEscuela($semestre, $escuela, Request $request)
    {
        $estudiantes = DB::connection('sqlsrv')->select('EXEC indicadores.usako_integracion_api_dbu_estudiantes_escuela ?,?', [$semestre, (int)$escuela]);
        $estudiantes = $this->convierteConsultaAObjeto($estudiantes);
        return $estudiantes;
    }

    public function datosMatriculado($semestre, $dni, Request $request)
    {
        $estudiantes = DB::connection('sqlsrv')->select('EXEC indicadores.usako_integracion_api_dbu_estudiante_por_dni ?,?', [$semestre, $dni]);
        $estudiantes = $this->convierteConsultaAObjeto($estudiantes);
        return count($estudiantes) > 0 ? $estudiantes[0] : null;
    }
}
