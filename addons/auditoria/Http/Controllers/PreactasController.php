<?php

namespace Auditoria\Http\Controllers;

use App\Curricula;
use App\CursoProgramado;
use App\Escuela;
use App\NotaAudit;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;
use PDF;

class PreactasController extends Controller
{
    public function index(Request $request)
    {
        return view('auditoria::pages.preactas.index');
    }

    public function show(Request $request, CursoProgramado $curso_programado)
    {

        $curso_programado->datoscurso = $curso_programado->datoscurso()->first();

        if ($request->has('print')) {

            $data = $this->data($request, $curso_programado);
            $notas_agrupadas = $data['notas_agrupadas'];
            $batches = $data['batches'];
            $new_notas = $data['new_notas'];
            $espaciado = $data['espaciado'];

            return PDF::loadView('auditoria::pages.preactas.print', compact('curso_programado', 'notas_agrupadas', 'batches', 'new_notas', 'espaciado'))
                ->setOrientation('landscape')
                ->inline('Auditoria de preactas - ' . $curso_programado->datoscurso->Nombre . ' - ' . $curso_programado->Seccion . '.pdf');
        }


        return view('auditoria::pages.preactas.show', compact('curso_programado'));
    }

    public function data(Request $request, CursoProgramado $curso_programado)
    {
        $notas = NotaAudit::select('sga.notas.*', 'Alumno.NombreCompleto as nombre_completo', DB::raw('DENSE_RANK() OVER (PARTITION BY sga.notas.batch ORDER BY Alumno.NombreCompleto) AS rn'))
            ->join('Alumno', 'Alumno.Alumno', '=', 'sga.notas.alumno_id')
            ->where('curso_programado_id', $curso_programado->CursoProgramado)->withTrashed()
            
            ->orderBy('created_at')
            ->orderBy('nombre_completo')
            ->get();
        $espaciado = true;

        if ($request->has('alumno')) {
            $notas = $notas->whereLoose('alumno_id', $request->alumno);
            $espaciado = false;
        }

        // From notas, get the unique batches and created_at date
        $batches = $notas->pluck('created_at', 'batch')->sort();

        $notas_agrupadas = $notas->groupBy('batch');
        $batchOrdenados = $batches->keys();
        $curso_programado->load('datoscurso');
        $new_notas = collect();

        foreach ($batchOrdenados as $indice => $batch) {
            $n = $notas_agrupadas->get($batch);
            $batchAnterior = $indice > 0 ? $batchOrdenados[$indice - 1] : null;

            $usuarios = DB::connection('sqlsrv')->table('sga.usuarios_todos')->select(DB::raw("CONCAT(id, ': ', nombre, ' - ', tipo) as nombre"))->whereIn('id', $n->pluck('usuario_id')->unique()->toArray())->get();
            $usuarios = collect($usuarios)->pluck('nombre')->implode('nombre');
            $new_notas[$batch] = [
                'batch' => $batch,
                'batch_original' => $n->first()->batch,
                'batch_anterior' => $batchAnterior,
                'fecha_min' => $n->min('created_at'),
                'fecha_max' => $n->max('created_at'),
                'usuarios' => $usuarios,
                'estacion' => $n->first()->database_user,
                'variables' => $n->sortBy('id')->pluck('variable', 'formula_id'),
                'datos' => $n->groupBy('alumno_id')->map(function ($n) {
                    $new_array = [
                        'n' => $n->first()->rn,
                        'codigo' => $n->first()->alumno_id,
                        'nombre_completo' => $n->first()->nombre_completo,
                    ];
                    foreach ($n as $nota) {
                        $new_array[$nota->variable] = round($nota->valor, 2);
                        $new_array[$nota->formula_id] = round($nota->valor, 2);
                    }
                    return collect($new_array);
                })
            ];
        }

        //dd($notas_agrupadas->first()[0]);
        
        return compact('curso_programado', 'notas_agrupadas', 'batches', 'new_notas', 'espaciado');
    }
}
