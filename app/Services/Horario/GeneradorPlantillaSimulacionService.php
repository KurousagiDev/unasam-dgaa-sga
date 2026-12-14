<?php

namespace App\Services\Horario;

/**
 * Simulación de generación por plantilla del semestre anterior.
 * Boilerplate: reemplazar por clonado real de carga lectiva.
 */
class GeneradorPlantillaSimulacionService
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
    protected $mensajesConflicto = [
        'Conflicto: docente cambió respecto a la plantilla',
        'Conflicto: ambiente no disponible en el semestre actual',
        'Conflicto: cruce detectado al reutilizar el bloque',
        'Curso nuevo: sin correspondencia en semestre origen',
        'Ajuste menor: capacidad insuficiente en ambiente plantilla',
    ];

    /**
     * @param  string|int $escuelaId
     * @param  string     $semestre
     * @param  string     $semestreOrigen
     * @return array
     */
    public function metadataPlantilla($escuelaId, $semestre, $semestreOrigen)
    {
        return [
            'nombre' => 'SGA-PlantillaClone',
            'version' => '1.3.0',
            'estrategia' => 'Clonado + resolución de conflictos',
            'semestre_origen' => $semestreOrigen,
            'semestre_destino' => $semestre,
            'tasa_reuso_esperada' => 78.4,
            'conflictos_tipicos' => 12.1,
            'cursos_nuevos_tipicos' => 9.5,
            'reglas' => [
                'reutilizar_ambiente',
                'reutilizar_bloque',
                'detectar_cambio_docente',
                'marcar_cursos_nuevos',
                'resolver_cruces',
            ],
            'escuela_id' => $escuelaId,
            'semestre' => $semestre,
        ];
    }

    /**
     * Calcula un semestre origen plausible a partir del actual.
     *
     * @param  string $semestre
     * @return string
     */
    public function semestreAnterior($semestre)
    {
        $semestre = trim((string) $semestre);

        if (preg_match('/^(\d{4})\s*[-_]?\s*(I{1,2}|1|2)$/i', $semestre, $m)) {
            $anio = (int) $m[1];
            $periodo = strtoupper($m[2]);
            if ($periodo === '1') {
                $periodo = 'I';
            }
            if ($periodo === '2') {
                $periodo = 'II';
            }
            if ($periodo === 'I') {
                return ($anio - 1) . '-II';
            }
            return $anio . '-I';
        }

        return $semestre . ' (ant.)';
    }

    /**
     * @return array
     */
    public function pasosCarga()
    {
        return [
            ['progreso' => 15, 'mensaje' => 'Localizando carga lectiva del semestre origen…'],
            ['progreso' => 35, 'mensaje' => 'Emparejando curricula y secciones…'],
            ['progreso' => 55, 'mensaje' => 'Copiando ambientes y bloques reutilizables…'],
            ['progreso' => 75, 'mensaje' => 'Detectando conflictos y cursos nuevos…'],
            ['progreso' => 100, 'mensaje' => 'Plantilla lista para aplicar.'],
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

        usleep(mt_rand(150000, 300000));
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
    public function aplicarCurso($curso)
    {
        $curso = (object) $curso;

        usleep(mt_rand(180000, 420000));

        $roll = mt_rand(1, 100);

        // Fallo duro poco frecuente
        if ($roll <= 6) {
            return [
                'ok' => false,
                'mensaje' => 'No se pudo aplicar la plantilla (datos incompletos en semestre origen)',
                'curso_id' => isset($curso->curso_id) ? $curso->curso_id : null,
                'tipo_hora' => isset($curso->tipo_hora) ? $curso->tipo_hora : null,
            ];
        }

        $ambiente = $this->elegir($this->ambientes);
        $bloque = $this->elegir($this->dias) . ' ' . $this->elegir($this->horas);

        // ~70% reutilizado, ~18% conflicto, ~12% curso nuevo
        if ($roll <= 70) {
            return [
                'ok' => true,
                'mensaje' => 'ok',
                'curso_id' => isset($curso->curso_id) ? $curso->curso_id : null,
                'tipo_hora' => isset($curso->tipo_hora) ? $curso->tipo_hora : null,
                'ambiente_origen' => $ambiente,
                'bloque_origen' => $bloque,
                'resultado' => 'reutilizado',
                'revisar' => false,
            ];
        }

        if ($roll <= 88) {
            $mensaje = $this->elegir($this->mensajesConflicto);
            return [
                'ok' => true,
                'mensaje' => $mensaje,
                'curso_id' => isset($curso->curso_id) ? $curso->curso_id : null,
                'tipo_hora' => isset($curso->tipo_hora) ? $curso->tipo_hora : null,
                'ambiente_origen' => $ambiente,
                'bloque_origen' => $bloque,
                'resultado' => 'conflicto',
                'revisar' => true,
            ];
        }

        return [
            'ok' => true,
            'mensaje' => 'Curso nuevo: sin correspondencia en semestre origen',
            'curso_id' => isset($curso->curso_id) ? $curso->curso_id : null,
            'tipo_hora' => isset($curso->tipo_hora) ? $curso->tipo_hora : null,
            'ambiente_origen' => null,
            'bloque_origen' => null,
            'resultado' => 'nuevo',
            'revisar' => true,
        ];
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
