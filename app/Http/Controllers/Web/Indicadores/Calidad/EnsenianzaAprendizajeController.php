<?php

namespace App\Http\Controllers\Web\Indicadores\Calidad;

use App\Alumno;
use DB;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Models\Indicadores\Calidad\Api\Requerimiento;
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
    public function indicador_11($tipo, Request $request)
    {
        if ($tipo === 'escuela') {
            $resultados =  DB::connection('sqlsrv')->selectOne('EXEC indicadores.kw_calidad_proceso_ensenianza_aprendizaje_escuela_11 ?, ?, ?, ?', [$request->get('escuela'), $request->get('semestre'), $request->get('fecha_inicio'), $request->get('fecha_fin')]);
            $resultados = $this->convierteModeloAObjeto($resultados);
            $resultados = isset($resultados['cantidad']) ? $resultados['cantidad'] : 'No registrado';
            return $resultados;
        }
        if ($tipo === 'facultad') {
            $resultados =  DB::connection('sqlsrv')->selectOne('EXEC indicadores.kw_calidad_proceso_ensenianza_aprendizaje_facultad_11 ?, ?, ?, ?', [$request->get('facultad'), $request->get('semestre'), $request->get('fecha_inicio'), $request->get('fecha_fin')]);
            $resultados = $this->convierteModeloAObjeto($resultados);
            $resultados = isset($resultados['cantidad']) ? $resultados['cantidad'] : 'No registrado';
            return $resultados;
        }
        return 'No registrado';
    }
    public function indicador_12($tipo, Request $request)
    {
        if ($tipo === 'escuela') {
            $resultados = DB::connection('sqlsrv')->selectOne('EXEC indicadores.kw_calidad_proceso_ensenianza_aprendizaje_escuela_12 ?, ?, ?, ?', [$request->get('escuela'), $request->get('semestre'), $request->get('fecha_inicio'), $request->get('fecha_fin')]);
            $resultados = $this->convierteModeloAObjeto($resultados);
            $resultados = isset($resultados['cantidad']) ? $resultados['cantidad'] : 'No registrado';
            return $resultados;
        }
        if ($tipo === 'facultad') {
            $resultados = DB::connection('sqlsrv')->selectOne('EXEC indicadores.kw_calidad_proceso_ensenianza_aprendizaje_facultad_12 ?, ?, ?, ?', [$request->get('facultad'), $request->get('semestre'), $request->get('fecha_inicio'), $request->get('fecha_fin')]);
            $resultados = $this->convierteModeloAObjeto($resultados);
            $resultados = isset($resultados['cantidad']) ? $resultados['cantidad'] : 'No registrado';
            return $resultados;
        }
        return 'No registrado';
    }

    public function escuela($numero, Request $request)
    {
        $semestre = $this->inicializarSemestre($request);

        $url = substr($request->url(), strlen(config('app.url')), strlen($request->url()));
        $indicador = Requerimiento::where('url', $url)->first();

        $resultados = rand(10, 200);

        if ($indicador && $indicador->implementado) {

            if ($indicador->salida === 'object') {
                $resultados = DB::connection('sqlsrv')->select('EXEC indicadores.kw_calidad_proceso_ensenianza_aprendizaje_escuela_' . $numero . ' ?, ?', [$request->get('escuela'), $semestre]);
                $resultados = $this->convierteConsultaAObjeto($resultados);
            } else {
                $resultados = DB::connection('sqlsrv')->selectOne('EXEC indicadores.kw_calidad_proceso_ensenianza_aprendizaje_escuela_' . $numero . ' ?, ?', [$request->get('escuela'), $semestre]);
                $resultados = $this->convierteModeloAObjeto($resultados);
                $resultados = isset($resultados['cantidad']) ? $resultados['cantidad'] : 'No registrado';
            }
        }

        return $resultados;
    }
    public function facultad($numero, Request $request)
    {
        $semestre = $this->inicializarSemestre($request);

        $url = substr($request->url(), strlen(config('app.url')), strlen($request->url()));
        $indicador = Requerimiento::where('url', $url)->first();

        $resultados = rand(10, 200);

        if ($indicador && $indicador->implementado) {

            if ($indicador->salida === 'object') {
                $resultados = DB::connection('sqlsrv')->select('EXEC indicadores.kw_calidad_proceso_ensenianza_aprendizaje_facultad_' . $numero . ' ?, ?', [$request->get('facultad'), $semestre]);
                $resultados = $this->convierteConsultaAObjeto($resultados);
            } else {
                $resultados = DB::connection('sqlsrv')->selectOne('EXEC indicadores.kw_calidad_proceso_ensenianza_aprendizaje_facultad_' . $numero . ' ?, ?', [$request->get('facultad'), $semestre]);
                $resultados = $this->convierteModeloAObjeto($resultados);
                $resultados = isset($resultados['cantidad']) ? $resultados['cantidad'] : 'No registrado';
            }
        }
        
        return $resultados;
    }
}
