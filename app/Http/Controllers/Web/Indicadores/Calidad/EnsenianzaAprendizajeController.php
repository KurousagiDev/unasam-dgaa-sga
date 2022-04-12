<?php

namespace App\Http\Controllers\Web\Indicadores\Calidad;

use App\Alumno;
use DB;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Trabajador;

class EnsenianzaAprendizajeController extends Controller
{
    public function estudiante(Request $request)
    {
        $this->validate($request, [
            'codigo' => 'required'
        ]);

        return $this->convierteModeloAObjeto(DB::connection('sqlsrv')->selectOne('EXEC indicadores.kw_calidad_proceso_ensenianza_aprendizaje_01 ?', [$request->get('codigo')]));
    }
    public function cursos($tipo, Request $request)
    {
        $data = 'No registrado';

        if ($tipo === 'escuela') {
            $data = DB::connection('sqlsrv')->select('EXEC indicadores.kw_calidad_proceso_ensenianza_aprendizaje_escuela_02 ?', [$request->get('escuela')]);
            $data = $this->convierteConsultaAObjeto($data);
        }
        if ($tipo === 'facultad') {
            $data = DB::connection('sqlsrv')->select('EXEC indicadores.kw_calidad_proceso_ensenianza_aprendizaje_facultad_02 ?', [$request->get('facultad')]);
            $data = $this->convierteConsultaAObjeto($data);
        }

        return $data;
    }
    public function estudiantes($tipo, Request $request)
    {
        if ($tipo === 'escuela') {
            return DB::connection('sqlsrv')->select('EXEC indicadores.kw_calidad_proceso_ensenianza_aprendizaje_escuela_03 ?', [$request->get('escuela')]);
        }
        if ($tipo === 'facultad') {
            return DB::connection('sqlsrv')->select('EXEC indicadores.kw_calidad_proceso_ensenianza_aprendizaje_facultad_03 ?', [$request->get('facultad')]);
        }
        return 'No registrado';
    }

    public function escuela($numero, Request $request)
    {
        $semestre = $this->inicializarSemestre($request);

        return rand(10, 200);
        $resultados = DB::connection('sqlsrv')->select('EXEC indicadores.kw_calidad_proceso_ensenianza_aprendizaje_escuela_' . $numero . ' ?, ?', [$request->get('escuela'), $semestre]);
        $resultados = $this->convierteConsultaAObjeto($resultados);
        return $resultados;
    }
    public function facultad($numero, Request $request)
    {
        $semestre = $this->inicializarSemestre($request);

        return rand(10, 200);
        $resultados = DB::connection('sqlsrv')->select('EXEC indicadores.kw_calidad_proceso_ensenianza_aprendizaje_facultad_' . $numero . ' ?, ?', [$request->get('facultad'), $semestre]);
        $resultados = $this->convierteConsultaAObjeto($resultados);
        return $resultados;
    }
}
