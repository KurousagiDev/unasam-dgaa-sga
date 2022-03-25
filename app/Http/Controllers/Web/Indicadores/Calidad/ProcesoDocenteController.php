<?php

namespace App\Http\Controllers\Web\Indicadores\Calidad;

use App\Alumno;
use DB;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Trabajador;

class ProcesoDocenteController extends Controller
{
    public function docente(Request $request)
    {
        $this->validate($request, [
            'codigo' => 'required'
        ]);

        return DB::connection('sqlsrv')->select('EXEC indicadores.kw_calidad_proceso_docente_01 ?', [$request->get('codigo')]);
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

        $resultados = DB::connection('sqlsrv')->selectOne('EXEC indicadores.kw_calidad_proceso_docente_departamento_' . $numero . ' ?, ?', [$request->get('departamento'), $semestre]);
        $resultados = $this->convierteModeloAObjeto($resultados);
        return isset($resultados['cantidad'])?$resultados['cantidad']:'No registrado';
    }
    public function facultad($numero, Request $request)
    {
        $semestre = $this->inicializarSemestre($request);

        $resultados = DB::connection('sqlsrv')->selectOne('EXEC indicadores.kw_calidad_proceso_docente_facultad_' . $numero . ' ?, ?', [$request->get('facultad'), $semestre]);
        $resultados = $this->convierteModeloAObjeto($resultados);
        return isset($resultados['cantidad'])?$resultados['cantidad']:'No registrado';
    }
}
