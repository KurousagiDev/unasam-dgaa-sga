<?php

namespace Certificados\Http\Controllers\Admin\Concerns;

use Carbon\Carbon;
use Certificados\Models\CertificadoVersion;
use Certificados\Models\Tramite;
use Certificados\Services\VisualFirmaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Firma en línea (demo visual) compartida por las bandejas DRCA / OGA / SG.
 */
trait FirmaEnLinea
{
    /**
     * Procesa la firma en línea: valida clave demo, estampa sello y crea versión.
     *
     * @param  array  $opciones  etapa_origen, etapa_destino, rol, carpeta, mensaje_sin_origen
     */
    protected function procesarFirmaEnLinea(Request $request, $tramiteId, array $opciones): JsonResponse
    {
        try {
            $password = (string) $request->input('password', '');
            $esperada = (string) config('certificados.firmas.demo_password', 'firma-demo');

            if ($password === '' || !hash_equals($esperada, $password)) {
                return response()->json([
                    'success' => false,
                    'message' => 'La contraseña del certificado digital no es correcta.',
                ], 401);
            }

            $tramite = Tramite::findOrFail($tramiteId);

            $versionOrigen = CertificadoVersion::where('tramite_id', $tramite->id)
                ->where('etapa', $opciones['etapa_origen'])
                ->orderBy('fecha', 'desc')
                ->first();

            if (!$versionOrigen) {
                return response()->json([
                    'success' => false,
                    'message' => $opciones['mensaje_sin_origen'] ?? 'No se encontró el certificado de origen para firmar.',
                ], 404);
            }

            $yaFirmado = CertificadoVersion::where('tramite_id', $tramite->id)
                ->where('etapa', $opciones['etapa_destino'])
                ->exists();

            if ($yaFirmado) {
                return response()->json([
                    'success' => false,
                    'message' => 'Este trámite ya tiene una versión firmada para esta etapa.',
                ], 400);
            }

            $rutaOrigen = public_path($versionOrigen->documento_url);
            if (!is_file($rutaOrigen)) {
                return response()->json([
                    'success' => false,
                    'message' => 'El archivo PDF de origen no existe en el servidor.',
                ], 404);
            }

            $rol = $opciones['rol'];
            $carpeta = $opciones['carpeta'];
            $nombreArchivo = 'certificado_' . $carpeta . '_firmado_' . $tramite->alumno_id . '_' . $tramite->semestre . '_' . Carbon::now()->timestamp . '.pdf';
            $rutaRelativa = 'res/certificados/firmados/' . $carpeta . '/' . $nombreArchivo;
            $rutaDestino = public_path($rutaRelativa);

            $firmadoPor = $this->nombreFirmante();

            $servicio = new VisualFirmaService();
            $servicio->estampar($rutaOrigen, $rutaDestino, $rol, $firmadoPor);

            $versionFirmada = new CertificadoVersion();
            $versionFirmada->tramite_id = $tramite->id;
            $versionFirmada->etapa = $opciones['etapa_destino'];
            $versionFirmada->documento_url = $rutaRelativa;
            $versionFirmada->user_id = user()->id;
            $versionFirmada->user_type = get_class(user());
            $versionFirmada->fecha = Carbon::now();
            $versionFirmada->save();

            return response()->json([
                'success' => true,
                'message' => 'Certificado firmado en línea exitosamente (sello demostrativo)',
                'version' => [
                    'id' => $versionFirmada->id,
                    'etapa' => $versionFirmada->etapa,
                    'fecha' => $versionFirmada->fecha,
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al firmar en línea: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Nombre a mostrar en el sello.
     */
    protected function nombreFirmante()
    {
        $user = user();
        if (!$user) {
            return 'Usuario del sistema';
        }

        if (!empty($user->nombre_completo)) {
            return $user->nombre_completo;
        }
        if (method_exists($user, 'getNombreCompletoAttribute') || isset($user->NombreCompleto)) {
            return $user->NombreCompleto;
        }
        if (!empty($user->username)) {
            return $user->username;
        }

        return 'Usuario #' . $user->id;
    }

    /**
     * Sirve un PDF para descarga o vista inline (modal).
     *
     * @param  string  $rutaArchivo
     * @param  string  $nombreArchivo
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    protected function responderPdf($rutaArchivo, $nombreArchivo, Request $request)
    {
        if ($request->get('inline') == '1' || $request->get('inline') === 'true') {
            return response()->make(file_get_contents($rutaArchivo), 200, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="' . $nombreArchivo . '"',
            ]);
        }

        return response()->download($rutaArchivo, $nombreArchivo);
    }
}
