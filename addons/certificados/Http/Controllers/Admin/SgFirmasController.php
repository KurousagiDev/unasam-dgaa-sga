<?php

namespace Certificados\Http\Controllers\Admin;

use App\Escuela;
use App\Http\Controllers\Controller;
use App\Traits\AsignaVariables;
use Certificados\Http\Controllers\Admin\Concerns\FirmaEnLinea;
use Certificados\Models\Tramite;
use Certificados\Models\CertificadoVersion;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * Controlador para gestionar la bandeja de firmas de Secretaría General
 */
class SgFirmasController extends Controller
{
    use AsignaVariables;
    use FirmaEnLinea;

    /**
     * Muestra la bandeja de firmas de Secretaría General
     * 
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        $semestre = $this->inicializarSemestre($request);
        list($escuelas, $semestres) = $this->inicializarSelectorEscuelas();

        return view('certificados::app.admin.firmas.sg', compact('semestre', 'escuelas', 'semestres'));
    }

    /**
     * Obtiene la lista de trámites pendientes de firma por Secretaría General
     * 
     * SG ve trámites que tienen certificado firmado por OGA (OGA_FIRMADO) pero aún no tienen SG_FIRMADO
     * 
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function tramites(Request $request): JsonResponse
    {
        $semestre = $request->get('semestre', config('settings.semestre'));
        $escuelaId = $request->get('escuela_id');

        // Obtener trámites que tienen certificado firmado por OGA (OGA_FIRMADO) pero aún no tienen SG_FIRMADO
        $query = Tramite::with(['alumno' => function($q) {
            $q->with('escuela');
        }])
            ->where('semestre', $semestre)
            ->where('estado', '!=', Tramite::ESTADO_ANULADO)
            ->whereHas('versiones', function($q) {
                $q->where('etapa', CertificadoVersion::ETAPA_OGA_FIRMADO);
            })
            ->whereDoesntHave('versiones', function($q) {
                $q->where('etapa', CertificadoVersion::ETAPA_SG_FIRMADO);
            });

        // Filtrar por escuela si se especifica
        if ($escuelaId) {
            $query->whereHas('alumno', function($q) use ($escuelaId) {
                $q->where('Escuela', $escuelaId);
            });
        }

        $tramites = $query->get();

        // Enriquecer los trámites con información de certificado
        $tramitesListos = $tramites->map(function($tramite) {
            // Obtener la versión del certificado a descargar (OGA_FIRMADO - última versión firmada por OGA)
            $versionCertificado = CertificadoVersion::where('tramite_id', $tramite->id)
                ->where('etapa', CertificadoVersion::ETAPA_OGA_FIRMADO)
                ->orderBy('fecha', 'desc')
                ->first();

            return [
                'tramite_id' => $tramite->id,
                'alumno_id' => $tramite->alumno_id,
                'nombre_completo' => $tramite->alumno ? $tramite->alumno->NombreCompleto : 'N/A',
                'escuela' => $tramite->alumno && $tramite->alumno->escuela ? $tramite->alumno->escuela->nombre : 'N/A',
                'curricula' => $tramite->alumno ? $tramite->alumno->Curricula : 'N/A',
                'tipo' => $tramite->tipo,
                'fecha_solicitud' => $tramite->fecha,
                'semestre' => $tramite->semestre,
                'tiene_certificado' => $versionCertificado !== null,
                'certificado_url' => $versionCertificado ? $versionCertificado->documento_url : null,
                'certificado_fecha' => $versionCertificado ? $versionCertificado->fecha : null,
                'alumno' => $tramite->alumno ? [
                    'nombre_completo' => $tramite->alumno->NombreCompleto,
                    'codigo' => $tramite->alumno->getId()
                ] : null
            ];
        })->filter(function($tramite) {
            return $tramite['tiene_certificado'];
        })->values();

        return response()->json([
            'success' => true,
            'tramites' => $tramitesListos,
            'semestre' => $semestre,
            'total' => $tramitesListos->count(),
        ]);
    }

    /**
     * Descarga o visualiza el certificado para firma por Secretaría General
     * 
     * SG descarga el certificado firmado por OGA - última versión con etapa OGA_FIRMADO
     * 
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $tramiteId
     * @return \Illuminate\Http\Response
     */
    public function descargar(Request $request, $tramiteId)
    {
        $tramite = Tramite::findOrFail($tramiteId);

        // Buscar la última versión del certificado firmado por OGA (OGA_FIRMADO)
        $version = CertificadoVersion::where('tramite_id', $tramite->id)
            ->where('etapa', CertificadoVersion::ETAPA_OGA_FIRMADO)
            ->orderBy('fecha', 'desc')
            ->first();

        if (!$version) {
            abort(404, 'No se encontró el certificado firmado por OGA para descargar.');
        }

        $rutaArchivo = public_path($version->documento_url);

        if (!file_exists($rutaArchivo)) {
            abort(404, 'El archivo del certificado no existe.');
        }

        $nombreArchivo = 'certificado_firma_sg_' . $tramite->alumno_id . '_' . $tramite->semestre . '.pdf';

        return $this->responderPdf($rutaArchivo, $nombreArchivo, $request);
    }

