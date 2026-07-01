<?php

namespace Integracion\Http\Controllers\Especificos;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;
use Response;

class BibliotecaController extends Controller
{
    /**
     * Valid API token for authentication.
     *
     * @var string
     */
    private $validApiToken = 'biblioteca_api_token_2025';

    /**
     * Validate API token from query params.
     *
     * @param Request $request
     * @return bool
     */
    private function validateApiToken(Request $request)
    {
        $this->validApiToken = env('API_TOKEN_BIBLIOTECA', $this->validApiToken);
        $token = $request->get('apitoken');
        return $token === $this->validApiToken;
    }

    public function todo(Request $request)
    {
        $estudiantes = DB::connection('sqlsrv')->select('EXEC indicadores.usako_integracion_api_biblioteca', []);
        $estudiantes = $this->convierteConsultaAObjeto($estudiantes);
        return $estudiantes;
    }

    /**
     * Obtiene un matriculado de biblioteca por DNI.
     *
     * @param string $dni
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function matriculado($dni, Request $request)
    {
        if (!$this->validateApiToken($request)) {
            return response()->json(['error' => 'Invalid or missing API token'], 401);
        }

        $estudiantes = DB::connection('sqlsrv')->select('EXEC indicadores.usako_integracion_api_biblioteca_matriculado ?', [$dni]);
        $estudiantes = collect($this->convierteConsultaAObjeto($estudiantes));
        return Response::json($estudiantes->first());
    }

    /**
     * Obtiene todos los matriculados de biblioteca con filtros opcionales.
     *
     * Filtros:
     * - semestre (opcional, por defecto settings.semestre)
     * - escuela (opcional)
     *
     * @param Request $request
     * @return \Illuminate\Support\Collection
     */
    public function matriculadosTodo(Request $request)
    {
        if (!$this->validateApiToken($request)) {
            return response()->json(['error' => 'Invalid or missing API token'], 401);
        }

        $semestre = $request->get('semestre', config('settings.semestre'));
        $escuela = $request->get('escuela', null);
        $estudiantes = DB::connection('sqlsrv')->select('EXEC indicadores.usako_integracion_api_biblioteca_matriculados ?', [$semestre]);
        $estudiantes = $this->convierteConsultaAObjeto($estudiantes);

        if ($escuela) {
            $estudiantes = $estudiantes->filter(function ($estudiante) use ($escuela) {
                return $estudiante->escuela == $escuela;
            });
        }

        return $estudiantes;
    }

    /**
     * Obtiene un docente de biblioteca por DNI.
     *
     * @param string $dni
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function docente($dni, Request $request)
    {
        if (!$this->validateApiToken($request)) {
            return response()->json(['error' => 'Invalid or missing API token'], 401);
        }

        $docentes = DB::connection('sqlsrv')->select('EXEC indicadores.usako_integracion_api_biblioteca_docente ?', [$dni]);
        $docente = collect($this->convierteConsultaAObjeto($docentes));
        return Response::json($docente->first());
    }

    /**
     * Obtiene todos los docentes de biblioteca por departamento.
     *
     * @param string $departamento
     * @param Request $request
     * @return \Illuminate\Support\Collection
     */
    public function docentesTodo($departamento, Request $request)
    {
        if (!$this->validateApiToken($request)) {
            return response()->json(['error' => 'Invalid or missing API token'], 401);
        }

        $docentes = DB::connection('sqlsrv')->select('EXEC indicadores.usako_integracion_api_biblioteca_docentes ?', [$departamento]);
        $docentes = collect($this->convierteConsultaAObjeto($docentes));
        return $docentes;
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
