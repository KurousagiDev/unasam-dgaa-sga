<?php

namespace Certificados\Http\Controllers\Admin;

use App\Escuela;
use App\Http\Controllers\Controller;
use App\Semestre;
use App\Traits\AsignaVariables;
use Certificados\Models\Tramite;
use Certificados\Models\Certificado;
use Certificados\Models\CertificadoVersion;
use Carbon\Carbon;
use Barryvdh\Snappy\Facades\SnappyPdf as PDF;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

/**
 * Controlador para que DRCA gestione la bandeja de trámites listos para certificado
 */
class ListosCertificadoController extends Controller
{
    use AsignaVariables;

    /**
     * Muestra la bandeja de trámites listos para certificado
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        $semestre = $this->inicializarSemestre($request);
        list($escuelas, $semestres) = $this->inicializarSelectorEscuelas();

        return view('certificados::app.admin.listos_certificado.index', compact('semestre', 'escuelas', 'semestres'));
    }

    /**
     * Obtiene la lista de trámites listos para certificado
     * Un trámite está listo cuando:
     * - No está anulado
     * - Corresponde al semestre seleccionado
     * - El estudiante cargó su foto
     * - La Escuela emitió el consolidado de notas
     * - La Biblioteca emitió la constancia de no adeudo
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function tramites(Request $request): JsonResponse
    {
        $semestre = $request->get('semestre', config('settings.semestre'));
        $escuelaId = $request->get('escuela_id');

        // Obtener todos los trámites del semestre que no estén anulados
        $query = Tramite::with(['alumno' => function($q) {
            $q->with('escuela');
        }])
            ->where('semestre', $semestre)
            ->where('estado', '!=', Tramite::ESTADO_ANULADO);

        // Filtrar por escuela si se especifica
        if ($escuelaId) {
            $query->whereHas('alumno', function($q) use ($escuelaId) {
                $q->where('Escuela', $escuelaId);
            });
        }

        $tramites = $query->get();

        // Filtrar y enriquecer los trámites
        $tramitesListos = $tramites->map(function($tramite) {
            $tieneFoto = !empty($tramite->foto_url);
            $tieneConsolidado = $tramite->tieneConsolidado();
            $tieneNoAdeudo = $tramite->tieneNoAdeudoBiblioteca();
            
            $estaListo = $tieneFoto && $tieneConsolidado && $tieneNoAdeudo;

            // Verificar si tiene certificado generado (cualquier versión del flujo)
            $versiones = CertificadoVersion::where('tramite_id', $tramite->id)->get();
            // En Laravel 5.2, Collection::first(callback) recibe ($key, $value); preferir where()->first()
            $versionBase = $versiones->where('etapa', CertificadoVersion::ETAPA_SIN_FIRMAS)->first();
            
            $tieneCertificado = $versiones->count() > 0;
            $certificadoUrl = $versionBase ? $versionBase->documento_url : ($versiones->first() ? $versiones->first()->documento_url : null);
            $etapasFirmadas = $versiones->pluck('etapa')->unique()->values()->all();

            return [
                'tramite_id' => $tramite->id,
                'alumno_id' => $tramite->alumno_id,
                'nombre_completo' => $tramite->alumno ? $tramite->alumno->NombreCompleto : 'N/A',
                'escuela' => $tramite->alumno && $tramite->alumno->escuela ? $tramite->alumno->escuela->nombre : 'N/A',
                'curricula' => $tramite->alumno ? $tramite->alumno->Curricula : 'N/A',
                'tipo' => $tramite->tipo,
                'fecha_solicitud' => $tramite->fecha,
                'semestre' => $tramite->semestre,
                'estado' => $tramite->estado,
                'tiene_foto' => $tieneFoto,
                'tiene_consolidado' => $tieneConsolidado,
                'tiene_no_adeudo' => $tieneNoAdeudo,
                'esta_listo' => $estaListo,
                'consolidado_uuid' => $tramite->consolidado_uuid,
                'no_adeudo_biblioteca_uuid' => $tramite->no_adeudo_biblioteca_uuid,
                'tiene_certificado' => $tieneCertificado,
                'certificado_url' => $certificadoUrl,
                'etapas_certificado' => $etapasFirmadas,
                'alumno' => $tramite->alumno ? [
                    'nombre_completo' => $tramite->alumno->NombreCompleto,
                    'codigo' => $tramite->alumno->getId()
                ] : null
            ];
        })->filter(function($tramite) {
            // Filtrar solo los que están listos o mostrar todos según necesidad
            return true; // Mostrar todos, pero marcando cuáles están listos
        })->values();

        return response()->json([
            'success' => true,
            'tramites' => $tramitesListos,
            'semestre' => $semestre,
            'total' => $tramitesListos->count(),
            'listos' => $tramitesListos->where('esta_listo', true)->count(),
            'incompletos' => $tramitesListos->where('esta_listo', false)->count(),
        ]);
    }

    /**
     * Inicia la emisión del certificado de estudios para un trámite
     * 
     * Valida que el trámite cumpla todos los requisitos y genera el certificado PDF
     * 
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $tramiteId
     * @return \Illuminate\Http\JsonResponse
     */
    public function iniciarEmision(Request $request, $tramiteId): JsonResponse
    {
        try {
            // Obtener el trámite con sus relaciones
            $tramite = Tramite::with(['alumno' => function($q) {
                $q->with('escuela');
            }])->findOrFail($tramiteId);

            // 1. Validación final del trámite
            $errores = [];

            // Validar que no esté anulado
            if ($tramite->estado === Tramite::ESTADO_ANULADO) {
                $errores[] = 'El trámite está anulado y no puede procesarse.';
            }

            // Validar que exista foto del estudiante
            if (empty($tramite->foto_url)) {
                $errores[] = 'El estudiante no ha cargado su foto.';
            }

            // Validar que exista consolidado de notas
            if (!$tramite->tieneConsolidado()) {
                $errores[] = 'No existe consolidado de notas validado.';
            }

            // Validar que exista constancia de no adeudo
            if (!$tramite->tieneNoAdeudoBiblioteca()) {
                $errores[] = 'No existe constancia de no adeudo validada.';
            }

            // Validar que no exista aún un certificado iniciado por DRCA
            $certificadoExistente = CertificadoVersion::where('tramite_id', $tramite->id)
                ->where('etapa', CertificadoVersion::ETAPA_SIN_FIRMAS)
                ->first();
            
            if ($certificadoExistente) {
                $errores[] = 'Ya existe un certificado iniciado por DRCA para este trámite.';
            }

            // Si hay errores, retornarlos
            if (!empty($errores)) {
                return response()->json([
                    'success' => false,
                    'message' => 'No se puede iniciar la emisión del certificado',
                    'errores' => $errores
                ], 400);
            }

            return $this->generarCertificadoBase($tramite);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al generar el certificado: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Reinicia el flujo de emisión/firmas y regenera el certificado con la plantilla digital.
     *
     * Elimina todas las versiones (SIN_FIRMAS, DRCA, OGA, SG), sus archivos PDF
     * y vuelve a generar una versión base. Si el trámite estaba EMITIDO, regresa a REGISTRADO.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $tramiteId
     * @return \Illuminate\Http\JsonResponse
     */
    public function reiniciarEmision(Request $request, $tramiteId): JsonResponse
    {
        try {
            $tramite = Tramite::with(['alumno' => function ($q) {
                $q->with('escuela');
            }])->findOrFail($tramiteId);

            $errores = [];

            if ($tramite->estado === Tramite::ESTADO_ANULADO) {
                $errores[] = 'El trámite está anulado y no puede procesarse.';
            }
            if (empty($tramite->foto_url)) {
                $errores[] = 'El estudiante no ha cargado su foto.';
            }
            if (!$tramite->tieneConsolidado()) {
                $errores[] = 'No existe consolidado de notas validado.';
            }
            if (!$tramite->tieneNoAdeudoBiblioteca()) {
                $errores[] = 'No existe constancia de no adeudo validada.';
            }

            $versiones = CertificadoVersion::where('tramite_id', $tramite->id)->get();
            if ($versiones->isEmpty()) {
                $errores[] = 'No hay un certificado previo para reiniciar. Use "Iniciar emisión".';
            }

            if (!empty($errores)) {
                return response()->json([
                    'success' => false,
                    'message' => 'No se puede reiniciar la emisión del certificado',
                    'errores' => $errores
                ], 400);
            }

            // Eliminar archivos y registros de versiones
            foreach ($versiones as $version) {
                if (!empty($version->documento_url)) {
                    $ruta = public_path($version->documento_url);
                    if (is_file($ruta)) {
                        @unlink($ruta);
                    }
                }
                $version->delete();
            }

            // Si ya se había marcado como emitido, volver al estado registrable
            if ($tramite->estado === Tramite::ESTADO_EMITIDO) {
                $tramite->estado = Tramite::ESTADO_REGISTRADO;
                $tramite->save();
            }

            $resultado = $this->generarCertificadoBase($tramite);

            // Enriquecer mensaje para dejar claro que se reinició
            $payload = $resultado->getData(true);
            if (!empty($payload['success'])) {
                $payload['message'] = 'Flujo reiniciado. Certificado regenerado con la plantilla digital.';
                $payload['versiones_eliminadas'] = $versiones->count();
                return response()->json($payload);
            }

            return $resultado;

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al reiniciar la emisión: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Genera el PDF base (plantilla digital) y la versión SIN_FIRMAS.
     *
     * @param  \Certificados\Models\Tramite  $tramite
     * @return \Illuminate\Http\JsonResponse
     */
    protected function generarCertificadoBase(Tramite $tramite): JsonResponse
    {
        $alumno = $tramite->alumno;

        if (!$alumno) {
            return response()->json([
                'success' => false,
                'message' => 'No se encontró el alumno asociado al trámite.'
            ], 404);
        }

        // Obtener el número de certificado para el tipo correspondiente al semestre
        $tipoCertificado = 'pregrado_version_nueva_' . $tramite->semestre;
        $numero = Certificado::where('tipo', $tipoCertificado)->max('numero');
        $numero = $numero ? $numero + 1 : 1;

        // Obtener los cursos del alumno
        $procedimiento = 'kw_certificado_show';
        $cursos_all = DB::connection('sqlsrv')->select('EXEC sga.' . $procedimiento . ' ?,?', [$alumno->alumno, $alumno->escuela->id]);
        $cursos_all = $this->convierteConsultaAObjeto($cursos_all)->values();

        // Dividir cursos en dos mitades para la impresión (primera columna: 37 cursos)
        $cursos_all->map(function ($c, $i) {
            if ($i < 37) {
                return $c->mitad = true;
            }
            return $c->mitad = false;
        });

        $cursos = [
            'primera_mitad' => $cursos_all->where('mitad', true),
            'segunda_mitad' => $cursos_all->where('mitad', false)
        ];

        // Crear el certificado
        $certificado = new Certificado();
        $certificado->alumno_id = $alumno->id;
        $certificado->uuid = $alumno->id . '_' . Carbon::now()->timestamp . '_' . $numero;
        $certificado->numero = $numero;
        $certificado->tipo = $tipoCertificado;
        $certificado->nivel = 'pregrado';
        $certificado->anio = config('settings.anio');
        $certificado->cursos = count($cursos_all);
        $certificado->save();

        // Generar el PDF (plantilla digital con espacios para las 3 firmas)
        $pdf = PDF::loadView('certificados::app.pregrado.print_digital', compact('alumno', 'cursos', 'numero', 'certificado', 'cursos_all'))
            ->setOption('margin-bottom', '5')->setPaper('A4');

        // Guardar el PDF
        $rutaArchivo = 'res/certificados/' . $certificado->uuid . '.pdf';
        $pdf->save(public_path($rutaArchivo), true);

        // Crear la versión inicial del certificado asociada al trámite
        $version = new CertificadoVersion();
        $version->tramite_id = $tramite->id;
        $version->etapa = CertificadoVersion::ETAPA_SIN_FIRMAS;
        $version->documento_url = $rutaArchivo;
        $version->user_id = user()->id;
        $version->user_type = get_class(user());
        $version->fecha = Carbon::now();
        $version->save();

        return response()->json([
            'success' => true,
            'message' => 'Certificado generado exitosamente',
            'certificado' => [
                'id' => $certificado->id,
                'uuid' => $certificado->uuid,
                'numero' => $certificado->numero,
                'url' => url($rutaArchivo)
            ],
            'version' => [
                'id' => $version->id,
                'etapa' => $version->etapa
            ]
        ]);
    }

    /**
     * Descarga o visualiza el certificado generado para un trámite
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $tramiteId
     * @return \Illuminate\Http\Response
     */
    public function descargarCertificado(Request $request, $tramiteId)
    {
        $tramite = Tramite::findOrFail($tramiteId);

        // Preferir versión base; si no existe, la más reciente
        $version = CertificadoVersion::where('tramite_id', $tramite->id)
            ->where('etapa', CertificadoVersion::ETAPA_SIN_FIRMAS)
            ->orderBy('fecha', 'desc')
            ->first();

        if (!$version) {
            $version = CertificadoVersion::where('tramite_id', $tramite->id)
                ->orderBy('fecha', 'desc')
                ->first();
        }

        if (!$version) {
            abort(404, 'No se encontró el certificado generado para este trámite.');
        }

        $rutaArchivo = public_path($version->documento_url);

        if (!file_exists($rutaArchivo)) {
            abort(404, 'El archivo del certificado no existe.');
        }

        $nombreArchivo = 'certificado_' . $tramite->alumno_id . '_' . $tramite->semestre . '.pdf';

        // Vista en navegador/modal (inline) o descarga forzada
        if ($request->get('inline') == '1' || $request->get('inline') === 'true') {
            return response()->make(file_get_contents($rutaArchivo), 200, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="' . $nombreArchivo . '"',
            ]);
        }

        return response()->download($rutaArchivo, $nombreArchivo);
    }
}
