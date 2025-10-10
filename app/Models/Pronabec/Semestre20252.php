<?php

namespace App\Models\Pronabec;

use Illuminate\Database\Eloquent\Model;

class Semestre20252 extends Model
{
    protected $table = 'pronabec.semestre20252';
    protected $connection = 'sqlsrv';

    protected $hidden = [
        'created_at', 'updated_at', 'deleted_at'
    ];

    protected $fillable = [
        'facultad',
        'escuela', 
        'codigo',
        'dni',
        'alumno',
        'sede',
        'duracion',
        'duracion_semestres',
        'puesto_20251',
        'ciclo_20251',
        'ponderado_20251',
        'orden_merito_20251',
        'ciclo_20252',
        'ponderado_20252'
    ];

    protected $casts = [
        'duracion_semestres' => 'integer',
        'puesto_20251' => 'integer',
        'ponderado_20251' => 'decimal:2',
        'ponderado_20252' => 'decimal:2'
    ];

    /**
     * Buscar alumno por código
     */
    public static function findByCodigo($codigo)
    {
        return static::where('codigo', $codigo)->first();
    }

    /**
     * Buscar alumno por DNI
     */
    public static function findByDni($dni)
    {
        return static::where('dni', $dni)->first();
    }
}
