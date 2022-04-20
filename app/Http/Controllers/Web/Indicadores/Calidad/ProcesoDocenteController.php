<?php

namespace App\Http\Controllers\Web\Indicadores\Calidad;

use App\Alumno;
use DB;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Models\Indicadores\Calidad\Api\Requerimiento;
use App\Trabajador;

class ProcesoDocenteController extends Controller
{
    public function docente(Request $request)
    {
        $this->validate($request, [
            'codigo' => 'required'
        ]);

        return $this->convierteModeloAObjeto(DB::connection('sqlsrv')->selectOne('EXEC indicadores.kw_calidad_proceso_docente_01 ?', [$request->get('codigo')]));
    }
    public function estudiante(Request $request)
    {
        $this->validate($request, [
            'codigo' => 'required'
        ]);

        $alumno = Alumno::select('ApellidoPaterno', 'ApellidoMaterno', 'Nombre', 'NombreCompleto', 'Escuela', 'Facultad', 'Dni', 'Email', 'Telefono', 'Celular', 'correo_institucional')->where('Dni', $request->get('codigo'))->orWhere('codigo', $request->get('codigo'))->firstOrFail();
        $alumno = $this->convierteConsultaAObjeto($alumno);

        return $alumno;
    }
    public function departamento($numero, Request $request)
    {
        $semestre = $this->inicializarSemestre($request);

        $url = substr($request->url(), strlen(config('app.url')), strlen($request->url()));
        $indicador = Requerimiento::where('url', $url)->first();

        $resultados = rand(10, 200);

        if ($indicador && $indicador->implementado) {

            if ($indicador->salida === 'object') {
                $resultados = DB::connection('sqlsrv')->select('EXEC indicadores.kw_calidad_proceso_docente_departamento_' . $numero . ' ?, ?', [$request->get('departamento'), $semestre]);
                $resultados = $this->convierteConsultaAObjeto($resultados);
            } else {
                $resultados = DB::connection('sqlsrv')->selectOne('EXEC indicadores.kw_calidad_proceso_docente_departamento_' . $numero . ' ?, ?', [$request->get('departamento'), $semestre]);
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
                $resultados = DB::connection('sqlsrv')->select('EXEC indicadores.kw_calidad_proceso_docente_facultad_' . $numero . ' ?, ?', [$request->get('departamento'), $semestre]);
                $resultados = $this->convierteConsultaAObjeto($resultados);
            } else {
                $resultados = DB::connection('sqlsrv')->selectOne('EXEC indicadores.kw_calidad_proceso_docente_facultad_' . $numero . ' ?, ?', [$request->get('departamento'), $semestre]);
                $resultados = $this->convierteModeloAObjeto($resultados);
                $resultados = isset($resultados['cantidad']) ? $resultados['cantidad'] : 'No registrado';
            }
        }

        return $resultados;
    }
}
