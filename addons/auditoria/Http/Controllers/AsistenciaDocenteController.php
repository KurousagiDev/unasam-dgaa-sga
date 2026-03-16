<?php

namespace Auditoria\Http\Controllers;

use App\CursoProgramado;
use App\Trabajador;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;
use PDF;

class AsistenciaDocenteController extends Controller
{
    /**
     * Auditorías de asistencia por docente.
     */
    public function index(Request $request)
    {
        $semestres = $this->listarSemestres();
        $semestre = $this->inicializarSemestre($request);
        $docentes = DB::connection('sqlsrv')->select('sga.usako_listar_docentes_por_semestre ?', [$semestre]);
        return view('auditoria::pages.asistencia_docente.index', compact('semestres', 'semestre', 'docentes'));
    }

    /**
     * Reporte de auditoría de asistencia del docente.
     */
    public function reporte(Request $request)
    {
        $semestre = $request->get('semestre');
        $codigo = $request->get('codigo');

        $docente = Trabajador::where('Trabajador', $codigo)->first();

        if (!$semestre || !$codigo) {
            abort(400, 'Faltan parámetros semestre y codigo');
        }

        $cursosProgramados = CursoProgramado::where('TrabajadorTeoria', $codigo)
            ->where('Semestre', $semestre)
            ->where('tipo', '!=', 'H')
            ->get();
        
        $auditoria = [];
        foreach ($cursosProgramados as $cursoProgramado) {
            $datoscurso = $cursoProgramado->datoscurso;
            $cabecera = [
                'escuela_nombre' => $datoscurso && $datoscurso->escuela ? $datoscurso->escuela->nombre : null,
                'curricula'      => $datoscurso ? $datoscurso->Curricula : null,
                'curso_codigo'   => $datoscurso ? $datoscurso->Curso : null,
                'curso_nombre'   => $datoscurso ? $datoscurso->Nombre : null,
            ];

            $rows = DB::connection('sqlsrv')->select(
                'EXEC asistencia.usako_docente_asistencias_estado_auditoria ?',
                [$cursoProgramado->CursoProgramado]
            );

            $semanasUnicas = [];
            $sesiones = [];
            $matriz = [];

            if (count($rows) > 0) {
                $semanasUnicas = collect($rows)->pluck('numero_semana')->unique()->sort()->values()->all();
                $primeraSemana = $semanasUnicas[0] ?? null;
                $filasPrimeraSemana = collect($rows)->where('numero_semana', $primeraSemana)->sortBy('numero_sesion');

                foreach ($filasPrimeraSemana as $f) {
                    $sesiones[] = [
                        'numero_sesion' => $f->numero_sesion,
                        'tipo_sesion'   => $f->tipo_sesion ?? $f->numero_sesion,
                    ];
                }

                foreach ($rows as $r) {
                    $matriz[$r->numero_semana][$r->numero_sesion] = [
                        'estado_resumen' => $r->estado_resumen ?? '',
                        'situacion'      => $r->situacion ?? '',
                        'color'         => $r->color ?? null,
                    ];
                }
            }

            $auditoria[] = [
                'curso_programado_id' => $cursoProgramado->CursoProgramado,
                'cabecera' => $cabecera,
                'semanas' => $semanasUnicas,
                'sesiones' => $sesiones,
                'matriz' => $matriz,
            ];
        }

        if ($request->has('print')) {
            return PDF::loadView('auditoria::pages.asistencia_docente.print', compact('semestre', 'codigo', 'auditoria', 'docente'))
                ->setPaper('b4')
                ->inline('Auditoria de asistencia - ' . ($docente ? $docente->NombreCompleto : $codigo) . ' - ' . $semestre . '.pdf');
        }

        return view('auditoria::pages.asistencia_docente.reporte', compact('semestre', 'codigo', 'auditoria', 'docente'));
    }
}
