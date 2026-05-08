<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class ProcesosAutomaticosController extends Controller
{
    /**
     * Valid API token for authentication
     */
    private $validApiToken = 'sga_api_token_2025';

    /**
     * Validate API token
     *
     * @param Request $request
     * @return bool
     */
    private function validateApiToken(Request $request)
    {
        $this->validApiToken = env('API_TOKEN_PROCESOS_AUTOMATICOS', $this->validApiToken);
        $token = $request->get('apitoken');
        return $token === $this->validApiToken;
    }

    /**
     * Sincronizar egresados para grados y titulos
     * Envía la lista general de egresados 
     * TODO: Encontrar un metodo en que solo se envia la diferencial de egresados
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function sincronizarEgresados(Request $request)
    {
        if (!$this->validateApiToken($request)) {
            return response()->json(['error' => 'Invalid or missing API token'], 401);
        }
        $semestre = $this->inicializarSemestre($request);

        $egresados = DB::connection('sqlsrv')->select('EXEC procesos.usako_exporta_egresados_para_grados_y_titulos ?', [$semestre]);
        $egresados = $this->convierteConsultaAObjeto($egresados);

        return $egresados;
    }

    /**
     * Sincronizar curriculas.
     * Nombre tentativo del procedimiento: procesos.usako_exporta_curriculas
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse|array
     */
    public function sincronizarCurriculas(Request $request)
    {
        if (!$this->validateApiToken($request)) {
            return response()->json(['error' => 'Invalid or missing API token'], 401);
        }

        $curriculas = DB::connection('sqlsrv')->select('EXEC procesos.usako_exporta_curriculas');
        $curriculas = $this->convierteConsultaAObjeto($curriculas);

        return $curriculas;
    }

    /**
     * Sincronizar facultades.
     * Nombre tentativo del procedimiento: procesos.usako_exporta_facultades
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse|array
     */
    public function sincronizarFacultades(Request $request)
    {
        if (!$this->validateApiToken($request)) {
            return response()->json(['error' => 'Invalid or missing API token'], 401);
        }

        $facultades = DB::connection('sqlsrv')->select('EXEC procesos.usako_exporta_facultades');
        $facultades = $this->convierteConsultaAObjeto($facultades);

        return $facultades;
    }

    /**
     * Sincronizar semestres.
     * Nombre tentativo del procedimiento: procesos.usako_exporta_semestres
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse|array
     */
    public function sincronizarSemestres(Request $request)
    {
        if (!$this->validateApiToken($request)) {
            return response()->json(['error' => 'Invalid or missing API token'], 401);
        }

        $semestres = DB::connection('sqlsrv')->select('EXEC procesos.usako_exporta_semestres');
        $semestres = $this->convierteConsultaAObjeto($semestres);

        return $semestres;
    }

}
