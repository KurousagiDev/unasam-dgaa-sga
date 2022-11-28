<?php

namespace App\Http\Controllers\Web\Indicadores\Calidad;

use App\Alumno;
use DB;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Models\Indicadores\Calidad\Api\Requerimiento;
use App\Trabajador;

class ExtraController extends Controller
{

    public function indicador($numero, Request $request)
    {
        $semestre = $this->inicializarSemestre($request);

        $url = substr($request->url(), strlen(config('app.url')), strlen($request->url()));
        $indicador = Requerimiento::where('url', $url)->first();

        $resultados = '';

        if ($indicador && $indicador->implementado) {
            if ($indicador->salida === 'object') {
                $resultados = DB::connection('sqlsrv')->select('EXEC indicadores.kw_calidad_extra_' . $numero . ' ?', [$semestre]);
                $resultados = $this->convierteConsultaAObjeto($resultados);
            } else {
                $resultados = DB::connection('sqlsrv')->selectOne('EXEC indicadores.kw_calidad_extra_' . $numero . ' ?', [$semestre]);
                $resultados = $this->convierteModeloAObjeto($resultados);
                $resultados = isset($resultados['cantidad']) ? $resultados['cantidad'] : 'No registrado';
            }
        }

        return $resultados;
    }

    public function indicador36(Request $request)
    {
        $semestre = $this->inicializarSemestre($request);

        $url = substr($request->url(), strlen(config('app.url')), strlen($request->url()));
        $indicador = Requerimiento::where('url', $url)->first();

        $resultados = '';
        $numero = '36';

        if ($indicador && $indicador->implementado) {
            if ($indicador->salida === 'object') {
                $resultados = DB::connection('sqlsrv')->select('EXEC indicadores.kw_calidad_extra_' . $numero . ' ?, ?', [$semestre, $request->get('alumno')]);
                $resultados = $this->convierteConsultaAObjeto($resultados);
            } else {
                $resultados = DB::connection('sqlsrv')->selectOne('EXEC indicadores.kw_calidad_extra_' . $numero . ' ?, ?', [$semestre, $request->get('alumno')]);
                $resultados = $this->convierteModeloAObjeto($resultados);
                $resultados = isset($resultados['cantidad']) ? $resultados['cantidad'] : 'No registrado';
            }
        }

        return $resultados;
    }

    public function indicador37(Request $request)
    {
        $semestre = $this->inicializarSemestre($request);

        $url = substr($request->url(), strlen(config('app.url')), strlen($request->url()));
        $indicador = Requerimiento::where('url', $url)->first();

        $resultados = '';
        $numero = '37';

        if ($indicador && $indicador->implementado) {
            if ($indicador->salida === 'object') {
                $resultados = DB::connection('sqlsrv')->select('EXEC indicadores.kw_calidad_extra_' . $numero . ' ?', [$request->get('alumno')]);
                $resultados = $this->convierteConsultaAObjeto($resultados);
            } else {
                $resultados = DB::connection('sqlsrv')->selectOne('EXEC indicadores.kw_calidad_extra_' . $numero . ' ?', [$request->get('alumno')]);
                $resultados = $this->convierteModeloAObjeto($resultados);
                $resultados = isset($resultados['cantidad']) ? $resultados['cantidad'] : 'No registrado';
            }
        }

        return $resultados;
    }
}
