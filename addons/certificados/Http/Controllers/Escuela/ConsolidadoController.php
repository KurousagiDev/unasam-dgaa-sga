<?php

namespace Certificados\Http\Controllers\Escuela;

use App\Alumno;
use App\Escuela;
use App\Http\Controllers\Controller;
use App\Models\Sga\Constancia;
use App\Semestre;
use App\Traits\AsignaVariables;
use Barryvdh\Snappy\Facades\SnappyPdf as PDF;
use Carbon\Carbon;
use Certificados\Models\Tramite;
use Faker\Provider\Uuid;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

/**
 * Controlador para que el Director de Escuela gestione la emisión de consolidados
 */
class ConsolidadoController extends Controller
{
    use AsignaVariables;

    /**
     * Muestra el listado de trámites pendientes de consolidado
     *
     * @param  \App\Escuela  $escuela
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function index(Escuela $escuela, Request $request)
    {
        $semestre = $this->inicializarSemestre($request);
        list($escuelas, $semestres) = $this->inicializarSelectorEscuelas();

        return view('certificados::app.escuela.consolidados.index', compact('escuela', 'semestre', 'escuelas', 'semestres'));
    }

    /**
     * Obtiene la lista de trámites pendientes de consolidado para una escuela
     * Usa el procedimiento certificados.usako_tramites_pendientes_escuela
     *
     * @param  string  $escuelaId
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function tramites($escuelaId, Request $request): JsonResponse
    {
        $semestre = $request->get('semestre', config('settings.semestre'));
        $estado = $request->get('estado', 'REGISTRADO');

        $resultados = DB::connection('sqlsrv')->select(
            'EXEC certificados.usako_tramites_pendientes_escuela ?, ?',
            [$escuelaId, $semestre]
        );

        $filas = $this->convierteConsultaAObjeto($resultados);

        // Filtrar por estado si se especifica
        if ($estado) {
            $filas = $filas->filter(function ($fila) use ($estado) {
                $estadoFila = is_object($fila->estado) ? ($fila->estado->valor ?? $fila->estado) : $fila->estado;
                return $estadoFila == $estado;
            })->values();
        }

        $datos = $filas->map(function ($fila) {
            return json_decode(json_encode($fila), true);
        })->all();

        // Indicador de pago: por ahora viene de un array externo; asumir que todos tienen pago
        $tramiteIds = array_column($datos, 'tramite_id');
        $tienePagoPorTramite = array_fill_keys($tramiteIds, true); // TODO: reemplazar por array externo real
        foreach ($datos as &$row) {
            $row['tiene_pago'] = $tienePagoPorTramite[$row['tramite_id']] ?? true;
            
            // Obtener UUID del consolidado usando el accessor del modelo
            if (!empty($row['consolidado_url'])) {
                $tramite = Tramite::with('alumno')->find($row['tramite_id']);
                if ($tramite) {
                    $row['constancia_uuid'] = $tramite->consolidado_uuid;
                }
            }
        }
        unset($row);

        return response()->json([
            'success' => true,
            'tramites' => $datos,
            'escuela_id' => $escuelaId,
            'semestre' => $semestre,
        ]);
    }

    /**
     * Genera el consolidado de notas para un trámite
     * 
     * @param  string  $escuelaId
     * @param  int  $tramiteId
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function generar($escuelaId, $tramiteId, Request $request): JsonResponse
    {
        $tramite = Tramite::with(['alumno', 'cursos'])->find($tramiteId);

        if (!$tramite) {
            return response()->json([
                'success' => false,
                'message' => 'Trámite no encontrado.',
            ], 404);
        }

        $alumno = $tramite->alumno;
        $semestreStr = $tramite->semestre;
        $semestre = Semestre::where('Semestre', $semestreStr)->first();
        if (!$semestre) {
            $semestre = (object) ['Semestre' => $semestreStr];
        }

        $tipo = 'historico';
        $cursos = DB::connection('sqlsrv')->select('spIT_CAreporteintegralzetnewzet ?,?,?,?,?,?,?,?', [
            $alumno->getId(),
            $alumno->Escuela,
            $alumno->Curricula,
            $semestreStr,
            'B',
            'I',
            '',
            $tipo === 'historico' ? 'N' : 'S',
        ]);

        $uuid = Uuid::uuid();
        $tipoConstancia = 'consolidado/' . $semestreStr;
        $numero = Constancia::where('tipo', $tipoConstancia)->get()->count();

        $constancia = Constancia::create([
            'uuid' => $uuid,
            'codigo' => 'C' . $semestreStr . '-CONSOLIDADO-' . Carbon::now()->timestamp . '-' . $alumno->id,
            'numero' => $numero + 1,
            'tipo' => $tipoConstancia,
            'receptor_id' => $alumno->getId(),
            'receptor_type' => get_class($alumno),
            'emisor_id' => user()->getId(),
            'emisor_type' => get_class(user())
        ]);

        $nombreArchivo = $constancia->codigo . '.pdf';
        $rutaRelativa = 'constancias/' . $tipoConstancia . '/' . $nombreArchivo;
        $rutaCompleta = storage_path('app/public/' . $rutaRelativa);
        
        $dir = dirname($rutaCompleta);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        try {            
            PDF::loadView('certificados::app.escuela.consolidados.show', compact('cursos', 'alumno', 'semestre', 'tipo', 'constancia'))
                ->save($rutaCompleta);

            $tramite->consolidado_url = $constancia->uuid;
            $tramite->save();
            $tramite->load('alumno'); // Cargar relación para que el accessor funcione
            return response()->json([
                'success' => true,
                'message' => 'Consolidado generado correctamente.',
                'tramite' => [
                    'id' => $tramite->id,
                    'consolidado_url' => $tramite->consolidado_url,
                    'constancia_uuid' => $tramite->consolidado_uuid,
                    'consolidado_verificacion_url' => $tramite->getConsolidadoVerificacionUrl(),
                ],
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al generar el consolidado.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
