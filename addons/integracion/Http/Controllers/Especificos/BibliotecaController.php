<?php

namespace Integracion\Http\Controllers\Especificos;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;

class BibliotecaController extends Controller
{
    public function todo(Request $request)
    {
        $estudiantes = DB::connection('sqlsrv')->select('EXEC indicadores.usako_integracion_api_biblioteca', []);
        $estudiantes = $this->convierteConsultaAObjeto($estudiantes);
        return $estudiantes;
    }

    public function matriculado($dni, Request $request)
    {
        $estudiantes = DB::connection('sqlsrv')->select('EXEC indicadores.usako_integracion_api_biblioteca_matriculado ?', [$dni]);
        $estudiantes = $this->convierteConsultaAObjeto($estudiantes);
        return count($estudiantes) > 0 ? json_encode($estudiantes[0]) : '';
    }

    public function escuela($escuela, Request $request)
    {
        $estudiantes = DB::connection('sqlsrv')->select('EXEC indicadores.usako_integracion_api_biblioteca_escuela ?', [(int)$escuela]);
        $estudiantes = $this->convierteConsultaAObjeto($estudiantes);
        return $estudiantes;
    }
    
    public function facultad($facultad, Request $request)
    {
        $estudiantes = DB::connection('sqlsrv')->select('EXEC indicadores.usako_integracion_api_biblioteca_facultad ?', [(int)$facultad]);
        $estudiantes = $this->convierteConsultaAObjeto($estudiantes);
        return $estudiantes;
    }
}
