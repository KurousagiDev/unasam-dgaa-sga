<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Semestre;
use Illuminate\Http\Request;

class DocumentosNormativaController extends Controller
{
    public function index(Request $request)
    {
        $semestres = Semestre::ordenado()->get();
        $semestre = $request->get('semestre', config('settings.semestre'));

        $cronogramaPath = public_path('res/cronogramas/' . $semestre . '.pdf');
        $directivaPath = public_path('res/cronogramas/directiva_' . $semestre . '.pdf');
        $reglamentoPath = public_path('manual/reglamento_gestion_pregrado.pdf');
        $reglamentoOldPath = public_path('manual/reglamento_gestion_pregrado_old.pdf');

        $existeCronograma = file_exists($cronogramaPath);
        $existeDirectiva = file_exists($directivaPath);
        $existeReglamento = file_exists($reglamentoPath);
        $existeReglamentoOld = file_exists($reglamentoOldPath);

        return view('app.documentos_normativa.index', compact(
            'semestres',
            'semestre',
            'existeCronograma',
            'existeDirectiva',
            'existeReglamento',
            'existeReglamentoOld'
        ));
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'semestre' => 'required',
            'cronograma' => 'mimes:pdf',
            'directiva' => 'mimes:pdf',
            'reglamento' => 'mimes:pdf',
        ]);

        if (!$request->hasFile('cronograma') && !$request->hasFile('directiva') && !$request->hasFile('reglamento')) {
            return redirect()
                ->route('documentos_normativa.index', ['semestre' => $request->get('semestre')])
                ->with('error', 'Debe seleccionar al menos un archivo PDF para subir.');
        }

        $semestre = $request->get('semestre');
        if (!Semestre::where('Semestre', $semestre)->exists()) {
            return redirect()
                ->route('documentos_normativa.index')
                ->with('error', 'El semestre seleccionado no es válido.');
        }

        $subidos = [];

        if ($request->hasFile('cronograma')) {
            $request->file('cronograma')->move(
                public_path('res/cronogramas'),
                $semestre . '.pdf'
            );
            $subidos[] = 'cronograma ' . $semestre . '.pdf';
        }

        if ($request->hasFile('directiva')) {
            $request->file('directiva')->move(
                public_path('res/cronogramas'),
                'directiva_' . $semestre . '.pdf'
            );
            $subidos[] = 'directiva_' . $semestre . '.pdf';
        }

        if ($request->hasFile('reglamento')) {
            $this->reemplazarReglamento($request->file('reglamento'));
            $subidos[] = 'reglamento_gestion_pregrado.pdf';
        }

        return redirect()
            ->route('documentos_normativa.index', ['semestre' => $semestre])
            ->with('success', 'Archivos actualizados: ' . implode(', ', $subidos) . '.');
    }

    /**
     * Respalda el reglamento vigente como _old y guarda el nuevo PDF.
     *
     * @param  \Illuminate\Http\UploadedFile  $archivo
     * @return void
     */
    protected function reemplazarReglamento($archivo)
    {
        $actual = public_path('manual/reglamento_gestion_pregrado.pdf');
        $old = public_path('manual/reglamento_gestion_pregrado_old.pdf');

        if (file_exists($actual)) {
            if (file_exists($old)) {
                unlink($old);
            }
            rename($actual, $old);
        }

        $archivo->move(public_path('manual'), 'reglamento_gestion_pregrado.pdf');
    }
}
