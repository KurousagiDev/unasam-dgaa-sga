<?php

namespace Integracion\Http\Controllers\Especificos;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;

class EgresadosController extends Controller
{
    public function matriculados($semestre, Request $request)
    {
        $estudiantes = DB::connection('sqlsrv')->select('EXEC indicadores.usako_integracion_api_egresados_estudiantes_semestre ?', [$semestre]);
        $estudiantes = $this->convierteConsultaAObjeto($estudiantes);
        return $estudiantes;
    }
    public function matriculadosTodo(Request $request)
    {       
        $estudiantes = DB::connection('sqlsrv')->select('EXEC indicadores.usako_integracion_api_egresados_estudiantes', []);
        $estudiantes = $this->convierteConsultaAObjeto($estudiantes);
        return $estudiantes;
    }

    public function matriculadosEscuela($semestre, $escuela, Request $request)
    {
        $estudiantes = DB::connection('sqlsrv')->select('EXEC indicadores.usako_integracion_api_egresados_estudiantes_semestre_escuela ?,?', [$semestre, (int)$escuela]);
        $estudiantes = $this->convierteConsultaAObjeto($estudiantes);
        return $estudiantes;
    }
    public function matriculadosSoloEscuela($escuela, Request $request)
    {
        $estudiantes = DB::connection('sqlsrv')->select('EXEC indicadores.usako_integracion_api_egresados_estudiantes_escuela ?', [(int)$escuela]);
        $estudiantes = $this->convierteConsultaAObjeto($estudiantes);
        return $estudiantes;
    }
}
