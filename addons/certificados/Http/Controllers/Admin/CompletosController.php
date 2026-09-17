<?php

namespace Certificados\Http\Controllers\Admin;

use App\Escuela;
use App\Http\Controllers\Controller;
use App\Traits\AsignaVariables;
use Certificados\Models\Tramite;
use Certificados\Models\CertificadoVersion;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

/**
 * Controlador para gestionar la bandeja de trámites completos
 * Trámites que tienen todos los requisitos y todas las firmas
 */
class CompletosController extends Controller
{
    use AsignaVariables;

    /**
     * Muestra la bandeja de trámites completos
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        $semestre = $this->inicializarSemestre($request);
        list($escuelas, $semestres) = $this->inicializarSelectorEscuelas();

        return view('certificados::app.admin.completos.index', compact('semestre', 'escuelas', 'semestres'));
    }

    /**
     * Obtiene la lista de trámites completos
     * Un trámite está completo cuando:
     * - No está anulado ni emitido
     * - Corresponde al semestre seleccionado
     * - El estudiante cargó su foto
     * - La Escuela emitió el consolidado de notas
     * - La Biblioteca emitió la constancia de no adeudo
     * - Tiene todas las firmas (DRCA, OGA, SG)
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function tramites(Request $request): JsonResponse
    {
        $semestre = $request->get('semestre', config('settings.semestre'));
        $escuelaId = $request->get('escuela_id');

        // Obtener trámites del semestre que no estén anulados ni emitidos
        $query = Tramite::with(['alumno' => function($q) {
            $q->with('escuela');
        }])
            ->where('semestre', $semestre)
            ->where('estado', '!=', Tramite::ESTADO_ANULADO)
            ->where('estado', '!=', Tramite::ESTADO_EMITIDO);

        // Filtrar por escuela si se especifica
        if ($escuelaId) {
            $query->whereHas('alumno', function($q) use ($escuelaId) {
                $q->where('Escuela', $escuelaId);
            });
        }

        $tramites = $query->get();

        // Filtrar y enriquecer los trámites
        $tramitesCompletos = $tramites->map(function($tramite) {
            $tieneFoto = !empty($tramite->foto_url);
            $tieneConsolidado = $tramite->tieneConsolidado();
            $tieneNoAdeudo = $tramite->tieneNoAdeudoBiblioteca();
            
            // Verificar que tenga todas las firmas
            $tieneFirmaDrca = CertificadoVersion::where('tramite_id', $tramite->id)
                ->where('etapa', CertificadoVersion::ETAPA_DRCA_FIRMADO)
                ->exists();
            
            $tieneFirmaOga = CertificadoVersion::where('tramite_id', $tramite->id)
                ->where('etapa', CertificadoVersion::ETAPA_OGA_FIRMADO)
                ->exists();
            
            $tieneFirmaSg = CertificadoVersion::where('tramite_id', $tramite->id)
                ->where('etapa', CertificadoVersion::ETAPA_SG_FIRMADO)
                ->exists();
            
            $tieneTodasLasFirmas = $tieneFirmaDrca && $tieneFirmaOga && $tieneFirmaSg;
            
            // Obtener la versión final (SG_FIRMADO)
            $versionFinal = CertificadoVersion::where('tramite_id', $tramite->id)
                ->where('etapa', CertificadoVersion::ETAPA_SG_FIRMADO)
                ->orderBy('fecha', 'desc')
                ->first();
            
            $estaCompleto = $tieneFoto && $tieneConsolidado && $tieneNoAdeudo && $tieneTodasLasFirmas;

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
                'tiene_firma_drca' => $tieneFirmaDrca,
                'tiene_firma_oga' => $tieneFirmaOga,
                'tiene_firma_sg' => $tieneFirmaSg,
                'esta_completo' => $estaCompleto,
                'certificado_final_url' => $versionFinal ? $versionFinal->documento_url : null,
                'certificado_final_fecha' => $versionFinal ? $versionFinal->fecha : null,
                'alumno' => $tramite->alumno ? [
                    'nombre_completo' => $tramite->alumno->NombreCompleto,
                    'codigo' => $tramite->alumno->getId()
                ] : null
            ];
        })->filter(function($tramite) {
            // Filtrar solo los que están completos
            return $tramite['esta_completo'];
        })->values();

        return response()->json([
            'success' => true,
            'tramites' => $tramitesCompletos,
            'semestre' => $semestre,
            'total' => $tramitesCompletos->count(),
        ]);
    }

    /**
     * Marca un trámite como emitido
     * 
     * @param  int  $tramiteId
     * @return \Illuminate\Http\JsonResponse
     */
    public function marcarEmitido($tramiteId): JsonResponse
    {
        try {
            $tramite = Tramite::findOrFail($tramiteId);

            // Validar que el trámite esté completo
            $tieneFoto = !empty($tramite->foto_url);
            $tieneConsolidado = $tramite->tieneConsolidado();
            $tieneNoAdeudo = $tramite->tieneNoAdeudoBiblioteca();
            
            $tieneFirmaDrca = CertificadoVersion::where('tramite_id', $tramite->id)
                ->where('etapa', CertificadoVersion::ETAPA_DRCA_FIRMADO)
                ->exists();
            
            $tieneFirmaOga = CertificadoVersion::where('tramite_id', $tramite->id)
                ->where('etapa', CertificadoVersion::ETAPA_OGA_FIRMADO)
                ->exists();
            
            $tieneFirmaSg = CertificadoVersion::where('tramite_id', $tramite->id)
                ->where('etapa', CertificadoVersion::ETAPA_SG_FIRMADO)
                ->exists();
            
            if (!$tieneFoto || !$tieneConsolidado || !$tieneNoAdeudo || !$tieneFirmaDrca || !$tieneFirmaOga || !$tieneFirmaSg) {
                return response()->json([
                    'success' => false,
                    'message' => 'El trámite no está completo. Faltan requisitos o firmas.'
                ], 400);
            }

            // Cambiar el estado a EMITIDO
            $tramite->estado = Tramite::ESTADO_EMITIDO;
            $tramite->save();

            return response()->json([
                'success' => true,
                'message' => 'Trámite marcado como emitido exitosamente',
                'tramite' => [
                    'id' => $tramite->id,
                    'estado' => $tramite->estado
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al marcar el trámite como emitido: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Descarga o visualiza el certificado final (con todas las firmas)
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $tramiteId
     * @return \Illuminate\Http\Response
     */
    public function descargarCertificado(Request $request, $tramiteId)
    {
        $tramite = Tramite::findOrFail($tramiteId);

        // Buscar la versión final (SG_FIRMADO)
        $version = CertificadoVersion::where('tramite_id', $tramite->id)
            ->where('etapa', CertificadoVersion::ETAPA_SG_FIRMADO)
            ->orderBy('fecha', 'desc')
            ->first();

        if (!$version) {
            abort(404, 'No se encontró el certificado final para este trámite.');
        }

        $rutaArchivo = public_path($version->documento_url);

        if (!file_exists($rutaArchivo)) {
            abort(404, 'El archivo del certificado no existe.');
        }

        $nombreArchivo = 'certificado_final_' . $tramite->alumno_id . '_' . $tramite->semestre . '.pdf';

        if ($request->get('inline') == '1' || $request->get('inline') === 'true') {
            return response()->make(file_get_contents($rutaArchivo), 200, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="' . $nombreArchivo . '"',
            ]);
        }

        return response()->download($rutaArchivo, $nombreArchivo);
    }
}
