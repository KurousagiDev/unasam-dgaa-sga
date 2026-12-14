<?php

namespace App\Services\Horario;

/**
 * Simulación de inferencia ML para el generador de horarios.
 * Pensado como boilerplate: aquí se reemplazará por llamadas reales al modelo.
 */
class GeneradorMlSimulacionService
{
    /** @var array */
    protected $ambientes = [
        'G300', 'N102', 'N201', 'N402', 'N406',
        'G301', 'G302', 'G303', 'G304', 'G305',
    ];

    /** @var array */
    protected $dias = ['Lun', 'Mar', 'Mié', 'Jue', 'Vie'];

    /** @var array */
    protected $horas = [
        '07:00-09:00', '09:00-11:00', '11:00-13:00',
        '14:00-16:00', '16:00-18:00', '18:00-20:00',
    ];

    /**
     * Metadatos del modelo (placeholder hasta conectar el runtime real).
     *
     * @param  string|int $escuelaId
     * @param  string     $semestre
     * @return array
     */
    public function metadataModelo($escuelaId, $semestre)
    {
        return [
            'nombre' => 'SGA-HorariosNet',
            'version' => '2.4.1',
            'arquitectura' => 'Gradient Boosting + Constraint Layer',
            'entrenado_en' => '2026-02-18',
            'semestres_entrenamiento' => 12,
            'muestras' => 184320,
            'accuracy' => 94.7,
            'f1' => 93.2,
            'precision' => 95.1,
            'recall' => 91.4,
            'features' => [
                'ciclo', 'tipo_hora', 'horas', 'capacidad_ambiente',
                'preferencia_docente', 'historial_cruces', 'demanda_matricula',
            ],
            'escuela_id' => $escuelaId,
            'semestre' => $semestre,
        ];
    }

    /**
     * Pasos simulados de carga / warmup del modelo.
     *
     * @return array
     */
    public function pasosCarga()
    {
        return [
            ['progreso' => 12, 'mensaje' => 'Inicializando runtime de inferencia…'],
            ['progreso' => 28, 'mensaje' => 'Descargando pesos del modelo…'],
            ['progreso' => 45, 'mensaje' => 'Descargando pesos del modelo…'],
            ['progreso' => 61, 'mensaje' => 'Compilando capa de restricciones…'],
            ['progreso' => 78, 'mensaje' => 'Compilando capa de restricciones…'],
            ['progreso' => 91, 'mensaje' => 'Calibrando umbral de confianza…'],
            ['progreso' => 100, 'mensaje' => 'Modelo listo para inferencia.'],
        ];
    }

    /**
     * Ejecuta un paso de carga simulada (latencia artificial).
     *
     * @param  int $indice
     * @return array
     */
    public function ejecutarPasoCarga($indice)
    {
        $pasos = $this->pasosCarga();
        $total = count($pasos);
        $indice = (int) $indice;

        if ($indice < 0 || $indice >= $total) {
            return [
                'ok' => false,
                'mensaje' => 'Paso de carga fuera de rango',
                'progreso' => 0,
                'completado' => false,
                'total_pasos' => $total,
            ];
        }

        // Latencia simulada de I/O / carga de pesos
        usleep(mt_rand(180000, 320000));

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
     * Simula la inferencia de un curso (latencia + predicción pseudoaleatoria).
     *
     * @param  array|\stdClass $curso
     * @param  float           $umbral
     * @return array
     */
    public function inferirCurso($curso, $umbral = 0.85)
    {
        $curso = (object) $curso;
        $umbral = (float) $umbral;
        if ($umbral <= 0 || $umbral > 1) {
            $umbral = 0.85;
        }

        // Latencia simulada de inferencia por curso
        usleep(mt_rand(220000, 480000));

        // ~8% de fallos simulados para ejercitar el flujo de error en UI
        if (mt_rand(1, 100) <= 8) {
            return [
                'ok' => false,
                'mensaje' => 'No se pudo inferir una asignación válida (restricciones conflictivas)',
                'curso_id' => isset($curso->curso_id) ? $curso->curso_id : null,
                'tipo_hora' => isset($curso->tipo_hora) ? $curso->tipo_hora : null,
            ];
        }

        $confianza = round($this->aleatorio(0.72, 0.98), 3);
        $ambiente = $this->elegir($this->ambientes);
        $bloque = $this->elegir($this->dias) . ' ' . $this->elegir($this->horas);
        $revisar = $confianza < $umbral;

        return [
            'ok' => true,
            'mensaje' => $revisar
                ? 'Predicción bajo umbral; requiere revisión manual'
                : 'ok',
            'curso_id' => isset($curso->curso_id) ? $curso->curso_id : null,
            'tipo_hora' => isset($curso->tipo_hora) ? $curso->tipo_hora : null,
            'confianza' => $confianza,
            'ambiente_predicho' => $ambiente,
            'bloque_predicho' => $bloque,
            'revisar' => $revisar,
            'umbral' => $umbral,
        ];
    }

    /**
     * @param  float $min
     * @param  float $max
     * @return float
     */
    protected function aleatorio($min, $max)
    {
        return $min + (mt_rand() / mt_getrandmax()) * ($max - $min);
    }

    /**
     * @param  array $arr
     * @return mixed
     */
    protected function elegir(array $arr)
    {
        return $arr[array_rand($arr)];
    }
}
