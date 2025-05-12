<?php

namespace Certificados\Services;

use Certificados\Models\Certificado;
use Carbon\Carbon;
use setasign\Fpdi\Tcpdf\Fpdi;

/**
 * Servicio para la firma digital de documentos PDF
 * 
 * Esta clase maneja la firma digital de documentos PDF utilizando certificados digitales
 * y claves privadas. Permite agregar firmas digitales, códigos QR y sellos de tiempo
 * a documentos PDF.
 */
class DigitalSignatureService
{
    private $certificatePath;
    private $privateKeyPath;
    private $password;

    /**
     * Constructor de la clase DigitalSignatureService
     * 
     * @param string $certificatePath Ruta al archivo del certificado digital (.cer)
     * @param string $privateKeyPath Ruta al archivo de la clave privada (.key)
     * @param string $password Contraseña para acceder a la clave privada
     */
    public function __construct($certificatePath, $privateKeyPath, $password)
    {
        $this->certificatePath = $certificatePath;
        $this->privateKeyPath = $privateKeyPath;
        $this->password = $password;
    }

    /**
     * Firma digitalmente un documento PDF
     * 
     * Este método realiza el proceso completo de firma digital de un documento PDF:
     * 1. Crea una nueva instancia del documento
     * 2. Importa el contenido del PDF original
     * 3. Agrega información de firma digital (nombre, fecha, QR)
     * 4. Aplica la firma digital usando el certificado y clave privada
     * 5. Agrega un sello de tiempo
     * 6. Guarda el documento firmado
     * 
     * @param string $pdfPath Ruta al archivo PDF original
     * @param string $outputPath Ruta donde se guardará el PDF firmado
     * @param Certificado|null $certificado Objeto con la información del certificado
     * @return void
     */
    public function signDocument($pdfPath, $outputPath, ?Certificado $certificado)
    {
        // Crear una instancia de FPDI
        $pdf = new Fpdi();
        $pdf->AddPage();

        // Cargar el documento original
        $pageCount = $pdf->setSourceFile($pdfPath);
        $templateId = $pdf->importPage(1);
        $pdf->useTemplate($templateId);

        // Cargar la clave privada y el certificado
        $privateKey = (file_get_contents($this->privateKeyPath));
        $publicKey = file_get_contents($this->certificatePath);

        $qrContent = url('verificar/' . $certificado->uuid);

        $style = array(
            'border' => 0,
            'vpadding' => 'auto',
            'hpadding' => 'auto',
            'fgcolor' => array(74, 71, 163),
            'bgcolor' => false, // 
            'module_width' => 2,
            'module_height' => 2 
        );

        $fecha = Carbon::now()->format('d/m/Y H:i:s');

        $text = <<<CERT
        <h5 style="font-size: 6px">Firmado digitalmente por UNASAM</h5>
        <p style="font-size: 6px">Puede ser verificado escaneando el código QR <br>o ingresando el siguiente enlace en su navegador: <br>
        $qrContent</p>
        <p style="font-size: 6px">Fecha y hora de emisión: $fecha</p>   
        CERT;
        $pdf->writeHTMLCell(100, 30, 86, 234, $text);

        $pdf->SetFont('dejavusans', 'b', 32);
        $pdf->SetTextColor(13, 59, 102);
        $pdf->MultiCell(160, 12, strtoupper(trim($certificado->nombre_completo)), 0, 'C', false, 1, 25, 147, true, 0, false, true, 12, 'B', true);

        $pdf->write2DBarcode($qrContent, 'QRCODE', 56, 230, 30, 30, $style, 'C');
        $pdf->setSignatureAppearance(56, 230, 100, 30);

        $pdf->setSignature($publicKey, $privateKey, $this->password, '', 2, []);

        // Crear el sellado de tiempo
        $pdf->setTimeStamp('http://timestamp.digicert.com');

        // Crea la carpeta si no existe
        if (!file_exists(dirname($outputPath))) {
            mkdir(dirname($outputPath), 0777, true);
        }

        // Guardar el PDF firmado
        $pdf->Output($outputPath . '.pdf', 'F');
    }
}