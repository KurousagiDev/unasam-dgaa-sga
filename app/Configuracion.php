<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Configuracion extends Model
{
    protected $table = 'configuraciones';

    protected $fillable = [
        'semestre',
        'activo',
        'actas',
        'intencion_matricula',
        'prematricula',
        'matricula',
        'matricula_extemporanea',
        'validacion_matricula',
        'matriculas_eliminables_sin_restriccion',
        'monto_matricula',
        'pedir_ficha',
        'permitir_llenado_docente',
        'semestre_equivalente',
        'numero_maximo_cursos',
        'permitir_adelantar_cursos',
        'subir_vouchers',
        'vouchers',
        'monto_creditos',
        'proceso_matricula_id',
        'semestre_inicial_kpis_id',
        'anio',
        'criticos_virtuales',
        'cursos_virtuales',
        'curso_semestre',
        'requerimiento_materia',
        'semestre_adelanto',
        'reincorporacion',
        'reincorporacion_estado_id',
        'retiro',
        'reserva',
        'evaluacion_academica',
        'retiro_materias',
        'retiro_materias_riesgo',
        'horas_maximas',
        'ver_cargas',
        'fecha_acta',
        'asistencias_regularizar',
        'actas_validables',
        'convalidacion_forzar_proceso',
        'convalidacion_semestre',
        'convalidacion_curricula_grupo_desde',
        'convalidacion_curricula_grupo_hasta',
    ];


    protected $casts = [
        'activo' => 'boolean',
        'actas' => 'boolean',
        'intencion_matricula' => 'boolean',
        'prematricula' => 'boolean',
        'matricula' => 'boolean',
        'matricula_extemporanea' => 'boolean',
        'validacion_matricula' => 'boolean',
        'matriculas_eliminables_sin_restriccion' => 'boolean',
        'monto_matricula' => 'float',
        'pedir_ficha' => 'boolean',
        'permitir_llenado_docente' => 'boolean',
        'numero_maximo_cursos' => 'integer',
        'permitir_adelantar_cursos' => 'boolean',
        'subir_vouchers' => 'boolean',
        'vouchers' => 'boolean',
        'monto_creditos' => 'integer',
        'proceso_matricula_id' => 'integer',
        'anio' => 'integer',
        'criticos_virtuales' => 'boolean',
        'cursos_virtuales' => 'boolean',
        'curso_semestre' => 'boolean',
        'requerimiento_materia' => 'boolean',
        'reincorporacion' => 'boolean',
        'reincorporacion_estado_id' => 'integer',
        'retiro' => 'boolean',
        'reserva' => 'boolean',
        'evaluacion_academica' => 'boolean',
        'retiro_materias' => 'boolean',
        'retiro_materias_riesgo' => 'boolean',
        'horas_maximas' => 'integer',
        'ver_cargas' => 'boolean',
        'fecha_acta' => 'date',
        'asistencias_regularizar' => 'boolean',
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
