<?php

namespace App;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Docente extends Model
{

    protected $guarded = [
        'id', 'created_at', 'updated_at', 'grados'
    ];

    protected $casts = [
        'docencia_pregrado' => 'boolean',
        'docencia_postgrado_maestria' => 'boolean',
        'tiene_proyecto' => 'boolean',
        'tiene_cargo_administrativo' => 'boolean',
        'docencia_postgrado_doctorado' => 'boolean'
    ];

    /**
     * Formatea fechas para su ingreso a la BD
     */
    public function setFechaNacimientoAttribute($value)
    {
        $this->attributes['fecha_nacimiento'] = Carbon::createFromFormat('d/m/Y', $value)->format('Y-m-d');
    }

    public function setFechaResolucionIngresoAttribute($value)
    {
        $this->attributes['fecha_resolucion_ingreso'] = Carbon::createFromFormat('d/m/Y', $value)->format('Y-m-d');
    }

    public function setFechaIngresoUnasamAttribute($value)
    {
        $this->attributes['fecha_ingreso_unasam'] = Carbon::createFromFormat('d/m/Y', $value)->format('Y-m-d');
    }

    /**
     * Formatea fechas para su salida de la BD
     */
    public function getFechaNacimientoAttribute($value)
    {
        return Carbon::parse($value)->format('d/m/Y');
    }

    public function getFechaResolucionIngresoAttribute($value)
    {
        return Carbon::parse($value)->format('d/m/Y');
    }

    public function getFechaIngresoUnasamAttribute($value)
    {
        return Carbon::parse($value)->format('d/m/Y');
        return Carbon::parse($value)->format('d/m/Y');
    }

    public function titulos()
    {
        return $this->hasMany(\App\Titulo::class);
    }
    public function idiomas()
    {
        return $this->hasMany(\App\DocenteIdioma::class);
    }

    public function grados()
    {
        return $this->hasMany(\App\Titulo::class);
    }

    public function departamento()
    {
        return $this->belongsTo(\App\DepartamentoAcademico::class, 'departamento_academico', 'id');
    }

    public function scopeTieneficha($query, $trabajador)
    {
        return $query->where('trabajador', $trabajador->Trabajador)->where('semestre', config('settings')->semestre);
    }

    public function nombre_completo()
    {
        return $this->apellido_paterno . ' ' . $this->apellido_materno . ' ' . $this->nombres;
    }

}
