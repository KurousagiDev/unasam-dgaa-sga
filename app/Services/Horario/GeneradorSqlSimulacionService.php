<?php

namespace App\Services\Horario;

/**
 * Simulación del generador SQL de horarios (mock demostrativo).
 * Los mensajes reflejan respuestas reales de los SP; luego se puede
 * reemplazar programarCurso() por la invocación real.
 */
class GeneradorSqlSimulacionService
{
    /**
     * Metadatos del motor SQL (placeholder de demo).
     *
     * @param  string|int $escuelaId
     * @param  string     $semestre
     * @return array
     */
    public function metadataMotor($escuelaId, $semestre)
    {
        return [
            'nombre' => 'SGA-SQL Scheduler',
            'version' => '1.8.0',
            'motor' => 'SQL Server Stored Procedures',
            'procedimientos' => [
                'kw_escuela_obtener_cursos_programados_con_restricciones',
                'kw_escuela_curso_obtener_prioridad_ambientes',
                'kw_horarios_curso_obtener_separacion',
                'kw_genera_horarios_dias_obten_distribucion',
                'spIT_CACargaLectivaNuevo',
            ],
            'restricciones' => [
                'ambiente', 'docente', 'capacidad', 'tipo_hora', 'cruces',
            ],
            'escuela_id' => $escuelaId,
            'semestre' => $semestre,
        ];
    }

    /**
     * Pasos simulados de preparación del motor SQL.
     *
     * @return array
     */
    public function pasosPreparacion()
    {
        return [
            ['progreso' => 15, 'mensaje' => 'Abriendo conexión SQL Server…'],
            ['progreso' => 35, 'mensaje' => 'Aplicando SET ANSI / QUOTED_IDENTIFIER…'],
            ['progreso' => 55, 'mensaje' => 'Precargando restricciones de ambiente…'],
            ['progreso' => 75, 'mensaje' => 'Preparando procedimientos de distribución…'],
            ['progreso' => 100, 'mensaje' => 'Motor SQL listo para programar.'],
        ];
    }

    /**
     * Ejecuta un paso de preparación simulada.
     *
     * @param  int $indice
     * @return array
     */
    public function ejecutarPasoPreparacion($indice)
    {
        $pasos = $this->pasosPreparacion();
        $total = count($pasos);
        $indice = (int) $indice;

        if ($indice < 0 || $indice >= $total) {
            return [
                'ok' => false,
                'mensaje' => 'Paso de preparación fuera de rango',
                'progreso' => 0,
                'completado' => false,
                'total_pasos' => $total,
            ];
        }

        usleep(mt_rand(120000, 260000));

        $paso = $pasos[$indice];

        return [
            'ok' => true,
            'mensaje' => $paso['mensaje'],
            'progreso' => $paso['progreso'],
            'paso' => $indice,
            'total_pasos' => $total,
            'completado' => ($indice === $total - 1),
        ];
    }

    /**
     * Simula la programación SQL de un curso.
     * Distribución aproximada de mensajes (demo):
     * - ok (~80%)
     * - sin ambiente/sección/grupos (~10%)
     * - horas completas (~5%)
     * - "Se grabó correctamente… sección 2…" como error lógico (~5%)
     *
     * @param  array|\stdClass $curso
     * @return array
     */
    public function programarCurso($curso)
    {
        $curso = (object) $curso;
        $cursoId = isset($curso->curso_id) ? $curso->curso_id : null;
        $tipoHora = isset($curso->tipo_hora) ? $curso->tipo_hora : null;
        $seccion = isset($curso->seccion) ? $curso->seccion : 2;

        usleep(mt_rand(180000, 420000));

        $roll = mt_rand(1, 100);

        if ($roll <= 80) {
            return [
                'ok' => true,
                'mensaje' => 'ok',
                'curso_id' => $cursoId,
                'tipo_hora' => $tipoHora,
            ];
        }

        if ($roll <= 90) {
            return [
                'ok' => false,
                'mensaje' => 'Sin ambiente, sección o grupos disponibles para programar',
                'curso_id' => $cursoId,
                'tipo_hora' => $tipoHora,
            ];
        }

        if ($roll <= 95) {
            return [
                'ok' => false,
                'mensaje' => 'ERROR... Horas completas no se pueden programar más horas',
                'curso_id' => $cursoId,
                'tipo_hora' => $tipoHora,
            ];
        }

        // Respuesta ambigua del SP: texto de éxito pero no es "ok" → se trata como error.
        return [
            'ok' => false,
            'mensaje' => 'Se grabó correctamente. Esta es la seccion ' . $seccion . ' del curso ' . ($cursoId ?: '—'),
            'curso_id' => $cursoId,
            'tipo_hora' => $tipoHora,
        ];
    }
}
