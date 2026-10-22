<?php

namespace App\Http\Controllers\Web;

use App\CertificadoFirmante;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CertificadoFirmantesController extends Controller
{
    public function index()
    {
        $firmantes = CertificadoFirmante::asegurarRegistros();

        return view('app.configuraciones.certificado_firmantes', compact('firmantes'));
    }

    public function update(Request $request)
    {
        $this->validate($request, [
            'firmantes' => 'required|array',
            'firmantes.*.nombre' => 'required|string|max:150',
            'firmantes.*.cargo' => 'required|string|max:255',
        ]);

        $clavesValidas = array_keys(CertificadoFirmante::defaults());

        foreach ($request->get('firmantes', []) as $clave => $datos) {
            if (!in_array($clave, $clavesValidas, true)) {
                continue;
            }

            $firmante = CertificadoFirmante::where('clave', $clave)->first();
            if (!$firmante) {
                continue;
            }

            $firmante->update([
                'nombre' => trim($datos['nombre']),
                'cargo' => trim($datos['cargo']),
            ]);
        }

        return redirect()
            ->route('configuraciones.certificado_firmantes')
            ->with('success', 'Firmantes de certificados actualizados correctamente.');
    }
}
