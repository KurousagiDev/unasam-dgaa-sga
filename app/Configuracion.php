<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Configuracion extends Model
{
    protected $table = 'configuraciones';

    protected $fillable = [
        'actas',
        'numero_maximo_cursos', 'permitir_adelantar_cursos', 'matricula', 'monto_matricula', 'pedir_ficha', 'semestre',
        'prematricula', 'intencion_matricula', 'vouchers', 'evaluacion_academica', 'retiro_materias', 'retiro_materias_riesgo', 'ver_carga', 'actas_validables', 'puede_matricular',
        'fecha_acta'
    ];


    protected $casts = [
        'prematricula' => 'boolean',
        'matricula' => 'boolean',
        'intencion_matricula' => 'boolean',
        'actas' => 'boolean',
        'pedir_ficha' => 'boolean',
        'vouchers' => 'boolean',
        'numero_maximo_cursos' => 'integer',
        'permitir_adelantar_cursos' => 'boolean',
        'puede_matricular' => 'boolean',
        'evaluacion_academica' => 'boolean',
        'retiro_materias' => 'boolean',
        'retiro_materias_riesgo' => 'boolean',
        'ver_carga' => 'boolean',
        'actas_validables' => 'boolean',
        'convalidacion_forzar_proceso' => 'boolean',
        'convalidacion_curricula_grupo_desde' => 'integer',
        'convalidacion_curricula_grupo_hasta' => 'integer',
    ];

    /**
     * Devuelve el primer registro en estado activo, ordenado por semestre reciente.
     *
     * @param $query
     * @return mixed
     */
    public function scopeActivo($query)
    {
        return $query->orderBy('semestre', 'desc')->where('activo', 1)->first();
    }
}
