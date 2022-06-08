<?php

namespace App\Http\Controllers\Web\Indicadores\Calidad;

use App\Alumno;
use DB;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Models\Indicadores\Calidad\Api\Requerimiento;
use App\Trabajador;

class TutoriaConsejeriaController extends Controller
{

    public function departamento($numero, Request $request)
    {
        $semestre = $this->inicializarSemestre($request);

        $url = substr($request->url(), strlen(config('app.url')), strlen($request->url()));
        $indicador = Requerimiento::where('url', $url)->first();

        $resultados = rand(10, 200);

        if ($indicador && $indicador->implementado) {
            if ($indicador->salida === 'object') {
                $resultados = DB::connection('sqlsrv')->select('EXEC indicadores.kw_calidad_proceso_tutoria_consejeria_departamento_' . $numero . ' ?, ?', [$request->get('departamento'), $semestre]);
                $resultados = $this->convierteConsultaAObjeto($resultados);
            } else {
                $resultados = DB::connection('sqlsrv')->selectOne('EXEC indicadores.kw_calidad_proceso_tutoria_consejeria_departamento_' . $numero . ' ?, ?', [$request->get('departamento'), $semestre]);
                $resultados = $this->convierteModeloAObjeto($resultados);
                $resultados = isset($resultados['cantidad']) ? $resultados['cantidad'] : 'No registrado';
            }
        }

        return $resultados;
    }
    public function escuela($numero, Request $request)
    {
        $semestre = $this->inicializarSemestre($request);

        $url = substr($request->url(), strlen(config('app.url')), strlen($request->url()));
        $indicador = Requerimiento::where('url', $url)->first();

        $resultados = rand(10, 200);

        if ($indicador && $indicador->implementado) {
            if ($indicador->salida === 'object') {
                $resultados = DB::connection('sqlsrv')->select('EXEC indicadores.kw_calidad_proceso_tutoria_consejeria_escuela_' . $numero . ' ?, ?', [$request->get('escuela'), $semestre]);
                $resultados = $this->convierteConsultaAObjeto($resultados);
            } else {
                $resultados = DB::connection('sqlsrv')->selectOne('EXEC indicadores.kw_calidad_proceso_tutoria_consejeria_escuela_' . $numero . ' ?, ?', [$request->get('escuela'), $semestre]);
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
                $resultados = DB::connection('sqlsrv')->select('EXEC indicadores.kw_calidad_proceso_tutoria_consejeria_facultad_' . $numero . ' ?, ?', [$request->get('facultad'), $semestre]);
                $resultados = $this->convierteConsultaAObjeto($resultados);
            } else {
                $resultados = DB::connection('sqlsrv')->selectOne('EXEC indicadores.kw_calidad_proceso_tutoria_consejeria_facultad_' . $numero . ' ?, ?', [$request->get('facultad'), $semestre]);
                $resultados = $this->convierteModeloAObjeto($resultados);
                $resultados = isset($resultados['cantidad']) ? $resultados['cantidad'] : 'No registrado';
            }
        }

        return $resultados;
    }
}