    /**
     * Sube el certificado firmado por Secretaría General
     * 
     * Crea una nueva versión del certificado con el PDF firmado por SG
     * 
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $tramiteId
     * @return \Illuminate\Http\JsonResponse
     */
    public function subirFirmado(Request $request, $tramiteId): JsonResponse
    {
        try {
            $tramite = Tramite::findOrFail($tramiteId);

            // Validar que el trámite tenga certificado firmado por OGA
            $versionOga = CertificadoVersion::where('tramite_id', $tramite->id)
                ->where('etapa', CertificadoVersion::ETAPA_OGA_FIRMADO)
                ->orderBy('fecha', 'desc')
                ->first();

            if (!$versionOga) {
                return response()->json([
                    'success' => false,
                    'message' => 'No se encontró el certificado firmado por OGA para este trámite.'
                ], 404);
            }

            // Validar que se haya subido un archivo
            if (!$request->hasFile('certificado_firmado')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Debe seleccionar un archivo PDF para subir.'
                ], 400);
            }

            $archivo = $request->file('certificado_firmado');

            // Validar que sea un PDF
            if ($archivo->getClientOriginalExtension() !== 'pdf' && $archivo->getMimeType() !== 'application/pdf') {
                return response()->json([
                    'success' => false,
                    'message' => 'El archivo debe ser un PDF.'
                ], 400);
            }

            // Generar nombre único para el archivo
            $nombreArchivo = 'certificado_sg_firmado_' . $tramite->alumno_id . '_' . $tramite->semestre . '_' . Carbon::now()->timestamp . '.pdf';
            $rutaRelativa = 'res/certificados/firmados/sg/' . $nombreArchivo;
            $rutaCompleta = public_path($rutaRelativa);

            // Crear directorio si no existe
            $directorio = dirname($rutaCompleta);
            if (!is_dir($directorio)) {
                mkdir($directorio, 0755, true);
            }

            // Mover el archivo
            $archivo->move($directorio, $nombreArchivo);

            // Crear nueva versión del certificado firmado por SG
            $versionFirmada = new CertificadoVersion();
            $versionFirmada->tramite_id = $tramite->id;
            $versionFirmada->etapa = CertificadoVersion::ETAPA_SG_FIRMADO;
            $versionFirmada->documento_url = $rutaRelativa;
            $versionFirmada->user_id = user()->id;
            $versionFirmada->user_type = get_class(user());
            $versionFirmada->fecha = Carbon::now();
            $versionFirmada->save();

            return response()->json([
                'success' => true,
                'message' => 'Certificado firmado subido exitosamente',
                'version' => [
                    'id' => $versionFirmada->id,
                    'etapa' => $versionFirmada->etapa,
                    'fecha' => $versionFirmada->fecha
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al subir el certificado: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Firma en línea (sello visual demostrativo) y crea versión SG_FIRMADO.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $tramiteId
     * @return \Illuminate\Http\JsonResponse
     */
    public function firmarEnLinea(Request $request, $tramiteId): JsonResponse
    {
        return $this->procesarFirmaEnLinea($request, $tramiteId, [
            'etapa_origen' => CertificadoVersion::ETAPA_OGA_FIRMADO,
            'etapa_destino' => CertificadoVersion::ETAPA_SG_FIRMADO,
            'rol' => 'sg',
            'carpeta' => 'sg',
            'mensaje_sin_origen' => 'No se encontró el certificado firmado por OGA para este trámite.',
        ]);
    }
}
