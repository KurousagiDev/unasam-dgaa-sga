<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Configuracion extends Model
{
    protected $table = 'configuraciones';

    protected $fillable = [
        'actas', 'numero_maximo_cursos', 'permitir_adelantar_cursos', 'matricula', 'monto_matricula', 'pedir_ficha', 'semestre'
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
