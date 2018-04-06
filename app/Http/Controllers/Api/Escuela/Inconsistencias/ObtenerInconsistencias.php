<?php

namespace App\Http\Controllers\Api\Escuela\Inconsistencias;

use DB;

class ObtenerInconsistencias
{
    /**
     *
     * Distribución de horarios por turno
     *
     * @param $escuela
     * @param $semestre
     * @param $seccion
     * @return array
     */
    public function horariosPorTurno($escuela, $semestre, $seccion)
    {
        $handle = DB::connection('sqlsrv')->getPdo();
        $handle->exec('SET QUOTED_IDENTIFIER ON');
        $handle->exec('SET ANSI_WARNINGS ON');
        $handle->exec('SET ANSI_PADDING ON');
        $handle->exec('SET ANSI_NULLS ON');
        $handle->exec('SET CONCAT_NULL_YIELDS_NULL ON');

        $horarios_par_impar = collect(DB::connection('sqlsrv')
            ->select('EXEC sga.kw_inconsistencias_escuela_turno_par_impar ?,?,?', [$semestre, $escuela, $seccion]));

        $horarios_par_impar->map(function ($horario) {
            $horario->curso = utf8_encode($horario->curso);
            $horario->docente = utf8_encode($horario->docente);
            $horario->tipos = collect(explode(',', $horario->tipo_hora));
            $horario->tipos->transform(function ($hora) {
                return $hora = trim($hora) == 'T' ? 'Teoría' : 'Práctica';
            });
            $horario->tipos = implode(' y ', $horario->tipos->toArray());
            $horario->justificacion = '';
            return $horario;
        });

        $horarios_ciclos_pares = $horarios_par_impar->filter(function ($horario) {
            return $horario->valor % 2 == 0;
        })->groupBy('valor');
        $horarios_ciclos_impares = $horarios_par_impar->filter(function ($horario) {
            return $horario->valor % 2 != 0;
        })->groupBy('valor');


        return [$horarios_ciclos_pares, $horarios_ciclos_impares];
    }

    /**
     * Cursos que pasan del límite de alumnos
     */
    public function cursosPasanLimite($sede, $escuela, $semestre, $cantidad_maxima_estudiantes)
    {
        $cursos_sobrepasan_cupos = collect(DB::connection('sqlsrv')
            ->select('EXEC sga.kw_inconsistencias_escuela_limite_matriculados ?,?,?,?', [$sede, $semestre, $escuela, $cantidad_maxima_estudiantes]));
        $cursos_sobrepasan_cupos->map(function ($curso) {
            $curso->departamento = utf8_encode($curso->departamento);
            $curso->escuela = utf8_encode($curso->escuela);
            $curso->curso = utf8_encode($curso->curso);
            $curso->docente = utf8_encode($curso->docente);
            $curso->detalles_visible = false;
            $curso->justificacion = '';
            return $curso;
        });

        return $cursos_sobrepasan_cupos;
    }

    /**
     * Cursos que no llegan al mínimo de alumnos
     */
    public function cursosSinSuficientesAlumnos($sede, $escuela, $semestre)
    {

        $cursos_sin_numero_minimo = collect(DB::connection('sqlsrv')
            ->select('EXEC sga.kw_inconsistencias_escuela_minimo_matriculados ?,?,?', [$sede, $semestre, $escuela]));
        $cursos_sin_numero_minimo->map(function ($curso) {
            $curso->departamento = utf8_encode($curso->departamento);
            $curso->escuela = utf8_encode($curso->escuela);
            $curso->curso = utf8_encode($curso->curso);
            $curso->docente = utf8_encode($curso->docente);
            $curso->detalles_visible = false;
            $curso->alumnos_requeridos_minimos = (int)$curso->alumnos_requeridos_minimos;
            $curso->alumnos_requeridos = (int)$curso->alumnos_requeridos;
            $curso->justificacion = '';
            return $curso;
        });

        return $cursos_sin_numero_minimo;
    }
}