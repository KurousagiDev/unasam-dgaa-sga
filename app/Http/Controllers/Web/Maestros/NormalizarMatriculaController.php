<?php

namespace App\Http\Controllers\Web\Maestros;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Session;

class NormalizarMatriculaController extends Controller
{
    protected $procedimientos = [
        'cargas_integradas' => 'kw_inconsistencias_matricula_normalizar_cargas_integradas',
        'nombres_docentes' => 'kw_inconsistencias_matricula_normalizar_nombres_docentes_en_horarios',
    ];

    protected $etiquetas = [
        'cargas_integradas' => 'Normalizar cargas integradas',
        'nombres_docentes' => 'Normalizar nombres de docentes en horarios',
    ];

    public function index(Request $request)
    {
        $semestre = $request->get('semestre', config('settings.semestre'));

        return view('pages.normalizar_matricula.index', compact('semestre'));
    }

    public function ejecutar(Request $request)
    {
        $this->validate($request, [
            'semestre' => 'required',
            'procedimiento' => 'required|in:cargas_integradas,nombres_docentes',
        ]);

        $semestre = $request->get('semestre');
        $clave = $request->get('procedimiento');
        $sp = $this->procedimientos[$clave];
        $etiqueta = $this->etiquetas[$clave];

        try {
            DB::connection('sqlsrv')->statement(
                'EXEC sga.' . $sp . ' ?',
                [$semestre]
            );

            Session::flash('flash_message', $etiqueta . ' ejecutado correctamente para el semestre ' . $semestre . '.');
        } catch (\Exception $e) {
            Session::flash('flash_error', 'Error al ejecutar "' . $etiqueta . '": ' . $e->getMessage());
        }

        return redirect()->route('normalizar_matricula.index', ['semestre' => $semestre]);
    }
}
