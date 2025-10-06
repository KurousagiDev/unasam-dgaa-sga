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

}
