<?php

namespace App\Services\Horario;

/**
 * Simulación de generación por programación por restricciones (CSP / CP-SAT).
 * Boilerplate: reemplazar por solver real (OR-Tools u otro).
 */
class GeneradorCspSimulacionService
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

    /** @var array */
    protected $mensajesViolacion = [
        'Restricción dura: cruce de docente',
        'Restricción dura: cruce de ambiente',
        'Restricción dura: horas prohibidas del docente',
        'Restricción suave: preferencia de bloque no satisfecha',
        'Restricción suave: capacidad sobredimensionada',
        'Sin dominio factible tras propagación',
    ];

    /**
     * @param  string|int $escuelaId
     * @param  string     $semestre
     * @return array
     */
    public function metadataSolver($escuelaId, $semestre)
    {
        return [
            'nombre' => 'SGA-CSP Solver',
            'version' => '3.1.0',
            'motor' => 'CP-SAT (constraint programming)',
            'tiempo_limite_ms' => 8000,
            'variables_estimadas' => 24680,
            'restricciones_duras' => [
                'sin_cruce_docente',
                'sin_cruce_ambiente',
                'cupo_ambiente',
                'horas_tipo_TP',
                'bloques_prohibidos',
            ],
            'restricciones_suaves' => [
                'preferencia_docente',
                'compactacion_ciclo',
                'evitar_huecos',
                'balance_manana_tarde',
            ],
            'escuela_id' => $escuelaId,
            'semestre' => $semestre,
        ];
    }

    /**
     * @return array
     */
    public function pasosCarga()
    {
        return [
            ['progreso' => 12, 'mensaje' => 'Construyendo variables de decisión…'],
            ['progreso' => 28, 'mensaje' => 'Registrando restricciones duras…'],
            ['progreso' => 48, 'mensaje' => 'Registrando restricciones suaves…'],
            ['progreso' => 68, 'mensaje' => 'Propagando dominios…'],
            ['progreso' => 88, 'mensaje' => 'Buscando solución factible…'],
            ['progreso' => 100, 'mensaje' => 'Solver listo para asignación.'],
        ];
    }

    /**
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

        usleep(mt_rand(160000, 340000));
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
     * @param  array|\stdClass $curso
     * @return array
     */
    public function resolverCurso($curso)
    {
        $curso = (object) $curso;

        usleep(mt_rand(200000, 450000));

        $roll = mt_rand(1, 100);

        if ($roll <= 7) {
            return [
                'ok' => false,
                'mensaje' => $this->elegir([
                    'Sin dominio factible tras propagación',
                    'Restricción dura: cruce de docente',
                    'Restricción dura: cruce de ambiente',
                ]),
                'curso_id' => isset($curso->curso_id) ? $curso->curso_id : null,
                'tipo_hora' => isset($curso->tipo_hora) ? $curso->tipo_hora : null,
            ];
        }

        $ambiente = $this->elegir($this->ambientes);
        $bloque = $this->elegir($this->dias) . ' ' . $this->elegir($this->horas);
        $costo = round($this->aleatorio(0, 18), 1);

        // ~75% factible óptimo/aceptable, ~18% factible con costo suave, resto ya cubierto por error
        if ($roll <= 75) {
            return [
                'ok' => true,
                'mensaje' => 'ok',
                'curso_id' => isset($curso->curso_id) ? $curso->curso_id : null,
                'tipo_hora' => isset($curso->tipo_hora) ? $curso->tipo_hora : null,
                'ambiente_asignado' => $ambiente,
                'bloque_asignado' => $bloque,
                'costo_suave' => $costo,
                'resultado' => 'factible',
                'revisar' => false,
            ];
        }

        $mensaje = $this->elegir([
            'Restricción suave: preferencia de bloque no satisfecha',
            'Restricción suave: capacidad sobredimensionada',
            'Restricción suave: hueco en la jornada del docente',
        ]);

        return [
            'ok' => true,
            'mensaje' => $mensaje,
            'curso_id' => isset($curso->curso_id) ? $curso->curso_id : null,
            'tipo_hora' => isset($curso->tipo_hora) ? $curso->tipo_hora : null,
            'ambiente_asignado' => $ambiente,
            'bloque_asignado' => $bloque,
            'costo_suave' => round($this->aleatorio(12, 35), 1),
            'resultado' => 'compromiso',
            'revisar' => true,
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
