<?php

namespace App\Models\Pronabec;

use Illuminate\Database\Eloquent\Model;

class Semestre20252 extends Model
{
    protected $table = 'pronabec.semestre20252';
    protected $connection = 'sqlsrv';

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
        'ciclo_20251' => 'integer',
        'ponderado_20251' => 'float',
        'ciclo_20252' => 'integer',
        'ponderado_20252' => 'float'
    ];

    public $timestamps = false;



    /**
     * Scope para buscar por código
     */
    public function scopePorCodigo($query, $codigo)
    {
        return $query->where('codigo', 'like', '%' . $codigo . '%');
    }

    /**
     * Scope para buscar por DNI
     */
    public function scopePorDni($query, $dni)
    {
        return $query->where('dni', 'like', '%' . $dni . '%');
    }

    /**
     * Scope para buscar por nombre de alumno
     */
    public function scopePorAlumno($query, $alumno)
    {
        return $query->where('alumno', 'like', '%' . $alumno . '%');
    }

    /**
     * Scope para filtrar por escuela
     */
    public function scopePorEscuela($query, $escuela)
    {
        return $query->where('escuela', 'like', '%' . $escuela . '%');
    }

    /**
     * Scope para filtrar por facultad
     */
    public function scopePorFacultad($query, $facultad)
    {
        return $query->where('facultad', 'like', '%' . $facultad . '%');
    }

    /**
     * Scope para búsqueda general
     */
    public function scopeBuscar($query, $termino)
    {
        return $query->where(function($q) use ($termino) {
            $q->where('codigo', 'like', '%' . $termino . '%')
              ->orWhere('dni', 'like', '%' . $termino . '%')
              ->orWhere('alumno', 'like', '%' . $termino . '%');
        });
    }

    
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
