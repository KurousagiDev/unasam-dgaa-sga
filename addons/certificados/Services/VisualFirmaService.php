<?php

namespace Certificados\Services;

use Carbon\Carbon;
use RuntimeException;
use setasign\Fpdi\Tcpdf\Fpdi;

/**
 * Aplica un sello visual de firma (demo) sobre un PDF existente.
 *
 * No genera firma criptográfica: estampa escudo + texto y guarda una copia.
 */
class VisualFirmaService
{
    /**
     * Carga TCPDF + FPDI desde lib/ del addon (sin depender de Packagist).
     */
    public static function bootstrapPdfLibraries()
    {
        static $loaded = false;
        if ($loaded) {
            return;
        }

        $tcpdf = realpath(__DIR__ . '/../lib/tcpdf/tcpdf.php');
        $fpdiSrc = realpath(__DIR__ . '/../lib/fpdi/src');

        if (!$tcpdf || !$fpdiSrc) {
            throw new RuntimeException('No se encontraron las librerías TCPDF/FPDI en addons/certificados/lib.');
        }

        require_once $tcpdf;

        spl_autoload_register(function ($class) use ($fpdiSrc) {
            $prefix = 'setasign\\Fpdi\\';
            if (strncmp($class, $prefix, strlen($prefix)) !== 0) {
                return;
            }
            $relative = str_replace('\\', '/', substr($class, strlen($prefix)));
            $file = $fpdiSrc . '/' . $relative . '.php';
            if (is_file($file)) {
                require_once $file;
            }
        });

        $loaded = true;
    }

    /**
     * Estampa el sello visual en la última página del PDF.
     *
     * @param string $inputPath  Ruta absoluta del PDF origen
     * @param string $outputPath Ruta absoluta del PDF destino
     * @param string $rol        oga|drca|sg
     * @param string $firmadoPor Nombre del usuario que firma
     * @return void
     */
    public function estampar($inputPath, $outputPath, $rol, $firmadoPor)
    {
        self::bootstrapPdfLibraries();

        if (!is_file($inputPath)) {
            throw new RuntimeException('El PDF de origen no existe.');
        }

        $posiciones = config('certificados.firmas.posiciones.' . $rol);
        if (!$posiciones) {
            throw new RuntimeException('Rol de firma no configurado: ' . $rol);
        }

        $etiqueta = config('certificados.firmas.etiquetas.' . $rol, strtoupper($rol));
        $imagenRelativa = config('certificados.firmas.sello_imagen.' . $rol);
        if (!$imagenRelativa) {
            // Fallback si sello_imagen es string legacy
            $imagenRelativa = config('certificados.firmas.sello_imagen');
            if (is_array($imagenRelativa)) {
                $imagenRelativa = null;
            }
        }
        if (!$imagenRelativa) {
            throw new RuntimeException('No hay imagen de sello configurada para el rol: ' . $rol);
        }
        $imagenPath = public_path($imagenRelativa);

        if (!is_file($imagenPath)) {
            throw new RuntimeException('No se encontró la imagen del sello: ' . $imagenRelativa);
        }

        $fecha = Carbon::now()->format('d/m/Y H:i');

        $pdf = new Fpdi();
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);
        $pdf->SetAutoPageBreak(false);

        $pageCount = $pdf->setSourceFile($inputPath);

        for ($pageNo = 1; $pageNo <= $pageCount; $pageNo++) {
            $templateId = $pdf->importPage($pageNo);
            $size = $pdf->getTemplateSize($templateId);

            $orientation = ($size['width'] > $size['height']) ? 'L' : 'P';
            $pdf->AddPage($orientation, [$size['width'], $size['height']]);
            $pdf->useTemplate($templateId);

            if ($pageNo === $pageCount) {
                $this->dibujarSello(
                    $pdf,
                    $posiciones,
                    $imagenPath,
                    $firmadoPor,
                    $etiqueta,
                    $fecha
                );
            }
        }

        $dir = dirname($outputPath);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $pdf->Output($outputPath, 'F');
    }

    /**
     * Dibuja escudo + texto de firma en la posición configurada.
     */
    protected function dibujarSello(Fpdi $pdf, array $pos, $imagenPath, $firmadoPor, $etiqueta, $fecha)
    {
        $x = (float) $pos['x'];
        $y = (float) $pos['y'];
        $imgW = (float) ($pos['image_w'] ?? 14);
        $imgH = (float) ($pos['image_h'] ?? 14);

        $pdf->Image($imagenPath, $x, $y, $imgW, $imgH, '', '', '', false, 150, '', false, false, 0);

        $textX = $x + $imgW + 2;
        $textW = 48;

        $pdf->SetTextColor(35, 45, 55);
        $pdf->SetFont('helvetica', 'B', 6);
        $pdf->SetXY($textX, $y);
        $pdf->Cell($textW, 3.2, 'Firmado digitalmente por', 0, 2, 'L', false, '', 0, false, 'T', 'T');

        $pdf->SetFont('helvetica', 'B', 7);
        $pdf->Cell($textW, 3.5, $this->truncar($firmadoPor, 42), 0, 2, 'L', false, '', 0, false, 'T', 'T');

        $pdf->SetFont('helvetica', '', 5.5);
        $pdf->SetTextColor(80, 80, 90);
        $pdf->Cell($textW, 3, $etiqueta . ' · ' . $fecha, 0, 2, 'L', false, '', 0, false, 'T', 'T');
    }

    protected function truncar($texto, $max)
    {
        $texto = trim((string) $texto);
        if (function_exists('mb_strlen') && mb_strlen($texto) > $max) {
            return mb_substr($texto, 0, $max - 1) . '…';
        }
        if (strlen($texto) > $max) {
            return substr($texto, 0, $max - 1) . '...';
        }
        return $texto;
    }
}
