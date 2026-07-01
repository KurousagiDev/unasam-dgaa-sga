<?php

namespace App\Http\Controllers\Web\Alumno;

use App\Alumno;
use App\Http\Controllers\Controller;
use App\Services\Alumno\TransferenciaBarrancaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TransferenciaBarrancaController extends Controller
{
    private $transferenciaBarrancaService;

    public function __construct(TransferenciaBarrancaService $transferenciaBarrancaService)
    {
        $this->transferenciaBarrancaService = $transferenciaBarrancaService;
    }

    public function create(Alumno $alumno)
    {
        $this->authorizeForUser(user(), 'manageAsAdmin', $alumno);

        return view('app.alumno.transferencia_barranca.create', compact('alumno'));
    }

    public function buscar()
    {
        return view('app.alumno.transferencia_barranca.buscar');
    }

    public function previsionBusqueda(Request $request)
    {
        $codigoBarranca = $request->input('alumno_barranca');
        if (!$codigoBarranca) {
            return response()->json(['message' => 'Debe ingresar el codigo del alumno de Barranca.'], 422);
        }

        try {
            $prevision = $this->transferenciaBarrancaService->prevision($codigoBarranca);
        } catch (\Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json($prevision);
    }

    public function ejecutarBusqueda(Request $request)
    {
        $codigoBarranca = $request->input('alumno_barranca');
        if (!$codigoBarranca) {
            return response()->json(['message' => 'Debe ingresar el codigo del alumno de Barranca.'], 422);
        }

        try {
            $resultado = $this->transferenciaBarrancaService->ejecutar($codigoBarranca, user()->getId());
            $this->registrarAuditoria($request, null, $codigoBarranca, $resultado);
        } catch (\Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json([
            'message' => 'Transferencia ejecutada correctamente.',
            'resultado' => $resultado,
        ]);
    }

    public function prevision(Alumno $alumno, Request $request)
    {
        $this->authorizeForUser(user(), 'manageAsAdmin', $alumno);

        $codigoBarranca = $request->input('alumno_barranca', $alumno->alumno);
        try {
            $prevision = $this->transferenciaBarrancaService->prevision($codigoBarranca);
        } catch (\Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json($prevision);
    }

    public function ejecutar(Alumno $alumno, Request $request)
    {
        $this->authorizeForUser(user(), 'manageAsAdmin', $alumno);

        $codigoBarranca = $request->input('alumno_barranca', $alumno->alumno);

        try {
            $resultado = $this->transferenciaBarrancaService->ejecutar($codigoBarranca, user()->getId());
            $this->registrarAuditoria($request, $alumno, $codigoBarranca, $resultado);
        } catch (\Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json([
            'message' => 'Transferencia ejecutada correctamente.',
            'resultado' => $resultado,
        ]);
    }

    private function registrarAuditoria(Request $request, $alumno, $codigoBarranca, array $resultado)
    {
        try {
            DB::connection('sqlsrv')->table('audit.alumno_transferencias_barranca')->insert([
                'alumno_id' => $alumno ? $alumno->alumno : $codigoBarranca,
                'alumno_barranca' => $codigoBarranca,
                'usuario_id' => user()->getId(),
                'usuario_type' => get_class(user()),
                'ip' => $request->ip(),
                'device' => $request->cookie('laravel_device_new') ?: 'Not set',
                'resultado_json' => json_encode($resultado),
            ]);
        } catch (\Throwable $e) {
            Log::warning('No se pudo registrar auditoria de transferencia Barranca', [
                'alumno_id' => $alumno ? $alumno->alumno : $codigoBarranca,
                'alumno_barranca' => $codigoBarranca,
                'error' => $e->getMessage(),
            ]);
        }
    }
}
